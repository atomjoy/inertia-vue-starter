<?php

namespace App\Notifications\Auth;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class EmailChangedAlert extends Notification
{
    use Queueable;

    public function __construct(
        public User $user,
        public string $newEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $recoveryUrl = URL::temporarySignedRoute(
            'account.recover-owner-email',
            now()->addDays(7),
            ['user' => $this->user->id]
        );

        return (new MailMessage)
            ->subject('Your account email address was changed')
            ->line("The email address associated with your account was changed to: {$this->newEmail}.")
            ->line('If you did not make this change, click the button below to immediately restore your original email address and secure your account:')
            ->action('This wasn’t me – Recover my account', $recoveryUrl)
            ->line('This link will expire in 7 days.');
    }
}
