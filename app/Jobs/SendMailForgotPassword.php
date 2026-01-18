<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMailForgotPassword implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $__user;

    public int $backoff = 5;

    public int $tries = 3;

    /**
     * Create a new task instance.
     *
     * @return void
     */
    public function __construct(User $user)
    {
        $this->onQueue('send_mail_forgot_password');
        $this->__user = $user;
    }

    /**
     * Execute the task.
     */
    public function handle(): void
    {
        Mail::send([], [], function ($message) {
            $message->to($this->__user->email)
                ->subject('Reset password')
                ->setBody('Click here to reset your password: '.route('user.forgot-password'));
        });
    }
}
