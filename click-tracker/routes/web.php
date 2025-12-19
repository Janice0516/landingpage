<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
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

// Locale Switch
Route::post('/locale', function (Request $request) {
    $locale = $request->string('locale')->toString();
    if (in_array($locale, ['zh_CN','en'], true)) {
        session(['locale' => $locale]);
    }
    return back();
})->name('locale.set');

// Protected Routes
Route::middleware(['setlocale','auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('clients', ClientController::class)->only(['index', 'store', 'update']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'destroy', 'edit', 'update']);
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Client & Admin Routes (with internal logic to handle permissions)
    Route::resource('pages', LandingPageController::class)->only(['index', 'store', 'destroy', 'edit', 'update']);

    // Profile Routes (All authenticated users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Reports Routes (All authenticated users)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});
