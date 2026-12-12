<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class VerifyUserEmailCommand extends Command
{
    protected $signature = 'user:verify {email : Correo electrónico de la cuenta a validar}';

    protected $description = 'Marca como validado el correo de un usuario y limpia tokens pendientes de verificación';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $user = User::withTrashed()->where('email', $email)->first();

        if (! $user) {
            $this->error("No existe ningún usuario con el correo {$email}.");

            return self::FAILURE;
        }

        if ($user->deleted_at !== null) {
            $user->restore();
        }

        $user->forceFill([
            'email_verified_at'  => now(),
            'verification_nonce' => null,
        ])->save();

        $this->info("Cuenta {$user->email} validada y activa correctamente.");

        return self::SUCCESS;
    }
}
