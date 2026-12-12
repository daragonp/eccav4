<?php

namespace App\Mail;

use App\Models\User;
use App\Services\AccountAuthService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $verifyUrl,
        public bool $initiatedByAdmin = false,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Activa tu cuenta en Tez Brillante · E.C.C.A',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-account',
            with: [
                'ttlHours' => AccountAuthService::VERIFICATION_TTL_HOURS,
            ],
        );
    }
}
