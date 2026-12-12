<?php

namespace App\Mail;

use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $formattedCode,
        public string $magicUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        $cleanDigits = preg_replace('/\D+/', '', $this->formattedCode);
        $grouped = strlen($cleanDigits) === 6 ? (substr($cleanDigits, 0, 3) . '-' . substr($cleanDigits, 3, 3)) : $this->formattedCode;

        return new Envelope(
            subject: "Código de acceso {$grouped} · Tez Brillante E.C.C.A",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.two-factor-code',
            with: [
                'ttlMinutes' => AccountAuthService::TWO_FACTOR_TTL_MINUTES,
            ],
        );
    }
}
