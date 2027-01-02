<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrekRouteController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

// Landing page
Route::get('/', function () {
    return view('trekconnect');
})->name('home');

// Trek list page
Route::get('/treks', [TrekRouteController::class, 'index'])
    ->name('treks.index');

// User registration
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

// User login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // User logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Trekker dashboard
    Route::get('/trekker/dashboard', function () {
        return 'Welcome to TrekConnect Trekker Dashboard!';
    })->middleware('role:trekker')
      ->name('trekker.dashboard');

    // Guide dashboard
    Route::get('/guide/dashboard', function () {
        return 'Welcome to TrekConnect Guide Dashboard!';
    })->middleware('role:guide')
      ->name('guide.dashboard');

    // Admin dashboard
    Route::get('/admin/dashboard', function () {
        return 'Welcome to TrekConnect Admin Dashboard!';
    })->middleware('role:admin')
      ->name('admin.dashboard');

});