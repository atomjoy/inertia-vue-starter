<?php

use App\Models\User;
use App\Services\ImapScannerService;
use Illuminate\Support\Facades\Schedule;

// Imap email scaning service
Schedule::call(function (ImapScannerService $scanner) {
	User::whereNotNull('imap_host')->each(function (User $user) use ($scanner) {
		try {
			$scanner->syncUserMailbox($user);
		} catch (\Throwable $e) {
			\Log::warning("Błąd IMAP dla usera {$user->id}: " . $e->getMessage());
		}
	});
})->everyFiveMinutes();
