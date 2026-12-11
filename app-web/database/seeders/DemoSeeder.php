<?php

namespace Database\Seeders;

use App\FitPilot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        abort_unless(app()->environment('local'), 403);
        if (User::where('email', 'demo@fitpilot.test')->exists()) {
            return;
        }
        DB::transaction(function () {
            $user = User::create([
                'name' => 'Alex',
                'email' => 'demo@fitpilot.test',
                'password' => 'FitPilot2026!',
            ]);
            $user->forceFill([
                'email_verified_at' => now(),
                'profile' => [
                    'goal' => 'consistency',
                    'experience' => 'beginner',
                    'activity' => 'moderate',
                    'days' => [1, 3, 5],
                    'minutes' => 25,
                    'location' => 'home',
                    'equipment' => 'none',
                    'risk' => false,
                    'comparable' => true,
                    'timezone' => 'America/Mexico_City',
                    'start' => 'home',
                    'tips' => true,
                    'age' => 31,
                    'height' => 172,
                    'weight' => 73,
                    'coefficient' => 5,
                ],
            ])->save();
            foreach ([
                ['steps', 4200, 'pasos', null], ['sport', 25, 'min', 'Caminata'], ['weight', 73, 'kg', null],
            ] as [$type, $value, $unit, $sport]) {
                DB::table('observations')->insert([
                    'user_id' => $user->id,
                    'request_id' => (string) Str::uuid(),
                    'type' => $type,
                    'value' => $value,
                    'unit' => $unit,
                    'sport' => $sport,
                    'day' => FitPilot::today($user)->toDateString(),
                    'created_at' => now(),
                ]);
            }
        });
    }
}
