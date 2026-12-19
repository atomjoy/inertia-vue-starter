<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends Controller
{
	public function create(): Response
	{
		return Inertia::render('auth/Register', [
			'title' => __('Create an account'),
			'status' => session('status'),
		]);
	}

	public function store(RegisterRequest $request): RedirectResponse
	{
		$user = User::create($request->validated());
		$user->forceFill([
			'owner_email' => $user->email,
		])->save();

		event(new Registered($user));

		Auth::login($user);

		$request->session()->regenerate();

		return redirect('/dashboard');
	}
}
