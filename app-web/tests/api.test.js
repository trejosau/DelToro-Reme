import assert from 'node:assert/strict';
import { test } from 'node:test';
import { api, watchSessionLoss } from '../resources/js/api.js';

function mockRequests(context, replies) {
    const requests = [];
    context.mock.method(globalThis, 'fetch', async (path, options) => {
        requests.push({ path, ...options });
        assert.ok(replies.length, 'unexpected request to ' + path);
        const [status, body] = replies.shift();
        return new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json' } });
    });
    return requests;
}

test('refreshes a stale token and retries the original save exactly once for the same account', async context => {
    const requests = mockRequests(context, [
        [200, { csrf: 'stale-token', user: { id: 1 } }],
        [419, { message: 'CSRF token mismatch.' }],
        [200, { csrf: 'renewed-token', user: { id: 1 } }],
        [200, { permissions: { coach: true } }],
    ]);
    await api('session');
    const settings = { energy: true, coach: true };
    assert.equal((await api('permissions', 'PUT', settings)).permissions.coach, true);
    assert.deepEqual(requests.map(request => request.path), ['/api/session', '/api/permissions', '/api/session', '/api/permissions']);
    assert.equal(requests[1].headers['X-CSRF-TOKEN'], 'stale-token');
    assert.equal(requests[3].headers['X-CSRF-TOKEN'], 'renewed-token');
    assert.equal(requests[3].body, requests[1].body);
    assert.equal(requests[2].cache, 'no-store');
});

for (const user of [null, { id: 2 }]) {
    test(user ? 'does not replay the request after switching accounts' : 'does not replay the request after the session expires', async context => {
        const requests = mockRequests(context, [
            [200, { csrf: 'stale-token', user: { id: 1 } }],
            [419, {}],
            [200, { csrf: 'other-token', user }],
        ]);
        await api('session');
        let event;
        const unsubscribe = watchSessionLoss(next => { event = next; });
        context.after(unsubscribe);
        await assert.rejects(() => api('account', 'DELETE', { password: 'test', confirm: true }), /cambió|terminó/);
        assert.deepEqual(event.user, user);
        assert.equal(requests.filter(request => request.method === 'DELETE').length, 1);
    });
}

test('limits recovery to one retry if the new token is rejected again', async context => {
    const requests = mockRequests(context, [
        [200, { csrf: 'stale-token', user: { id: 1 } }],
        [419, {}],
        [200, { csrf: 'renewed-token', user: { id: 1 } }],
        [419, {}],
    ]);
    await api('session');
    await assert.rejects(() => api('permissions', 'PUT', { energy: true }), /no se pudo actualizar/);
    assert.equal(requests.length, 4);
});
