<?php

namespace App\Http\Controllers;

use App\FitPilot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FitnessController extends Controller
{
    public function dashboard(Request $request): array
    {
        $user = $request->user();
        $today = FitPilot::today($user);
        $day = $today->toDateString();
        $week = $today->startOfWeek()->toDateString();
        $daily = FitPilot::owned($user, 'observations')->where('day', $day)->latest('id')->get();

        return [
            'day' => $day,
            'week' => $week,
            'steps' => $daily->firstWhere('type', 'steps')?->value,
            'sport_minutes' => $daily->where('type', 'sport')->isEmpty() ? null : $daily->where('type', 'sport')->sum('value'),
            'weight' => $daily->firstWhere('type', 'weight')?->value,
            'plan_version' => FitPilot::owned($user, 'plans')->where('week', $week)->max('version'),
            'completed' => FitPilot::owned($user, 'workouts')->where('status', 'completed')->whereBetween('day', [
                $week, $today->endOfWeek()->toDateString(),
            ])->count(),
        ];
    }

    public function profile(Request $request): array
    {
        $data = $request->validate([
            'goal' => 'required|in:consistency,strength,mobility',
            'experience' => 'required|in:beginner,intermediate',
            'activity' => 'required|in:light,moderate,active',
            'days' => 'present|array|max:7',
            'days.*' => 'integer|distinct|between:1,7',
            'minutes' => 'required|integer|between:10,90',
            'location' => 'sometimes|required|in:home,gym',
            'equipment' => 'required|in:none,dumbbells',
            'risk' => 'required|boolean',
            'comparable' => 'required|boolean',
            'timezone' => 'required|timezone:all',
            'start' => 'required|in:home,activity,plan',
            'tips' => 'required|boolean',
            'age' => 'nullable|integer|between:18,100',
            'height' => 'nullable|numeric|between:120,230',
            'weight' => 'nullable|numeric|between:35,300',
            'coefficient' => 'nullable|in:5,-161',
        ]);
        $data['days'] = collect($data['days'])->map(fn ($day) => (int) $day)->sort()->values()->all();
        $data['location'] ??= $request->user()->profile['location'] ?? 'home';
        $request->user()->forceFill(['profile' => $data])->save();

        return ['profile' => $data];
    }

    public function observations(Request $request): array
    {
        $user = $request->user();
        $today = FitPilot::today($user);
        $filters = $request->validate([
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d',
            'type' => 'nullable|in:steps,sport,weight',
        ]);
        $from = $filters['from'] ?? $today->subDays(13)->toDateString();
        $to = $filters['to'] ?? $today->toDateString();
        abort_if($from > $to, 422, 'La fecha inicial debe ser anterior a la final.');
        $records = FitPilot::owned($user, 'observations')->whereBetween('day', [$from, $to])
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->orderByDesc('day')->orderByDesc('id')->paginate(30);
        $workouts = FitPilot::owned($user, 'workouts')->whereBetween('day', [$from, $to])
            ->orderByDesc('day')->orderByDesc('id')->paginate(20, ['*'], 'workout_page');

        return ['records' => $records, 'workouts' => $workouts, 'from' => $from, 'to' => $to];
    }

    public function record(Request $request): array
    {
        $user = $request->user();
        $today = FitPilot::today($user)->toDateString();
        $type = $request->input('type');
        $data = $request->validate([
            'request_id' => 'required|uuid',
            'type' => 'required|in:steps,sport,weight',
            'day' => "required|date_format:Y-m-d|before_or_equal:{$today}",
            'sport' => [Rule::requiredIf($type === 'sport'), 'nullable', 'string', 'max:60'],
            'value' => match ($type) {
                'steps' => 'required|integer|between:0,200000',
                'sport' => 'required|integer|between:1,1440',
                default => 'required|numeric|gt:0|max:500|decimal:0,2',
            },
        ]);
        $data['unit'] = ['steps' => 'pasos', 'sport' => 'min', 'weight' => 'kg'][$type];
        $data['sport'] = $type === 'sport' ? $data['sport'] : null;

        return DB::transaction(function () use ($user, $data) {
            $inserted = DB::table('observations')->insertOrIgnore($data + [
                'user_id' => $user->id,
                'created_at' => now(),
            ]);
            $record = FitPilot::owned($user, 'observations')->where('request_id', $data['request_id'])->first();
            if ($inserted) {
                FitPilot::event($user, 'activity.recorded', $record->type, $record->id);
            }

            return ['record' => $record];
        });
    }

    public function energy(Request $request): array
    {
        $user = $request->user();
        $profile = $user->profile ?? [];
        if ($profile['risk'] ?? false) {
            return ['message' => FitPilot::SAFETY];
        }
        if (! ($user->permissions['energy'] ?? false)) {
            return ['message' => 'Activa la autorización para Calorías en Privacidad.'];
        }
        $inputs = collect($profile)->only(['age', 'height', 'weight', 'coefficient', 'activity'])->filter()->all();
        if (count($inputs) < 5) {
            return ['message' => 'Completa los datos voluntarios para Calorías en Perfil.'];
        }

        [$low, $high] = [
            'light' => [1.2, 1.4],
            'moderate' => [1.4, 1.6],
            'active' => [1.6, 1.8],
        ][$inputs['activity']];
        $rest = 10 * $inputs['weight'] + 6.25 * $inputs['height'] - 5 * $inputs['age'] + $inputs['coefficient'];
        $result = [
            'low' => (int) (floor($rest * $low / 50) * 50),
            'high' => (int) (ceil($rest * $high / 50) * 50),
            'factors' => [$low, $high],
            'inputs' => $inputs,
            'method' => 'Mifflin–St Jeor · FitPilot v1',
            'date' => FitPilot::today($user)->toDateString(),
        ];
        $hash = hash('sha256', json_encode([$result['method'], $inputs]));
        DB::table('estimates')->insertOrIgnore([
            'user_id' => $user->id, 'inputs_hash' => $hash, 'result' => json_encode($result), 'created_at' => now(),
        ]);

        return json_decode(FitPilot::owned($user, 'estimates')->where('inputs_hash', $hash)->value('result'), true);
    }

    public function trends(Request $request): array
    {
        $user = $request->user();
        $currentWeek = FitPilot::today($user)->startOfWeek();
        $weights = FitPilot::owned($user, 'observations')->where('type', 'weight')->whereBetween('value', [35, 300])
            ->whereBetween('day', [$currentWeek->subWeeks(2)->toDateString(), $currentWeek->subDay()->toDateString()])
            ->latest('id')->get()->unique('day');
        $weeks = [];
        foreach ([2, 1] as $weeksAgo) {
            $start = $currentWeek->subWeeks($weeksAgo);
            $end = $start->addDays(6);
            $values = $weights->whereBetween('day', [$start->toDateString(), $end->toDateString()]);
            $weeks[] = ['from' => $start->toDateString(), 'to' => $end->toDateString(), 'count' => $values->count(), 'avg' => $values->avg('value')];
        }
        $comparable = ($user->profile['comparable'] ?? false) && ! ($user->profile['risk'] ?? false);
        $delta = $comparable && min(array_column($weeks, 'count')) >= 3
            ? round($weeks[1]['avg'] - $weeks[0]['avg'], 1)
            : null;
        foreach ($weeks as &$week) {
            unset($week['avg']);
        }

        return ['weeks' => $weeks, 'delta' => $delta, 'comparable' => $comparable];
    }

    public function permissions(Request $request): array
    {
        $data = $request->validate(['energy' => 'required|boolean', 'coach' => 'required|boolean']);
        $user = $request->user();
        $receipt = $data + ['version' => FitPilot::POLICY, 'date' => now()->toIso8601String()];
        DB::transaction(function () use ($user, $data, $receipt) {
            $user->refresh();
            foreach ($data as $purpose => $allowed) {
                if (($user->permissions[$purpose] ?? null) !== (bool) $allowed) {
                    FitPilot::event($user, 'consent.'.$purpose, $allowed ? 'granted' : 'withdrawn');
                }
            }
            $user->forceFill(['permissions' => $receipt])->save();
        });

        return ['permissions' => $receipt];
    }

    public function export(Request $request)
    {
        $request->validate(['password' => 'required|current_password']);
        $user = $request->user();
        $tables = ['observations', 'workouts', 'plans', 'proposals', 'estimates', 'fitpilot_events'];
        $data = DB::transaction(function () use ($user, $tables) {
            $data = ['account' => $user->only(['name', 'email', 'profile', 'permissions', 'created_at'])];
            foreach ($tables as $table) {
                $data[$table] = FitPilot::owned($user, $table)->get();
            }
            FitPilot::event($user, 'privacy.exported', 'password_verified');

            return $data;
        });

        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="fitpilot-datos.json"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $request->validate(['password' => 'required|current_password', 'confirm' => 'accepted']);
        $user = $request->user();
        DB::transaction(function () use ($user) {
            Auth::logout();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $user->delete();
        });
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
