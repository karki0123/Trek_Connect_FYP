<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('trekconnect');
})->name('home');

// Registration
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

// Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
