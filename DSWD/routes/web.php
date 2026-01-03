<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
});

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/example', function () {
    return Inertia::render('Example');
})->name('example');

Route::get('login', function () {
    return Inertia::render('Auth/Login');
})->name('login');

require __DIR__.'/settings.php';
