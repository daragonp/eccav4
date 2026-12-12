<?php

namespace App\Http\Controllers;

use App\Services\WebAuthnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class PasskeyController extends Controller
{
    public function registerOptions(Request $request, WebAuthnService $webAuthn): JsonResponse
    {
        return response()->json(
            $webAuthn->buildRegistrationOptions($request->user(), $request)
        );
    }

    public function registerStore(Request $request, WebAuthnService $webAuthn): JsonResponse
    {
        $validated = $request->validate([
            'name'              => ['nullable', 'string', 'max:120'],
            'clientDataJSON'    => ['required', 'string'],
            'attestationObject' => ['required', 'string'],
            'transports'        => ['nullable', 'array'],
        ]);

        try {
            $passkey = $webAuthn->registerCredential(
                $request->user(),
                $validated,
                $request,
                (string) ($validated['name'] ?? 'Dispositivo Passkey')
            );

            return response()->json([
                'ok'      => true,
                'passkey' => [
                    'id'         => $passkey->id,
                    'name'       => $passkey->name,
                    'created_at' => $passkey->created_at?->format('d/m/Y H:i'),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Request $request, int $id)
    {
        $passkey = $request->user()->passkeys()->findOrFail($id);
        $passkey->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Passkey eliminada de tu cuenta.');
    }

    public function loginOptions(Request $request, WebAuthnService $webAuthn): JsonResponse
    {
        return response()->json(
            $webAuthn->buildAuthenticationOptions($request->input('email'), $request)
        );
    }

    public function loginVerify(Request $request, WebAuthnService $webAuthn): JsonResponse
    {
        $validated = $request->validate([
            'id'                => ['required', 'string'],
            'clientDataJSON'    => ['required', 'string'],
            'authenticatorData' => ['required', 'string'],
            'signature'         => ['required', 'string'],
        ]);

        try {
            $user = $webAuthn->verifyAuthentication($validated, $request);

            if ($user->deleted_at !== null) {
                return response()->json(['message' => 'Tu cuenta está desactivada.'], 403);
            }
            if (! $user->hasVerifiedEmail()) {
                return response()->json(['message' => 'Debes validar tu correo electrónico antes de usar Passkey.'], 403);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return response()->json([
                'ok'       => true,
                'redirect' => $user->defaultHomePath(),
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
