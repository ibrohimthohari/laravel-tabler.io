<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\RoleController;
use App\Http\Controllers\Master\LevelController;
use App\Http\Controllers\Master\MenuController;
use App\Http\Controllers\Master\OrganizationController;
use App\Http\Controllers\Master\LogActivityController;
use App\Http\Controllers\Master\SettingController;

Route::prefix('master')->name('master.')->group(function () {
    // Users
    Route::get('users/list', [UserController::class, 'list'])->name('users.list');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::resource('users', UserController::class)->except(['create', 'edit']);

    // Roles
    Route::get('roles/list', [RoleController::class, 'list'])->name('roles.list');
    Route::get('roles/{id}/menus', [RoleController::class, 'getMenus'])->name('roles.menus');
    Route::resource('roles', RoleController::class);

    // Levels
    Route::get('levels/list', [LevelController::class, 'list'])->name('levels.list');
    Route::resource('levels', LevelController::class);

    // Menus
    Route::get('menu/list', [MenuController::class, 'list'])->name('menu.list');
    Route::get('menu/tree', [MenuController::class, 'getMenuTree'])->name('menu.tree');
    Route::resource('menu', MenuController::class);

    // Organizations
    Route::get('organization/list', [OrganizationController::class, 'list'])->name('organization.list');
    Route::resource('organization', OrganizationController::class);

    // Log Activities
    Route::get('log-activity', [LogActivityController::class, 'index'])->name('log-activity.index');
    Route::get('log-activity/list', [LogActivityController::class, 'list'])->name('log-activity.list');


});
