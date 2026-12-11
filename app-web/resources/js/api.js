let session;
let sessionRefresh;
const sessionEvents = new EventTarget();

export function watchSessionLoss(listener) {
    const handler = event => listener(event.detail);
    sessionEvents.addEventListener('lost', handler);
    return () => sessionEvents.removeEventListener('lost', handler);
}

async function send(path, method, data, token) {
    const headers = { Accept: 'application/json' };
    if (data !== undefined) headers['Content-Type'] = 'application/json';
    if (token && method !== 'GET') headers['X-CSRF-TOKEN'] = token;

    let response;
    try {
        response = await fetch('/api/' + path, {
            method,
            headers,
            cache: 'no-store',
            credentials: 'same-origin',
            body: data === undefined ? undefined : JSON.stringify(data),
        });
    } catch {
        throw new Error('No pudimos conectar con FitPilot. Revisa la conexión e inténtalo de nuevo.');
    }
    const body = response.status === 204 ? {} : await response.json().catch(() => ({}));
    return { response, body };
}

async function refreshSession() {
    if (!sessionRefresh) {
        sessionRefresh = send('session', 'GET').then(result => {
            if (!result.response.ok || !result.body.csrf) {
                throw new Error('No pudimos recuperar la sesión. Recarga FitPilot e inténtalo de nuevo.');
            }
            session = result.body;
            return session;
        }).finally(() => { sessionRefresh = undefined; });
    }
    return sessionRefresh;
}

function showSessionLoss(newSession) {
    const message = newSession.user
        ? 'La cuenta activa cambió. Revisa los datos antes de continuar.'
        : 'Tu sesión terminó. Inicia sesión para continuar.';
    sessionEvents.dispatchEvent(new CustomEvent('lost', { detail: { user: newSession.user, message } }));
    return new Error(message);
}

export async function api(path, method = 'GET', data) {
    if (path === 'session' && method === 'GET') return refreshSession();

    const previousUser = session?.user?.id ?? null;
    let { response, body } = await send(path, method, data, session?.csrf);
    if (response.status === 419 && method !== 'GET') {
        const renewed = await refreshSession();
        if ((renewed.user?.id ?? null) !== previousUser) throw showSessionLoss(renewed);

        // Laravel rejects a 419 before executing the controller, so this request can be retried once.
        ({ response, body } = await send(path, method, data, renewed.csrf));
    }
    if (response.status === 401 && previousUser !== null) {
        const renewed = await refreshSession();
        if ((renewed.user?.id ?? null) !== previousUser) throw showSessionLoss(renewed);
    }
    if (!response.ok) {
        const friendly = {
            401: 'Inicia sesión para continuar.',
            419: 'La sesión no se pudo actualizar. Recarga FitPilot e inténtalo de nuevo.',
            429: 'Espera un momento antes de volver a intentarlo.',
            500: 'FitPilot no pudo completar la solicitud. Inténtalo de nuevo.',
        };
        const fieldError = Object.values(body.errors ?? {})[0]?.[0];
        throw new Error(fieldError ?? friendly[response.status] ?? body.message ?? 'No se pudo completar la solicitud.');
    }
    if (body.csrf) session = body;
    return body;
}
