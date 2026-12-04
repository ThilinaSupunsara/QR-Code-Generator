<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});


    Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
        ->name('dashboard');

    Route::view('profile', 'profile')
    ->middleware(['auth'])
        ->name('profile');

    // Add your routes here
    Route::view('qr-code-generator', 'qr-code-generator')
        ->middleware(['auth', 'verified'])
        ->name('qr-code-generator');


require __DIR__ . '/auth.php';
