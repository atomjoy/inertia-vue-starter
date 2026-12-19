<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Authenticate here
Route::middleware(['auth'])->group(function () {
	Route::get('/dashboard', fn() => Inertia::render('Dashboard'));
});
