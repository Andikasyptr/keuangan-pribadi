<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public int $months,
        public ?string $expiresAtFormatted = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Akun KeuanganKu Anda Sudah Pro & Pembayaran Lunas',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pro-activated',
        );
    }
}