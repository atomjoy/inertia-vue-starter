<?php

use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Auth client
Route::middleware(['auth'])->group(function () {
	Route::get('/dashboard', fn() => Inertia::render('Dashboard'));

	Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

	Route::middleware('throttle:profile-actions')->group(function () {
		Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
		Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
		Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
	});
});

// Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
	// Tylko dla roli admin
});

// Admin, author
Route::middleware(['auth', 'role:admin|author'])->group(function () {
	// Tylko dla roli admin i author
});
