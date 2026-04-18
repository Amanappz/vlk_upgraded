<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $url;

    public function __construct(public $user)
    {
        $this->url = URL::signedRoute('verify-email', [
            'id' => $user->id,
            'role_id' => $user->role_id,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Your Email - VLK',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-email',
            with: [
                'url' => $this->url,
                'user' => $this->user,
            ],
        );
    }
}
