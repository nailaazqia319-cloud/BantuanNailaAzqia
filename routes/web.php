<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Login Staff
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Login Penerima
Route::get('/login-penerima', function () {
    return view('auth.login-penerima');
})->name('login.penerima');

// Register Penerima (SOLUSI ERROR 500)
Route::get('/register-penerima', function () {
    return view('auth.register-penerima');
})->name('register.penerima');

require __DIR__.'/auth.php';