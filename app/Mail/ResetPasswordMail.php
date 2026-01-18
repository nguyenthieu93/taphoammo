<?php

namespace App\Mail;

use App\Helpers\CommonHelper;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(private string $token)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password',
        );
    }

    public function content(): Content
    {
        $user = User::where('reset_password_token', $this->token)->first();
        CommonHelper::setLocaleByUser($user);
        $link_reset = route('user.reset-password', ['token' => $this->token]);
        return new Content(
            view: 'emails.reset-password',
            with: [
                'link_reset' => $link_reset,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
