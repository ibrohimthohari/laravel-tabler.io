<?php
use Illuminate\Support\Facades\Route;

Route::prefix('finance')->name('finance.')->group(function () {
    // Example: Route::resource('transactions', TransactionController::class);
});
