<?php

namespace App\Services;

use App\Mail\AccountVerificationMail;
use App\Mail\TwoFactorCodeMail;
use App\Models\TwoFactorChallenge;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AccountAuthService
{
    public const VERIFICATION_TTL_HOURS = 24;
    public const TWO_FACTOR_TTL_MINUTES = 10;

    /**
     * Rota el nonce de verificación del usuario (invalidando enlaces previos)
     * y envía un correo corporativo elegante con el nuevo enlace firmado.
     */
    public function issueVerificationLink(User $user, bool $initiatedByAdmin = false): string
    {
        $nonce = Str::random(32);
        $user->forceFill(['verification_nonce' => $nonce])->save();

        $expiresAt = now()->addHours(self::VERIFICATION_TTL_HOURS);
        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            $expiresAt,
            [
                'id'    => $user->getKey(),
                'hash'  => sha1($user->getEmailForVerification()),
                'nonce' => $nonce,
            ]
        );

        Mail::to($user->email)->send(new AccountVerificationMail($user, $verifyUrl, $initiatedByAdmin));

        return $verifyUrl;
    }

    /**
     * Invalida retos 2FA activos previos, crea un código de 6 dígitos
     * agrupado para recordar fácil (XXX - XXX) + enlace mágico de 1 clic, y los envía.
     */
    public function issueTwoFactorChallenge(User $user, ?string $ipAddress = null): TwoFactorChallenge
    {
        TwoFactorChallenge::where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $plainCode = $this->generateEasySixDigitCode();
        $formattedCode = substr($plainCode, 0, 3) . ' - ' . substr($plainCode, 3, 3);
        $plainToken = Str::random(48);

        $challenge = TwoFactorChallenge::create([
            'user_id'          => $user->id,
            'code_hash'        => hash('sha256', $plainCode),
            'magic_token_hash' => hash('sha256', $plainToken),
            'attempts'         => 0,
            'ip_address'       => $ipAddress,
            'expires_at'       => now()->addMinutes(self::TWO_FACTOR_TTL_MINUTES),
        ]);

        $magicUrl = URL::temporarySignedRoute(
            'two-factor.magic',
            $challenge->expires_at,
            ['token' => $plainToken]
        );

        Mail::to($user->email)->send(new TwoFactorCodeMail($user, $formattedCode, $magicUrl));

        return $challenge;
    }

    /**
     * Valida un código 2FA de 6 dígitos ingresado por el usuario.
     *
     * @return array{ok: bool, reason?: string, challenge?: TwoFactorChallenge}
     */
    public function verifyCode(User $user, string $inputCode): array
    {
        $normalized = preg_replace('/\D+/', '', $inputCode) ?? '';
        if (strlen($normalized) !== 6) {
            return ['ok' => false, 'reason' => 'Ingresa los 6 dígitos del código enviado a tu correo.'];
        }

        $challenge = TwoFactorChallenge::where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $challenge || ! $challenge->expires_at || $challenge->expires_at->isPast()) {
            return ['ok' => false, 'reason' => 'El código ha expirado. Solicita uno nuevo.'];
        }

        if ($challenge->attempts >= 5) {
            $challenge->forceFill(['consumed_at' => now()])->save();

            return ['ok' => false, 'reason' => 'Demasiados intentos fallidos. Solicita un nuevo código.'];
        }

        if (! hash_equals($challenge->code_hash, hash('sha256', $normalized))) {
            $challenge->increment('attempts');

            return ['ok' => false, 'reason' => 'Código incorrecto. Verifica e intenta de nuevo.'];
        }

        $challenge->forceFill(['consumed_at' => now()])->save();

        return ['ok' => true, 'challenge' => $challenge];
    }

    /**
     * Valida un enlace mágico 2FA de un solo uso y devuelve el usuario si es válido.
     */
    public function verifyMagicToken(string $plainToken): ?User
    {
        if ($plainToken === '') {
            return null;
        }

        $hash = hash('sha256', $plainToken);
        $challenge = TwoFactorChallenge::with('user')
            ->where('magic_token_hash', $hash)
            ->whereNull('consumed_at')
            ->first();

        if (! $challenge || ! $challenge->expires_at || $challenge->expires_at->isPast() || ! $challenge->user) {
            return null;
        }

        $challenge->forceFill(['consumed_at' => now()])->save();

        return $challenge->user;
    }

    public static function maskEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return $email;
        }
        [$local, $domain] = explode('@', $email, 2);
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible . str_repeat('*', max(3, mb_strlen($local) - 2)) . '@' . $domain;
    }

    private function generateEasySixDigitCode(): string
    {
        do {
            $a = random_int(100, 999);
            $b = random_int(100, 999);
            $code = sprintf('%03d%03d', $a, $b);
            $sameThreeA = ($code[0] === $code[1] && $code[1] === $code[2]);
            $sameThreeB = ($code[3] === $code[4] && $code[4] === $code[5]);
        } while ($sameThreeA && $sameThreeB || $a === $b);

        return $code;
    }
}
