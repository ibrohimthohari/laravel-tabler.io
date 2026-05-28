<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public routes
    Route::post('/auth/login', [App\Http\Controllers\Api\AuthController::class, 'login'])->name('auth.login');
    Route::post('/auth/register', [App\Http\Controllers\Api\AuthController::class, 'register'])->name('auth.register');

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [App\Http\Controllers\Api\AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/auth/me', [App\Http\Controllers\Api\AuthController::class, 'me'])->name('auth.me');

        require __DIR__ . '/api/master.php';
    });
});
