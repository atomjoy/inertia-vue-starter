<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Notifications\Auth\AccountDeletedAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
	public function edit(Request $request): Response
	{
		return Inertia::render('settings/Profile', [
			'title' => __('Profile'),
			'pendingEmail' => $request->user()
				->pendingEmailChange()
				->where('expires_at', '>', now())
				->value('new_email'),
		]);
	}

	public function update(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'bio' => ['nullable', 'string', 'max:255'],
			'website' => ['nullable', 'string', 'max:255'],
			'avatar' => [
				'nullable',
				File::image()->max(2 * 1024), // Maks. 2MB, tylko obrazy
			],
		]);

		if ($request->hasFile('avatar')) {
			$user = $request->user();

			if ($user->avatar) {
				Storage::disk('public')->delete($user->avatar);
			}

			// $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');

			$validated['avatar'] = $request->image('avatar')
				->scale(width: 512)
				->toWebp()
				->quality(100)
				->storePublicly('avatars', 'public'); // Change disk here
		} else {
			unset($validated['avatar']);
		}

		$request->user()->update($validated);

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

		return back()->with('status', __('Password updated'));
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
