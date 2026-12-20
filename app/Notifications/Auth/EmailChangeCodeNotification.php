<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailChangeCodeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $code,
        public string $type // 'old' lub 'new'
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isOld = $this->type === 'old';

        return (new MailMessage)
            ->subject(
                $isOld
                    ? 'Confirm Email Change — Current Email Verification'
                    : 'Confirm Email Change — New Email Verification'
            )
            ->greeting('Hello!')
            ->line(
                $isOld
                    ? 'A request was made to change the email address on your account. Enter the code below in the **Code from current email** field:'
                    : 'You requested to set this address as your new account email. Enter the code below in the **Code from new email** field:'
            )
            ->line("**{$this->code}**")
            ->line('This verification code will expire in 15 minutes.')
            ->line(
                $isOld
                    ? 'If you did not request this change, please secure your account immediately and change your password.'
                    : 'If you did not request this change, you can safely ignore this email.'
            );
    }
}
