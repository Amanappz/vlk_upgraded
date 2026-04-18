<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ForgotPasswordEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $url;

    public function __construct(public $user)
    {
        $this->url = URL::signedRoute('reset-password', [
            'id' => $user->id,
            'role_id' => $user->role_id,
            'action' => 'show',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Your Password - VLK',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
            with: [
                'url' => $this->url,
                'user' => $this->user,
            ],
        );
    }
}
