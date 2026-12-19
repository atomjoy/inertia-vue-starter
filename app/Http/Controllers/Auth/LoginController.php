<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\LoginCodeMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
	public function create(): Response
	{
		return Inertia::render('auth/Login', [
			'title' => __('Sign In'),
			'status' => session('status'),
		]);
	}

	// Logowanie z codem 2fa
	public function store(LoginRequest $request): RedirectResponse
	{
		$user = $request->validateCredentials();

		$code = (string) random_int(100000, 999999);

		Cache::put("login_code:{$user->id}", $code, now()->addMinutes(10));

		$request->session()->put('2fa:user_id', $user->id);
		$request->session()->put('2fa:remember', $request->boolean('remember'));

		Mail::to($user->email)->send(new LoginCodeMail($code));

		return redirect()->route('verify-code');
	}

	// Logowanie standardowe
	public function storeAuth(LoginRequest $request): RedirectResponse
	{
		$request->authenticate();

		$request->session()->regenerate();

		return redirect()->intended('/dashboard');
	}

	public function destroy(Request $request): RedirectResponse
	{
		Auth::logout();

		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return redirect('/');
	}
}
