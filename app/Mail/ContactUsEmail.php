<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUsEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Contact Us Inquiry - VLK',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-us',
            with: [
                'data' => $this->data,
            ],
        );
    }
}
