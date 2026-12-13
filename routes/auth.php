<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\PasskeyController;
use Illuminate\Support\Facades\Route;

if (config('auth.allow_registration', true)) {
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->middleware('guest')
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware(['guest', 'throttle:5,15']);
}

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:8,1']);

// Flujo 2FA obligatorio tras credenciales válidas
Route::get('/two-factor', [TwoFactorController::class, 'show'])
    ->middleware('guest')
    ->name('two-factor.challenge');

Route::post('/two-factor', [TwoFactorController::class, 'verify'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('two-factor.verify');

Route::post('/two-factor/resend', [TwoFactorController::class, 'resend'])
    ->middleware(['guest', 'throttle:4,1'])
    ->name('two-factor.resend');

Route::post('/two-factor/cancel', [TwoFactorController::class, 'cancel'])
    ->middleware('guest')
    ->name('two-factor.cancel');

Route::get('/two-factor/magic/{token}', [TwoFactorController::class, 'magic'])
    ->middleware(['signed', 'throttle:10,1'])
    ->name('two-factor.magic');

// Passkeys WebAuthn (login biométrico)
Route::post('/passkeys/login/options', [PasskeyController::class, 'loginOptions'])
    ->middleware(['guest', 'throttle:15,1'])
    ->name('passkeys.login.options');

Route::post('/passkeys/login', [PasskeyController::class, 'loginVerify'])
    ->middleware(['guest', 'throttle:15,1'])
    ->name('passkeys.login.verify');

Route::post('/passkeys/register/options', [PasskeyController::class, 'registerOptions'])
    ->middleware(['auth', 'verified', 'throttle:15,1'])
    ->name('passkeys.register.options');

Route::post('/passkeys/register', [PasskeyController::class, 'registerStore'])
    ->middleware(['auth', 'verified', 'throttle:15,1'])
    ->name('passkeys.register.store');

Route::delete('/passkeys/{id}', [PasskeyController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('passkeys.destroy');

// Recuperación de contraseña
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');

// Verificación de correo (funciona con enlace directo aunque no haya sesión activa)
Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
    ->name('verification.notice');

Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
    ->middleware(['signed', 'throttle:8,1'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    ->middleware(['throttle:4,15'])
    ->name('verification.send');

Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])
    ->middleware('auth')
    ->name('password.confirm');

Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store'])
    ->middleware('auth');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
