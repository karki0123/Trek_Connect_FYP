
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

// Landing page
Route::get('/', function () {
    return view('trekconnect');
})->name('home');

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


    // ======================================
    // TREKKER DASHBOARD
    // ======================================

    Route::get('/trekker/dashboard', function () {
        return 'Welcome to TrekConnect Trekker Dashboard!';
    })->middleware('role:trekker')
      ->name('trekker.dashboard');


    // ======================================
    // GUIDE DASHBOARD
    // ======================================

    Route::get('/guide/dashboard', function () {
        return 'Welcome to TrekConnect Guide Dashboard!';
    })->middleware('role:guide')
      ->name('guide.dashboard');


    // ======================================
    // ADMIN DASHBOARD
    // ======================================

    Route::get('/admin/dashboard', function () {
        return 'Welcome to TrekConnect Admin Dashboard!';
    })->middleware('role:admin')
      ->name('admin.dashboard');

});
