<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccessController extends Controller
{
    public function session(Request $request): array
    {
        $user = $request->user();

        return [
            'user' => $user ? $user->only(['id', 'name', 'email', 'profile', 'permissions']) + [
                'verified' => $user->hasVerifiedEmail(),
            ] : null,
            'csrf' => csrf_token(),
        ];
    }

    public function register(Request $request): array
    {
        $this->normalizeEmail($request);
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:254|unique:users',
            'password' => 'required|string|min:8|max:72',
            'adult' => 'accepted',
        ]);
        $user = User::create(collect($data)->except('adult')->all());
        Auth::login($user);
        $request->session()->regenerate();
        event(new Registered($user));

        return $this->session($request);
    }

    public function login(Request $request): array
    {
        $this->normalizeEmail($request);
        $data = $request->validate(['email' => 'required|email|max:254', 'password' => 'required|string|max:72']);
        if (! Auth::attempt($data)) {
            throw ValidationException::withMessages(['email' => 'El correo o la contraseña son incorrectos.']);
        }
        $request->session()->regenerate();

        return $this->session($request);
    }

    public function logout(Request $request): array
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->session($request);
    }

    public function forgot(Request $request): array
    {
        $this->normalizeEmail($request);
        $data = $request->validate(['email' => 'required|email|max:254']);
        Password::sendResetLink($data);

        return ['message' => 'Si existe una cuenta para ese correo, recibirás un enlace de recuperación.'];
    }

    public function reset(Request $request): array
    {
        $this->normalizeEmail($request);
        $data = $request->validate([
            'email' => 'required|email|max:254',
            'token' => 'required|string|max:255',
            'password' => 'required|confirmed|string|min:8|max:72',
        ]);
        $status = Password::reset($data, function (User $user, string $password) {
            DB::transaction(function () use ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
                DB::table('sessions')->where('user_id', $user->id)->delete();
            });
            event(new PasswordReset($user));
        });
        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages(['email' => 'El enlace es inválido o venció. Solicita uno nuevo.']);
        }

        return ['message' => 'Contraseña actualizada. Ya puedes iniciar sesión.'];
    }

    private function normalizeEmail(Request $request): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }
    }
}
