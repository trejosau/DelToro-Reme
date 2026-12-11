<?php

namespace App;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class FitPilot
{
    public const SAFETY = 'Pausa la personalización y consulta a un profesional de salud antes de continuar.';

    public const POLICY = '2026-12-v1';

    public static function today(User $user): CarbonImmutable
    {
        return CarbonImmutable::today($user->profile['timezone'] ?? 'America/Mexico_City');
    }

    public static function owned(User $user, string $table): Builder
    {
        return DB::table($table)->where('user_id', $user->id);
    }

    public static function event(User $user, string $event, string $reason, ?int $id = null, string $version = self::POLICY): void
    {
        DB::table('fitpilot_events')->insert([
            'user_id' => $user->id,
            'event' => $event,
            'reason' => $reason,
            'reference_id' => $id,
            'version' => $version,
            'created_at' => now(),
        ]);
    }
}
