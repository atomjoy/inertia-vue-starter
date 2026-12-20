<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\Auth\AccountDeletedAlert;
use App\Notifications\Auth\EmailChangedAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
	public function edit(): Response
	{
		return Inertia::render('settings/Profile', [
			'title' => __('Profile')
		]);
	}

	public function update(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => [
				'required',
				'string',
				'lowercase',
				'email',
				'max:255',
				Rule::unique(User::class)->ignore($request->user()->id),
			],
			'current_password' => [
				Rule::requiredIf(fn() => $request->string('email')->toString() !== $request->user()->email),
				'nullable',
				'current_password',
			],
		]);

		$user = $request->user();

		if ($user->hasRole(['admin', 'superadmin']) && strtolower(trim((string) $request->input('email'))) !== $user->email) {
			return back()->withErrors([
				'email' => __('Administrator accounts cannot change their email address.'),
			]);
		}

		$oldEmail = $user->email;
		$emailChanged = $validated['email'] !== $oldEmail;

		$user->fill([
			'name' => $validated['name'],
			'email' => $validated['email'],
		]);

		if ($emailChanged) {
			$user->email_verified_at = null;
		}

		$user->save();

		if ($emailChanged) {
			// TODO: Zmienić na potwierdzanie podwójnym kodem z 2 emaili

			// Alert z linkiem ratunkowym na pierwotny owner_email
			if ($user->owner_email && $user->owner_email !== $user->email) {
				Notification::route('mail', $user->owner_email)
					->notify(new EmailChangedAlert($user, $user->email));
			}

			// Jeśli poprzedni email był inny niż owner_email, wyślij tam też ostrzeżenie
			if ($oldEmail && $oldEmail !== $user->owner_email && $oldEmail !== $user->email) {
				Notification::route('mail', $oldEmail)
					->notify(new EmailChangedAlert($user, $user->email));
			}
		}

		return back()->with('status', __('Profile updated'));
	}

	public function updatePassword(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'current_password' => ['required', 'current_password'],
			'password' => ['required', 'confirmed', Password::defaults()],
		]);

		$request->user()->update([
			'password' => Hash::make($validated['password']),
		]);

		return back();
	}

	public function destroy(Request $request): RedirectResponse
	{
		$user = $request->user();

		if ($user->hasRole(['admin', 'superadmin'])) {
			return back()->withErrors([
				'password' => __('Administrator accounts cannot be deleted from the profile page.'),
			]);
		}

		$request->validate([
			'password' => ['required', 'current_password'],
		]);

		$ownerEmail = $user->owner_email;
		$userName = $user->name;

		$user->email = 'del#' . time() . '#' . $user->email;
		$user->save();

		Auth::logout();

		$user->delete();

		$request->session()->invalidate();
		$request->session()->regenerateToken();

		if ($ownerEmail) {
			Notification::route('mail', $ownerEmail)
				->notify(new AccountDeletedAlert($userName));
		}

		return redirect('/');
	}
}
