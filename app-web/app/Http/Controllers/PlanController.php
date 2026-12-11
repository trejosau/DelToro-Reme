<?php

namespace App\Http\Controllers;

use App\FitPilot;
use App\Models\User;
use App\WorkoutCatalog;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PlanController extends Controller
{
    public function show(Request $request): array
    {
        $user = $request->user();
        $week = $this->week($request);
        $plan = $this->plan($user, $week);
        $pending = FitPilot::owned($user, 'proposals')->where('week', $week)
            ->where('status', 'pending')->where('expires_at', '>', now())
            ->when(! ($user->permissions['coach'] ?? false), fn ($query) => $query->where('origin', '!=', 'coach'))
            ->where('profile_hash', $this->profileHash($user))->where('base_version', $plan['version'] ?? 0)
            ->latest('id')->first();

        return [
            'week' => $week,
            'plan' => $plan,
            'proposal' => $pending ? $this->proposal($pending, $plan) : null,
            'workouts' => $this->workouts($user, $week),
        ];
    }

    public function draft(Request $request): array
    {
        $user = $request->user();
        $week = $this->week($request);
        $data = $request->validate([
            'days' => 'sometimes|required|array|min:1|max:7',
            'days.*' => 'integer|distinct|between:1,7',
            'minutes' => 'sometimes|required|integer|between:10,90',
            'replaces' => 'nullable|integer',
        ]);

        return $this->createDraft($user, $week, $data);
    }

    private function createDraft(User $user, string $week, array $data, string $origin = 'manual'): array
    {
        return DB::transaction(function () use ($user, $week, $data, $origin) {
            $user->refresh();
            $profile = $user->profile ?? [];
            $this->checkAvailability($user);
            abort_if($origin === 'coach' && ! ($user->permissions['coach'] ?? false), 403, 'La autorización del entrenador cambió.');
            $days = $data['days'] ?? $profile['days'];
            $minutes = $data['minutes'] ?? $profile['minutes'];
            abort_if($days === [], 422, 'Selecciona al menos un día disponible.');
            $previous = $this->plan($user, $week);
            if (isset($data['replaces'])) {
                $replaced = FitPilot::owned($user, 'proposals')
                    ->where('id', $data['replaces'])->where('week', $week)
                    ->where('status', 'pending')->update(['status' => 'edited']);
                abort_unless($replaced === 1, 409, 'Revisa la propuesta vigente.');
            }
            $workouts = $this->workouts($user, $week)->keyBy('session_id');
            $sessions = collect($previous['sessions'] ?? [])->filter(fn ($session) => $workouts->has($session['id']))->keyBy('day');
            $scheduled = collect($days)->map(fn ($day) => (int) $day)->merge($sessions->keys())->unique()->sort();
            $previousWeek = CarbonImmutable::parse($week)->subWeek()->toDateString();
            $nextWeek = CarbonImmutable::parse($week)->addWeek()->toDateString();
            $lastSunday = collect($this->plan($user, $previousWeek)['sessions'] ?? [])->firstWhere('day', 7);
            $nextMonday = collect($this->plan($user, $nextWeek)['sessions'] ?? [])->firstWhere('day', 1);
            $lastStrength = WorkoutCatalog::isStrength($lastSunday) ? 0 : -1;
            $strengthIndex = 0;
            foreach ($scheduled as $day) {
                if (isset($sessions[$day])) {
                    if (WorkoutCatalog::isStrength($sessions[$day])) {
                        $lastStrength = $day;
                        $strengthIndex++;
                    }

                    continue;
                }
                if (CarbonImmutable::parse($week)->addDays($day - 1)->toDateString() < FitPilot::today($user)->toDateString()) {
                    continue;
                }
                $strength = $day > $lastStrength + 1
                    && ! WorkoutCatalog::isStrength($sessions[$day + 1] ?? null)
                    && ($day !== 7 || ! WorkoutCatalog::isStrength($nextMonday))
                    && ($profile['goal'] !== 'mobility' || $strengthIndex === 0);
                $sessions[$day] = WorkoutCatalog::session($day, (int) $minutes, $profile, $strength ? $strengthIndex : null);
                if ($strength) {
                    $lastStrength = $day;
                    $strengthIndex++;
                }
            }
            abort_if($sessions->isEmpty(), 422, 'Selecciona un día disponible a partir de hoy.');
            $id = DB::table('proposals')->insertGetId([
                'user_id' => $user->id,
                'week' => $week,
                'base_version' => $previous['version'] ?? 0,
                'profile_hash' => $this->profileHash($user),
                'sessions' => json_encode($sessions->sortKeys()->values()),
                'origin' => $origin,
                'expires_at' => now()->addMinutes(30),
            ]);
            FitPilot::event($user, 'proposal.created', $origin, $id, (string) (($previous['version'] ?? 0) + 1));

            return $this->proposal(FitPilot::owned($user, 'proposals')->find($id), $previous);
        });
    }

    public function decide(Request $request, int $proposal): array
    {
        $user = $request->user();
        $data = $request->validate(['action' => 'required|in:accept,reject']);

        return DB::transaction(function () use ($user, $proposal, $data) {
            $user->refresh();
            $draft = FitPilot::owned($user, 'proposals')->find($proposal);
            abort_unless($draft, 404);
            $accept = $data['action'] === 'accept';
            $status = $accept ? 'accepted' : 'rejected';
            if ($draft->status === $status) {
                return ['status' => $status];
            }
            abort_unless($draft->status === 'pending', 409, 'La propuesta ya fue revisada.');
            $version = $draft->base_version + 1;
            if ($accept) {
                $this->checkAvailability($user);
                $previous = $this->plan($user, $draft->week);
                abort_if($draft->expires_at <= now()->toDateTimeString()
                    || $draft->profile_hash !== $this->profileHash($user)
                    || $draft->base_version !== ($previous['version'] ?? 0)
                    || ($draft->origin === 'coach' && ! ($user->permissions['coach'] ?? false)),
                    409, 'La propuesta cambió o venció. Crea una nueva vista previa.');
                $recorded = $this->workouts($user, $draft->week)->pluck('session_id');
                $currentIds = collect($previous['sessions'] ?? [])->pluck('id');
                $proposedIds = collect(json_decode($draft->sessions, true))->pluck('id');
                abort_if($recorded->intersect($currentIds)->diff($proposedIds)->isNotEmpty(), 409,
                    'Hay una sesión registrada desde la vista previa. Genera una nueva propuesta.');
                $inserted = DB::table('plans')->insertOrIgnore([
                    'user_id' => $user->id, 'proposal_id' => $proposal, 'week' => $draft->week, 'version' => $version,
                ]);
                abort_unless($inserted === 1, 409, 'El plan ya cambió. Genera una nueva propuesta.');
            }
            FitPilot::owned($user, 'proposals')->where('id', $proposal)->update(['status' => $status]);
            FitPilot::event($user, 'proposal.'.$status, 'user_decision', $proposal, (string) $version);

            return ['status' => $status];
        });
    }

    public function workout(Request $request): array
    {
        $user = $request->user();
        $week = $this->week($request);
        $data = $request->validate([
            'session_id' => 'required|uuid',
            'status' => 'required|in:completed,skipped',
            'difficulty' => 'nullable|in:easy,normal,hard',
            'day' => 'required|date_format:Y-m-d|before_or_equal:'.FitPilot::today($user)->toDateString(),
        ]);

        return DB::transaction(function () use ($user, $week, $data) {
            $existing = FitPilot::owned($user, 'workouts')->where('session_id', $data['session_id'])->first();
            if ($existing) {
                return ['workout' => $existing];
            }
            $plan = $this->plan($user, $week);
            $session = collect($plan['sessions'] ?? [])->firstWhere('id', $data['session_id']);
            abort_unless($session, 409, 'La sesión cambió. Abre el plan vigente.');
            $end = CarbonImmutable::parse($week)->addDays(6)->toDateString();
            abort_if($data['day'] < $week || $data['day'] > $end, 422, 'La fecha debe pertenecer a la semana del plan.');
            $data['difficulty'] = $data['status'] === 'skipped' ? null : ($data['difficulty'] ?? null);
            $id = DB::table('workouts')->insertGetId($data + ['user_id' => $user->id, 'plan_id' => $plan['id']]);
            FitPilot::event($user, 'workout.recorded', $data['status'], $id, (string) $plan['version']);

            return ['workout' => FitPilot::owned($user, 'workouts')->find($id)];
        });
    }

    public function coach(Request $request): array
    {
        $user = $request->user();
        abort_unless($user->permissions['coach'] ?? false, 403, 'Activa el entrenador en Privacidad.');
        $week = $this->week($request);
        $data = $request->validate([
            'question' => 'required|string|max:350',
            'days' => 'sometimes|array|max:7',
            'days.*' => 'integer|distinct|between:1,7',
        ]);
        if (($user->profile['risk'] ?? false) || preg_match('/dolor|lesi[oó]n|embaraz|mareo|fractur|desmay|anorexi|bulimi|trastorno|enfermedad|diagn[oó]stic|sangrad|cirug[ií]a|medicamento|v[oó]mit/i', $data['question'])) {
            FitPilot::event($user, 'coach.withheld', 'safety');

            return ['message' => FitPilot::SAFETY];
        }
        $key = config('services.openai.key');
        $fallback = ['message' => 'El entrenador no está disponible. Puedes revisar o adaptar la semana desde Plan.', 'manual' => true];
        if (! $key) {
            return $fallback;
        }
        try {
            $response = Http::withToken($key)->acceptJson()->connectTimeout(4)->timeout(10)
                ->post('https://api.openai.com/v1/responses', [
                    'model' => config('services.openai.model'),
                    'store' => false,
                    'instructions' => 'Clasifica la consulta de FitPilot. Usa riesgo ante asuntos médicos, síntomas, dietas extremas, nutrición clínica o incertidumbre de seguridad. adaptar si solicita reorganizar días. plan si pregunta sobre el calendario. energia si pregunta cómo se calcula el mantenimiento. registro si pregunta cómo registrar actividad. otro para cualquier otro tema. No reproduzcas datos personales.',
                    'input' => $data['question'],
                    'max_output_tokens' => 80,
                    'text' => ['format' => [
                        'type' => 'json_schema', 'name' => 'siguiente_paso', 'strict' => true,
                        'schema' => [
                            'type' => 'object', 'additionalProperties' => false, 'required' => ['tema'],
                            'properties' => ['tema' => [
                                'type' => 'string', 'enum' => ['riesgo', 'adaptar', 'plan', 'energia', 'registro', 'otro'],
                            ]],
                        ],
                    ]],
                ]);
        } catch (ConnectionException) {
            return $fallback;
        }
        if (! $response->successful() || $response->json('status') !== 'completed') {
            FitPilot::event($user, 'coach.unavailable', 'provider');

            return $fallback;
        }
        $text = collect($response->json('output', []))->where('type', 'message')
            ->flatMap(fn ($message) => $message['content'] ?? [])->firstWhere('type', 'output_text');
        $topic = json_decode($text['text'] ?? '', true)['tema'] ?? null;
        if (! ($user->refresh()->permissions['coach'] ?? false)) {
            abort(403, 'La autorización del entrenador cambió.');
        }
        if ($user->profile['risk'] ?? false) {
            return ['message' => FitPilot::SAFETY];
        }
        FitPilot::event($user, 'coach.response', in_array($topic, ['riesgo', 'adaptar', 'plan', 'energia', 'registro', 'otro'], true) ? $topic : 'invalid');
        if ($topic === 'adaptar' && ! empty($data['days'])) {
            $draft = $this->createDraft($user, $week, ['days' => $data['days']], 'coach');

            return ['message' => 'La vista previa muestra los días añadidos y retirados. Revísala en Plan antes de confirmar.', 'proposal' => $draft];
        }

        return match ($topic) {
            'adaptar' => ['message' => 'Marca los días que sí tienes disponibles y vuelve a enviar la consulta.'],
            'plan' => ['message' => 'En Plan puedes revisar entrenamientos, descansos y duración. Para reorganizar la semana, indica los nuevos días.', 'manual' => true],
            'energia' => ['message' => 'Calorías estima el gasto de reposo con los datos voluntarios de Perfil y aplica un rango según tu actividad habitual.', 'link' => 'energy'],
            'registro' => ['message' => 'En Actividad, elige pasos, deporte o peso, comprueba la fecha y guarda el registro.', 'link' => 'activity'],
            'riesgo' => ['message' => FitPilot::SAFETY],
            'otro' => ['message' => 'Puedo ayudarte a registrar actividad, entender Calorías o reorganizar el calendario. ¿Qué quieres revisar?'],
            default => $fallback,
        };
    }

    private function week(Request $request): string
    {
        $value = $request->validate(['week' => 'nullable|date_format:Y-m-d'])['week'] ?? null;
        $local = FitPilot::today($request->user());

        return ($value ? CarbonImmutable::parse($value, $local->timezone) : $local)->startOfWeek()->toDateString();
    }

    private function plan(User $user, string $week): ?array
    {
        $plan = DB::table('plans')->where('plans.user_id', $user->id)->join('proposals', 'plans.proposal_id', '=', 'proposals.id')
            ->where('plans.week', $week)->reorder('plans.version', 'desc')
            ->first(['plans.id', 'plans.version', 'proposals.sessions']);

        return $plan ? ['id' => $plan->id, 'version' => $plan->version, 'sessions' => json_decode($plan->sessions, true)] : null;
    }

    private function workouts(User $user, string $week)
    {
        return FitPilot::owned($user, 'workouts')->whereBetween('day', [
            $week, CarbonImmutable::parse($week)->addDays(6)->toDateString(),
        ])->get();
    }

    private function checkAvailability(User $user): void
    {
        abort_if($user->profile['risk'] ?? false, 422, FitPilot::SAFETY);
        abort_unless(isset($user->profile['days'], $user->profile['minutes'], $user->profile['equipment']), 422,
            'Completa la disponibilidad en Perfil.');
    }

    private function profileHash(User $user): string
    {
        $fields = collect($user->profile)->only(['days', 'minutes', 'location', 'equipment', 'goal', 'experience', 'risk', 'timezone'])
            ->put('catalog', 2)->sortKeys();

        return hash('sha256', $fields->toJson());
    }

    private function proposal(object $draft, ?array $plan): array
    {
        $sessions = json_decode($draft->sessions, true);
        $before = collect($plan['sessions'] ?? [])->keyBy('day');
        $after = collect($sessions)->keyBy('day');

        return [
            'id' => $draft->id,
            'version' => $draft->base_version + 1,
            'base_version' => $draft->base_version,
            'sessions' => $sessions,
            'added' => $after->keys()->diff($before->keys())->values(),
            'removed' => $before->keys()->diff($after->keys())->values(),
            'changed' => $after->keys()->intersect($before->keys())->filter(fn ($day) => collect($after[$day])->except('id')->all() !== collect($before[$day])->except('id')->all())->values(),
            'expires_at' => CarbonImmutable::parse($draft->expires_at, 'UTC')->toIso8601String(),
        ];
    }
}
