<?php

Route::prefix('master')->name('master.')->group(function () {
    Route::apiResource('/users', App\Http\Controllers\Api\Master\UserApiController::class);
});
