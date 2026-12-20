<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\EmailChangeController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
	Route::get('/register', [RegisterController::class, 'create'])->name('register');
	Route::post('/register', [RegisterController::class, 'store']);

	Route::get('/login', [LoginController::class, 'create'])->name('login');
	Route::post('/login', [LoginController::class, 'store']);

	Route::get('/verify-code', [TwoFactorController::class, 'create'])->name('verify-code');
	Route::post('/verify-code', [TwoFactorController::class, 'store']);
	Route::post('/verify-code/resend', [TwoFactorController::class, 'resend'])->name('verify-code.resend');

	Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
		->name('password.request');

	Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
		->name('password.email');

	Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
		->name('password.reset');

	Route::post('/reset-password', [NewPasswordController::class, 'store'])
		->name('password.store');
});

// Change email
Route::middleware(['auth', 'throttle:10,1'])->group(function () {
	Route::post('/profile/email-change', [EmailChangeController::class, 'store'])
		->name('email-change.store');
	Route::post('/profile/email-change/verify', [EmailChangeController::class, 'verify'])
		->name('email-change.verify');
	Route::delete('/profile/email-change', [EmailChangeController::class, 'destroy'])
		->name('email-change.destroy');
});

Route::post('/logout', [LoginController::class, 'destroy'])
	->middleware('auth')
	->name('logout');
