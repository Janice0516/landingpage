<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('clients', ClientController::class)->only(['index', 'store', 'update']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);
    });

    // Client & Admin Routes (with internal logic to handle permissions)
    Route::resource('pages', LandingPageController::class)->only(['index', 'store', 'destroy']);
});
