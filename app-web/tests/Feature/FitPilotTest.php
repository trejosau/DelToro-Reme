<?php

namespace Tests\Feature;

use App\FitPilot;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class FitPilotTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_adulthood_and_verification_and_recovery_token_is_single_use(): void
    {
        Notification::fake();
        $this->travelTo(now()->setSeconds(0));

        $data = ['name' => 'Alex', 'email' => 'alex@example.test', 'password' => 'DemoPass2026!'];
        $this->postJson('/api/register', $data + ['adult' => false])->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
        $this->postJson('/api/register', $data + ['adult' => true])->assertOk();
        $this->getJson('/api/dashboard')->assertForbidden();

        $user = User::firstOrFail();
        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $this->get($notification->toMail($user)->actionUrl)->assertRedirect('/');
        $this->getJson('/api/dashboard')->assertOk();
        $this->postJson('/api/logout')->assertOk();
        $this->postJson('/api/forgot', ['email' => $user->email])->assertOk();

        $token = Notification::sent($user, ResetPassword::class)->first()->token;
        $reset = ['email' => $user->email, 'token' => $token, 'password' => 'NewPassword2026!', 'password_confirmation' => 'NewPassword2026!'];
        $this->postJson('/api/reset', $reset)->assertOk();
        $this->postJson('/api/reset', $reset)->assertUnprocessable();
        $this->postJson('/api/login', ['email' => $user->email, 'password' => $reset['password']])->assertOk();
    }

    public function test_records_plan_confirmation_and_conflicts_are_scoped_and_idempotent(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->putJson('/api/profile', $this->profile())->assertOk();
        $day = FitPilot::today($user);
        $data = ['day' => $day->toDateString(), 'type' => 'steps', 'value' => 0, 'request_id' => (string) Str::uuid()];
        $id = $this->postJson('/api/observations', $data)->assertOk()->json('record.id');
        $this->postJson('/api/observations', $data)->assertOk()->assertJsonPath('record.id', $id);
        $this->getJson('/api/dashboard')->assertOk()->assertJsonPath('steps', 0);

        $week = $day->startOfWeek()->addWeek()->toDateString();
        $draft = $this->draft($week)->assertJsonPath('sessions.0.minutes', 25)->json();
        $stale = $this->draft($week, [1, 3])->json('id');
        $this->getJson('/api/plan?week='.$week)->assertJsonPath('plan', null);
        $this->postJson('/api/proposals/'.$draft['id'], ['action' => 'accept'])->assertOk();
        $this->postJson('/api/proposals/'.$draft['id'], ['action' => 'accept'])->assertOk();
        $this->postJson('/api/proposals/'.$stale, ['action' => 'accept'])->assertConflict();
        $revision = $this->draft($week, [1, 5])->assertJsonPath('removed', [3])->json('id');
        $this->postJson('/api/proposals/'.$revision, ['action' => 'reject'])->assertOk();
        $this->getJson('/api/plan?week='.$week)->assertJsonPath('plan.version', 1);

        $todayDraft = $this->draft($day->startOfWeek()->toDateString(), [$day->dayOfWeekIso])->json();
        $this->postJson('/api/proposals/'.$todayDraft['id'], ['action' => 'accept'])->assertOk();
        $workout = ['week' => $day->startOfWeek()->toDateString(), 'day' => $day->toDateString(),
            'session_id' => $todayDraft['sessions'][0]['id'], 'status' => 'completed'];
        $workoutId = $this->postJson('/api/workouts', $workout)->assertOk()->json('workout.id');
        $this->postJson('/api/workouts', $workout)->assertOk()->assertJsonPath('workout.id', $workoutId);
        $this->assertDatabaseCount('workouts', 1);

        $this->actingAs(User::factory()->create());
        $this->getJson('/api/dashboard')->assertJsonPath('steps', null);
        $this->postJson('/api/proposals/'.$draft['id'], ['action' => 'accept'])->assertNotFound();
    }

    public function test_trends_leave_estimate_unchanged_and_coach_requires_active_permission(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->putJson('/api/profile', $this->profile())->assertOk();
        $this->putJson('/api/permissions', ['energy' => true, 'coach' => true])->assertOk();
        $estimate = $this->getJson('/api/energy')->assertOk()->json('low');
        $this->assertGreaterThan(0, $estimate);
        $week = FitPilot::today($user)->startOfWeek();
        foreach ([1, 2, 3, 8, 9, 10] as $offset) {
            $this->postJson('/api/observations', [
                'day' => $week->subDays($offset)->toDateString(),
                'type' => 'weight',
                'value' => $offset < 7 ? 72 : 73,
                'request_id' => (string) Str::uuid(),
            ])->assertOk();
        }
        $this->getJson('/api/trends')->assertJsonPath('delta', -1);
        $this->getJson('/api/energy')->assertJsonPath('low', $estimate);

        config(['services.openai.key' => 'fake-test-key']);
        Http::fake(['api.openai.com/*' => Http::response([
            'status' => 'completed', 'output' => [['type' => 'message', 'content' => [
                ['type' => 'output_text', 'text' => '{"tema":"adaptar"}'],
            ]]],
        ])]);
        $this->postJson('/api/coach', ['question' => 'Tengo dolor'])->assertJsonPath('message', FitPilot::SAFETY);
        Http::assertNothingSent();
        $nextWeek = $week->addWeek()->toDateString();
        $draft = $this->postJson('/api/coach', ['question' => 'Quiero cambiar mis días', 'days' => [2, 4], 'week' => $nextWeek])
            ->assertOk()->assertJsonPath('proposal.added', [2, 4])->json('proposal.id');
        $this->getJson('/api/plan?week='.$nextWeek)->assertJsonPath('plan', null);
        $this->putJson('/api/permissions', ['energy' => true, 'coach' => false])->assertOk();
        $this->postJson('/api/coach', ['question' => 'Cambiar días'])->assertForbidden();
        $this->postJson('/api/proposals/'.$draft, ['action' => 'accept'])->assertConflict();

        $this->postJson('/api/export', ['password' => 'wrong'])->assertUnprocessable();
        $this->postJson('/api/export', ['password' => 'password'])->assertOk()->assertJsonPath('account.email', $user->email);
        $this->deleteJson('/api/account', ['password' => 'password', 'confirm' => true])->assertNoContent();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('observations', 0);
    }

    public function test_routines_match_location_time_and_keep_recovery_between_strength_sessions(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $week = FitPilot::today($user)->startOfWeek()->addWeek()->toDateString();

        $this->putJson('/api/profile', $this->profile())->assertOk()->assertJsonPath('profile.location', 'home');
        $home = $this->draft($week, [1, 2, 3])->json();
        $this->assertSame('Casa', $home['sessions'][0]['location']);
        $this->assertContains('Lagartijas inclinadas', array_column($home['sessions'][0]['blocks'][1]['exercises'], 'name'));
        $this->assertContains('Abdominales dead bug', array_column($home['sessions'][0]['blocks'][1]['exercises'], 'name'));
        $this->assertSame(['strength', 'recovery', 'strength'], array_column($home['sessions'], 'kind'));

        $this->putJson('/api/profile', $this->profile() + ['location' => 'gym'])->assertOk()->assertJsonPath('profile.location', 'gym');
        $this->postJson('/api/proposals/'.$home['id'], ['action' => 'accept'])->assertConflict();
        $gym = $this->draft($week, [1, 3])->json('sessions');
        $this->assertSame(['Gimnasio', 'Gimnasio'], array_column($gym, 'location'));
        $this->assertContains('Prensa de piernas', array_column($gym[0]['blocks'][1]['exercises'], 'name'));
        $this->assertContains('Jalón al pecho', array_column($gym[1]['blocks'][1]['exercises'], 'name'));
        foreach ($gym as $session) {
            $this->assertSame(25, $session['minutes']);
            $this->assertSame(25, array_sum(array_column($session['blocks'], 'minutes')));
            $this->assertSame(['Calentamiento', 'Circuito de fuerza', 'Vuelta a la calma'], array_column($session['blocks'], 'title'));
        }
    }

    private function draft(string $week, array $days = [1, 3, 5]): TestResponse
    {
        return $this->postJson('/api/proposals', ['week' => $week, 'days' => $days])->assertOk();
    }

    private function profile(): array
    {
        return [
            'goal' => 'strength', 'experience' => 'beginner', 'activity' => 'moderate',
            'days' => [1, 3, 5], 'minutes' => 25, 'equipment' => 'none',
            'risk' => false, 'comparable' => true, 'timezone' => 'America/Mexico_City',
            'start' => 'home', 'tips' => true, 'age' => 31, 'height' => 172, 'weight' => 73, 'coefficient' => 5,
        ];
    }
}
