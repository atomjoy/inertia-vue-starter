<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginCodeMail extends Mailable
{
	use Queueable, SerializesModels;

	public function __construct(public string $code) {}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: 'Your login code',
		);
	}

	public function content(): Content
	{
		return new Content(
			htmlString: "<p>Your verification code is: <strong>{$this->code}</strong></p><p>It expires in 10 minutes.</p>",
		);
	}
}
