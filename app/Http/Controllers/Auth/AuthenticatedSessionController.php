<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AccountAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, AccountAuthService $accountAuth): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        $remember = $request->boolean('remember');
        $intended = $request->session()->get('url.intended');

        // Nunca dejamos sesión completa abierta antes de completar verificación de correo y 2FA
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (! $user->hasVerifiedEmail()) {
            $accountAuth->issueVerificationLink($user);
            $request->session()->put('pending_verification_email', $user->email);

            return redirect()->route('verification.notice')
                ->with('status', 'Tu cuenta aún no está validada. Enviamos un nuevo enlace de activación a tu correo.');
        }

        $request->session()->put([
            'auth.2fa_user_id'  => $user->id,
            'auth.2fa_remember' => $remember,
            'auth.2fa_intended' => $intended,
        ]);

        $accountAuth->issueTwoFactorChallenge($user, $request->ip());

        return redirect()->route('two-factor.challenge');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
