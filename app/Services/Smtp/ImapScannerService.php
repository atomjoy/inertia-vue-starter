<?php

namespace App\Services\Smtp;

use App\Models\Contact;
use App\Models\EmailLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Webklex\IMAP\Facades\Client;

/**
 * Imap email scaner
 *
 * Install first:
 * composer require webklex/laravel-imap
 */
class ImapScannerService
{
	public function syncUserMailbox(User $user): void
	{
		if (!$user->imap_host || !$user->imap_password) {
			return;
		}

		// Dynamiczne połączenie ze skrzynką konkretnego handlowca
		$client = Client::make([
			'host'          => $user->imap_host,      // np. gmail.com
			'port'          => $user->imap_port ?? 993,
			'encryption'    => 'ssl',
			'validate_cert' => true,
			'username'      => $user->email,
			'password'      => $user->imap_password,
			'protocol'      => 'imap',
		]);

		$client->connect();

		// Pobranie listy wszystkich adresów klientów z CRM do szybkiego sprawdzania
		// Mapa: ['jan@example.com' => 15] (email => contact_id)
		$contactsMap = Contact::pluck('id', 'email')
			->mapWithKeys(fn($id, $email) => [strtolower($email) => $id]);

		if ($contactsMap->isEmpty()) {
			$client->disconnect();
			return;
		}

		// Skanowanie Odebranych (INBOX) i/lub Wysłane (np. '[Gmail]/Sent Mail')
		$folder = $client->getFolder('INBOX');

		// Pobierz maile z ostatnich 3 dni
		$messages = $folder->messages()
			->since(Carbon::now()->subDays(3))
			->get();

		foreach ($messages as $message) {
			$messageId = (string) $message->getMessageId();
			if (!$messageId) {
				continue;
			}

			// Wyciągnij adres nadawcy (From)
			$fromEmail = strtolower($message->getFrom()[0]->mail ?? '');

			// Sprawdź, czy nadawca jest na liście klientów w CRM
			$contactId = $contactsMap->get($fromEmail);
			if (!$contactId) {
				continue;
			}

			$emailLog = EmailLog::firstOrCreate(
				['message_id' => $messageId],
				[
					'user_id'    => $user->id,
					'contact_id' => $contactId,
					'subject'    => (string) $message->getSubject(),
					'body_text'  => $message->getTextBody(),
					'body_html'  => $message->getHTMLBody(),
					'created_at' => $message->getDate()->toDate(),
				]
			);

			// Zapis załączników (opcjonalny)
			if ($emailLog->wasRecentlyCreated && $message->hasAttachments()) {
				foreach ($message->getAttachments() as $attachment) {
					$filename = $attachment->getName();
					$path = "email/attachments/{$emailLog->id}/{$filename}";

					Storage::disk('local')->put($path, $attachment->getContent());

					$emailLog->attachments()->create([
						'filename' => $filename,
						'path'     => $path,
						'size'     => $attachment->getSize(),
					]);
				}
			}
		}

		$client->disconnect();
	}
}
