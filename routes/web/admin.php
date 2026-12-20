<?php

use Illuminate\Support\Facades\Route;

// Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
	// Tylko dla roli admin
});

// Admin, author
Route::middleware(['auth', 'role:admin|author'])->group(function () {
	// Tylko dla roli admin i author
});
