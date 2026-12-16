<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Public landing page
Route::get('/', function () {
    return view('trekconnect');
})->name('home');

// Registration
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

// Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Trekker dashboard
    Route::get('/trekker/dashboard', function () {
        return 'Welcome to TrekConnect Trekker Dashboard!';
    })->middleware('role:trekker')->name('trekker.dashboard');

    // Guide dashboard
    Route::get('/guide/dashboard', function () {
        return 'Welcome to TrekConnect Guide Dashboard!';
    })->middleware('role:guide')->name('guide.dashboard');

    // Admin dashboard
    Route::get('/admin/dashboard', function () {
        return 'Welcome to TrekConnect Admin Dashboard!';
    })->middleware('role:admin')->name('admin.dashboard');

});
