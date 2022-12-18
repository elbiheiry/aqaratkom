<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\Admin\AdminAuthenticationController;
use Modules\Auth\Http\Controllers\Admin\AdminForgotPasswordController;
use Modules\Auth\Http\Controllers\Admin\ChangePasswordController;
use Modules\Auth\Http\Controllers\Admin\ChangeProfileController;
use Modules\Auth\Http\Controllers\AuthenticatedSessionController;
use Modules\Auth\Http\Controllers\DashboardController;
use Modules\Auth\Http\Controllers\NewPasswordController;
use Modules\Auth\Http\Controllers\PasswordResetLinkController;

// Admin routes
Route::group(['prefix' => 'dashboard'], function () {
    Route::group(['middleware' => 'guest'], function () {
        Route::get('login', AdminAuthenticationController::class)->name('admin.login');
        Route::get('forgot-password', AdminForgotPasswordController::class)->name('admin.password.request');
    });

    Route::group(['middleware' => ['auth', 'role:admin']], function () {
        Route::any('/', DashboardController::class)->name('dashboard');
        Route::get('change-password', [ChangePasswordController::class, 'showForm'])->name('dashboard.change-password.index');
        Route::post('change-password', [ChangePasswordController::class, 'store'])->name('dashboard.change-password.store');
        Route::get('change-profile', [ChangeProfileController::class, 'showForm'])->name('dashboard.change-profile.index');
        Route::post('change-profile', [ChangeProfileController::class, 'store'])->name('dashboard.change-profile.store');
    });
});

// Shared routes
Route::group(['middleware' => 'auth'], function () {
    Route::any('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::group(['middleware' => 'guest'], function () {
    Route::get('login', function () {
        return 'WIP';
    })->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('forgot-password', PasswordResetLinkController::class)->name('password.email');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
});