<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginCodeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
	public function create(Request $request): Response|RedirectResponse
	{
		if (! $request->session()->has('2fa:user_id')) {
			return redirect()->route('login');
		}

		return Inertia::render('auth/VerifyCode', [
			'title' => __('Verify your login'),
			'status' => session('status'),
		]);
	}

	public function store(Request $request): RedirectResponse
	{
		$request->validate([
			'code' => ['required', 'string', 'size:6'],
		]);

		$userId = $request->session()->get('2fa:user_id');

		if (! $userId) {
			return redirect()->route('login');
		}

		$cachedCode = Cache::get("login_code:{$userId}");

		if (! $cachedCode || $cachedCode !== $request->code) {
			throw ValidationException::withMessages([
				'code' => 'Invalid or expired verification code.',
			]);
		}

		Cache::forget("login_code:{$userId}");

		Auth::loginUsingId($userId, $request->session()->pull('2fa:remember', false));
		RateLimiter::clear("resend_code:{$userId}");
		$request->session()->forget('2fa:user_id');
		$request->session()->regenerate();

		return redirect()->intended('/dashboard');
	}

	public function resend(Request $request): RedirectResponse
	{
		$userId = $request->session()->get('2fa:user_id');

		if (! $userId) {
			return redirect()->route('login');
		}

		$key = "resend_code:{$userId}";

		if (RateLimiter::tooManyAttempts($key, 1)) {
			$seconds = RateLimiter::availableIn($key);

			throw ValidationException::withMessages([
				'code' => "Please wait {$seconds} seconds before requesting a new code.",
			]);
		}

		RateLimiter::hit($key, 60);

		$user = User::findOrFail($userId);
		$code = (string) random_int(100000, 999999);

		Cache::put("login_code:{$user->id}", $code, now()->addMinutes(10));
		Mail::to($user->email)->send(new LoginCodeMail($code));

		return back();
	}
}
