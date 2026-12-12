<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request, AccountAuthService $accountAuth): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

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
            $accountAuth->issueVerificationLink($existing);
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
