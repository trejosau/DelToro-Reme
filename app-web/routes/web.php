<?php

use App\Http\Controllers\AccessController;
use App\Http\Controllers\FitnessController;
use App\Http\Controllers\PlanController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'fitpilot')->name('login');
Route::view('/restablecer/{token}', 'fitpilot')->name('password.reset');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/');
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

Route::prefix('api')->group(function () {
    Route::get('session', [AccessController::class, 'session'])->middleware('cache.headers:no_store');
    Route::middleware(['guest', 'throttle:10,1'])->group(function () {
        Route::post('register', [AccessController::class, 'register']);
        Route::post('login', [AccessController::class, 'login']);
        Route::post('forgot', [AccessController::class, 'forgot']);
        Route::post('reset', [AccessController::class, 'reset']);
    });
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AccessController::class, 'logout']);
        Route::post('verify', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                $request->user()->sendEmailVerificationNotification();
            }

            return response()->noContent();
        })->middleware('throttle:3,1,verification-email');
    });
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('dashboard', [FitnessController::class, 'dashboard']);
        Route::put('profile', [FitnessController::class, 'profile']);
        Route::get('observations', [FitnessController::class, 'observations']);
        Route::post('observations', [FitnessController::class, 'record']);
        Route::get('energy', [FitnessController::class, 'energy']);
        Route::get('trends', [FitnessController::class, 'trends']);
        Route::put('permissions', [FitnessController::class, 'permissions']);
        Route::post('export', [FitnessController::class, 'export'])->middleware('throttle:5,1,privacy-export');
        Route::delete('account', [FitnessController::class, 'deleteAccount'])->middleware('throttle:5,1,privacy-delete');
        Route::get('plan', [PlanController::class, 'show']);
        Route::post('proposals', [PlanController::class, 'draft']);
        Route::post('proposals/{proposal}', [PlanController::class, 'decide'])->whereNumber('proposal');
        Route::post('workouts', [PlanController::class, 'workout']);
        Route::post('coach', [PlanController::class, 'coach'])->middleware('throttle:8,1,coach');
    });
});
