<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('verification.notice')
                ->withErrors(['email' => 'El enlace de verificación no es válido.']);
        }

        $expectedNonce = (string) ($user->verification_nonce ?? '');
        $providedNonce = (string) $request->query('nonce', '');

        if ($expectedNonce !== '' && ! hash_equals($expectedNonce, $providedNonce)) {
            session()->put('pending_verification_email', $user->email);

            return redirect()->route('verification.notice')
                ->withErrors(['email' => 'Este enlace fue reemplazado por uno más reciente o expiró. Solicita otro a continuación.']);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('status', 'Tu cuenta ya estaba validada. Inicia sesión para continuar.');
        }

        if ($user->markEmailAsVerified()) {
            $user->forceFill(['verification_nonce' => null])->save();
            event(new Verified($user));
        }

        return redirect()->route('login')
            ->with('status', '¡Correo validado! Tu cuenta ya está activa. Inicia sesión para recibir tu código 2FA.');
    }
}
