<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class VerificationCodeMail extends Mailable
{
    public function __construct(public string $code)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('رمز التحقق: :code', ['code' => $this->code]));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.verification-code');
    }
}