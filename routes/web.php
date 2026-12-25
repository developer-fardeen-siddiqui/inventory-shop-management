<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return redirect('/admin/login');
});

/**shops */
Route::get('shops/create', [ShopController::class, 'create'])->name('shops.create');
    
Route::prefix('admin')->name('admin.')->group(function () {
    /**login view routes */
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    /**login route */
    Route::post('/login', [AuthController::class, 'login'])->name('post-login');
    /**logout route */
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    /***profile route  ***/
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('edit-user-profile');

    /***update profile route **/
    Route::post('profile/update/{id}', [AuthController::class, 'updateProfile'])->name('update.user-profile');
    /**change-password route */
    Route::get('/change-password', [AuthController::class, 'changePassword'])->name('change-password');
    /**update change password route */
    Route::post('/change-password/update', [AuthController::class, 'updatePassword'])->name('update-password');
});



Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        /**dashboard routes */
        Route::resource('dashboard', DashboardController::class);
        /**permissions route */
        Route::resource('permission', PermissionController::class);
        /**roles route */
        Route::resource('role', RoleController::class);
             /**users */
        Route::resource('users', UserController::class);
       
    });
});