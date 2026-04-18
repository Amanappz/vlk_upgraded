<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\VerifyEmail;
use App\Mail\ForgotPasswordEmail;
use App\Mail\ContactUsEmail;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected $user, protected string $mailType) {}

    public function handle(): void
    {
        $email = match($this->mailType) {
            'verify-email' => new VerifyEmail($this->user),
            'forgot-password' => new ForgotPasswordEmail($this->user),
            'contact-us' => new ContactUsEmail($this->user),
        };

        if ($this->mailType === 'contact-us') {
            Mail::to(config('mail.admin_email', env('ADMIN_EMAIL')))->send($email);
        } else {
            Mail::to($this->user->email)->send($email);
        }
    }
}
