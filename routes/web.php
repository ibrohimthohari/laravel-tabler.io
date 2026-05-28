<?php

use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    // Auth routes
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');
    
    // Password Reset
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [App\Http\Controllers\Auth\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/{id}', [App\Http\Controllers\Auth\ProfileController::class, 'update'])->name('profile.update');

    // Dashboard
    Route::get('/', [App\Http\Controllers\Master\DashboardController::class, 'index'])->name('dashboard');

    // Protected routes
    Route::middleware(['menu.access'])->group(function () {
        // Settings
        Route::get('/settings', [App\Http\Controllers\Master\SettingController::class, 'index'])->name('master.settings.index');
        Route::post('/settings', [App\Http\Controllers\Master\SettingController::class, 'update'])->name('master.settings.update');

        // Include route modules
        require __DIR__ . '/web/master.php';
        require __DIR__ . '/web/finance.php';
        require __DIR__ . '/web/inventory.php';
    });
});
