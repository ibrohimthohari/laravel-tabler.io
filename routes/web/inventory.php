<?php
use Illuminate\Support\Facades\Route;

Route::prefix('inventory')->name('inventory.')->group(function () {
    // Example: Route::resource('items', ItemController::class);
});
