<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create()
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);

        $formGuard = Crypt::encryptString(json_encode([
            'nonce'     => Str::random(24),
            'answer'    => $a + $b,
            'issued_at' => now()->timestamp,
        ]));

        return view('auth.register', [
            'formGuard'    => $formGuard,
            'mathQuestion' => "¿Cuánto es {$a} + {$b}?",
        ]);
    }

    public function store(Request $request, AccountAuthService $accountAuth): RedirectResponse
    {
        // 1. Trampa honeypot para bots automatizados
        if ($request->filled('website_url')) {
            throw ValidationException::withMessages([
                'email' => 'No fue posible validar el formulario. Recarga la página e inténtalo nuevamente.',
            ]);
        }

        // 2. Validar token firmado, tiempo mínimo humano (3s) y un solo uso (anti-replay)
        $rawGuard = (string) $request->input('_form_guard', '');
        try {
            $guard = json_decode(Crypt::decryptString($rawGuard), true);
        } catch (\Throwable) {
            $guard = null;
        }

        $nowTs = now()->timestamp;
        if (
            ! is_array($guard) ||
            empty($guard['nonce']) ||
            ! isset($guard['answer'], $guard['issued_at']) ||
            ($nowTs - (int) $guard['issued_at']) > 7200
        ) {
            throw ValidationException::withMessages([
                'human_answer' => 'El formulario expiró. Recarga la página e inténtalo de nuevo.',
            ]);
        }

        if (($nowTs - (int) $guard['issued_at']) < 3) {
            throw ValidationException::withMessages([
                'human_answer' => 'Envío demasiado rápido. Verifica la pregunta de seguridad e inténtalo de nuevo.',
            ]);
        }

        if (! Cache::add('reg_guard_nonce:' . $guard['nonce'], true, now()->addHours(2))) {
            throw ValidationException::withMessages([
                'human_answer' => 'Este formulario ya fue utilizado. Recarga la página.',
            ]);
        }

        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255'],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
            'human_answer' => ['required', 'integer'],
        ], [
            'human_answer.required' => 'Responde la verificación matemática para confirmar que eres humano.',
            'human_answer.integer'  => 'La respuesta de verificación debe ser un número.',
        ]);

        if ((int) $request->input('human_answer') !== (int) $guard['answer']) {
            throw ValidationException::withMessages([
                'human_answer' => 'La respuesta matemática es incorrecta. Intenta de nuevo.',
            ]);
        }

        $email = mb_strtolower(trim((string) $request->input('email')));

        $existing = User::withTrashed()->where('email', $email)->first();

        if ($existing) {
            if ($existing->deleted_at !== null) {
                throw ValidationException::withMessages([
                    'email' => 'Esta cuenta se encuentra desactivada. Comunícate con un administrador.',
                ]);
            }

            if ($existing->hasVerifiedEmail()) {
                throw ValidationException::withMessages([
                    'email' => 'Ya existe una cuenta activa con este correo electrónico. Inicia sesión.',
                ]);
            }

            // Cuenta existe en estado no validado: rotamos el enlace y reenviamos correo sin sobrescribir su clave previa
            if (Cache::add('reg_resend:' . sha1($email), true, now()->addMinutes(2))) {
                $accountAuth->issueVerificationLink($existing);
            }
            $request->session()->put('pending_verification_email', $existing->email);

            return redirect()->route('verification.notice')
                ->with('status', 'Ya tenías un registro pendiente de activación. Generamos un nuevo enlace y lo enviamos a tu correo.');
        }

        $user = User::create([
            'name'     => trim((string) $request->input('name')),
            'email'    => $email,
            'password' => Hash::make((string) $request->input('password')),
            'image'    => 'human.png',
        ]);

        if (Schema::hasColumn('users', 'role_id')) {
            $user->role_id = 4;
            $user->save();
        }

        try {
            $role = Role::firstOrCreate(['name' => 'Lector', 'guard_name' => 'web']);
            $user->assignRole($role);
        } catch (\Throwable) {
        }

        $accountAuth->issueVerificationLink($user);
        $request->session()->put('pending_verification_email', $user->email);

        return redirect()->route('verification.notice')
            ->with('status', '¡Cuenta registrada! Revisa tu correo y abre el enlace de activación para habilitar tu acceso.');
    }
}
