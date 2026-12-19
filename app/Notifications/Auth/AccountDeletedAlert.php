<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountDeletedAlert extends Notification
{
	use Queueable;

	public function __construct(public string $userName) {}

	public function via(object $notifiable): array
	{
		return ['mail'];
	}

	public function toMail(object $notifiable): MailMessage
	{
		return (new MailMessage)
			->subject('Your account has been deleted')
			->line("Hello {$this->userName},")
			->line('Your account has been permanently deleted as requested.')
			->line('If you did not authorize this action, please contact our support team immediately.');
	}
}
