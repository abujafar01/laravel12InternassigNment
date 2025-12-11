<?php

use Illuminate\Support\Facades\Route;

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Logout
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');
