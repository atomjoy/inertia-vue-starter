<?php

namespace App\Http\Controllers\Auth;

use App\Models\PendingEmailChange;
use App\Http\Controllers\Controller;
use App\Notifications\Auth\EmailChangeCodeNotification;
use App\Notifications\Auth\EmailChangedAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class EmailChangeController extends Controller
{
	public function store(Request $request): RedirectResponse
	{
		$user = $request->user();

		if ($user->hasRole(['admin', 'superadmin'])) {
			return back()->withErrors([
				'email' => __('Administrator accounts cannot change their email address.'),
			]);
		}

		$validated = $request->validate([
			'email' => ['required', 'string', 'email', 'lowercase', 'max:255', 'unique:users,email'],
			'current_password' => ['required', 'current_password'],
		]);

		PendingEmailChange::where('user_id', $user->id)->delete();

		$oldCode = (string) random_int(100000, 999999);
		$newCode = (string) random_int(100000, 999999);

		$pending = PendingEmailChange::create([
			'user_id' => $user->id,
			'new_email' => $validated['email'],
			'old_email_code' => $oldCode,
			'new_email_code' => $newCode,
			'expires_at' => now()->addMinutes(15),
		]);

		$user->notify(new EmailChangeCodeNotification($oldCode, 'old'));

		Notification::route('mail', $pending->new_email)
			->notify(new EmailChangeCodeNotification($newCode, 'new'));

		return back()->with('status', 'Codes sent.');
	}

	public function verify(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'old_email_code' => ['required', 'string', 'size:6'],
			'new_email_code' => ['required', 'string', 'size:6'],
		]);

		$user = $request->user();

		$pending = PendingEmailChange::where('user_id', $user->id)
			->where('expires_at', '>', now())
			->first();

		if (! $pending) {
			throw ValidationException::withMessages([
				'old_email_code' => 'The verification request has expired or does not exist. Please request new codes.',
			]);
		}

		if ($pending->attempts >= 5) {
			$pending->delete();
			throw ValidationException::withMessages([
				'old_email_code' => 'Too many failed attempts. Please start the process again.',
			]);
		}

		$isOldValid = hash_equals($pending->old_email_code, $validated['old_email_code']);
		$isNewValid = hash_equals($pending->new_email_code, $validated['new_email_code']);

		if (! $isOldValid || ! $isNewValid) {
			$pending->increment('attempts');

			throw ValidationException::withMessages([
				'old_email_code' => ! $isOldValid ? 'Invalid verification code from your current email.' : null,
				'new_email_code' => ! $isNewValid ? 'Invalid verification code from your new email.' : null,
			]);
		}

		$user->forceFill([
			'email' => $pending->new_email,
			'email_verified_at' => now(),
		])->save();

		if ($user->owner_email) {
			Notification::route('mail', $user->owner_email)
				->notify(new EmailChangedAlert($user, $pending->new_email));
		}

		$pending->delete();

		return back()->with('status', 'Email updated.');
	}

	public function destroy(Request $request): RedirectResponse
	{
		PendingEmailChange::where('user_id', $request->user()->id)->delete();

		return back()->with('status', 'Email change cancelled.');
	}
}
