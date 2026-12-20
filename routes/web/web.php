<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public
Route::get('/', fn() => Inertia::render('website/Home'));

// Auth Client
Route::middleware(['auth'])->group(function () {
	Route::get('/dashboard', fn() => Inertia::render('Dashboard'));
});
