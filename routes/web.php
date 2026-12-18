<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public
Route::get('/', fn () => Inertia::render('website/Home'));

// Authenticate here
Route::get('/dashboard', fn () => Inertia::render('Dashboard'));