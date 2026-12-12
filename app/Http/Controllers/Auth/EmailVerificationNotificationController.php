<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request, AccountAuthService $accountAuth): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            $email = mb_strtolower(trim((string) ($request->input('email') ?: session('pending_verification_email', ''))));
            if ($email === '') {
                return back()->withErrors(['email' => 'Ingresa el correo electrónico de tu cuenta pendiente.']);
            }
            $request->session()->put('pending_verification_email', $email);
            $user = User::where('email', $email)->first();
        }

        if ($user && ! $user->hasVerifiedEmail() && $user->deleted_at === null) {
            $accountAuth->issueVerificationLink($user);
        }

        return back()->with('status', 'Si tu correo está registrado y pendiente de activación, enviamos un nuevo enlace a tu bandeja.');
    }
}
