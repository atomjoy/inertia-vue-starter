<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorController;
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

Route::post('/logout', [LoginController::class, 'destroy'])
	->middleware('auth')
	->name('logout');

// Recover account
Route::get('/recover-account/{user}', function (Request $request, User $user) {
	if ($user->owner_email && $user->email !== $user->owner_email) {
		$user->forceFill([
			'email' => $user->owner_email,
			'password' => bcrypt(Str::random(40)),
			'remember_token' => Str::random(60),
		])->save();

		if (config('session.driver') === 'database') {
			DB::table(config('session.table', 'sessions'))
				->where('user_id', $user->id)
				->delete();
		}
	}

	Auth::logout();
	$request->session()->invalidate();
	$request->session()->regenerateToken();

	return redirect()->route('login')
		->with('status', 'Your original email address has been restored. Please use "Forgot your password?" to set a new password.');
})->middleware(['signed', 'throttle:5,1'])->name('account.recover-owner-email');
