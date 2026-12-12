<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu sesión de verificación expiró. Inicia sesión nuevamente.']);
        }

        return view('auth.two-factor', [
            'maskedEmail' => AccountAuthService::maskEmail($user->email),
        ]);
    }

    public function verify(Request $request, AccountAuthService $accountAuth): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu sesión de verificación expiró. Inicia sesión nuevamente.']);
        }

        $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $result = $accountAuth->verifyCode($user, (string) $request->input('code'));
        if (! $result['ok']) {
            return back()->withErrors(['code' => $result['reason'] ?? 'Código inválido.']);
        }

        return $this->completeLogin($request, $user);
    }

    public function magic(Request $request, string $token, AccountAuthService $accountAuth): RedirectResponse
    {
        $user = $accountAuth->verifyMagicToken($token);

        if (! $user || $user->deleted_at !== null || ! $user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'El enlace directo de verificación 2FA ya fue utilizado o expiró. Inicia sesión nuevamente.']);
        }

        return $this->completeLogin($request, $user);
    }

    public function resend(Request $request, AccountAuthService $accountAuth): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu sesión expiró. Inicia sesión nuevamente.']);
        }

        $accountAuth->issueTwoFactorChallenge($user, $request->ip());

        return back()->with('status', 'Enviamos un nuevo código y enlace directo a tu correo.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget(['auth.2fa_user_id', 'auth.2fa_remember', 'auth.2fa_intended']);

        return redirect()->route('login');
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get('auth.2fa_user_id');
        if (! $userId) {
            return null;
        }

        $user = User::find($userId);
        if (! $user || $user->deleted_at !== null) {
            $request->session()->forget(['auth.2fa_user_id', 'auth.2fa_remember', 'auth.2fa_intended']);

            return null;
        }

        return $user;
    }

    private function completeLogin(Request $request, User $user): RedirectResponse
    {
        $remember = (bool) $request->session()->pull('auth.2fa_remember', false);
        $intended = $request->session()->pull('auth.2fa_intended');
        $request->session()->forget('auth.2fa_user_id');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        $fallback = $user->defaultHomePath();
        if ($intended && ! str_contains((string) $intended, 'two-factor')) {
            return redirect()->to($intended);
        }

        return redirect()->to($fallback);
    }
}
