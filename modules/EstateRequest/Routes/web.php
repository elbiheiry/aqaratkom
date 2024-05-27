<?php

use Illuminate\Support\Facades\Route;
use Modules\EstateRequest\Http\Controllers\Admin\EstateRequestController as AdminEstateRequestController;
use Modules\EstateRequest\Http\Controllers\EstateRequestController;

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

Route::prefix('dashboard')->name('dashboard.estaterequest.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('estate-requests/{type}', [AdminEstateRequestController::class, 'index'])->name('index');
        Route::get('estate-requests/{estateRequest}/show', [AdminEstateRequestController::class, 'show'])->name('show');
        Route::get('estate-requests/{estateRequest}/edit', [AdminEstateRequestController::class, 'edit'])->name('edit');
        Route::put('estate-requests/{estateRequest}/update', [AdminEstateRequestController::class, 'update'])->name('update');
        Route::delete('estate-requests/{estateRequest}/delete', [AdminEstateRequestController::class, 'destroy'])->name('delete');
        Route::get('estate-requests/{estateRequest}/confirmRequest', [AdminEstateRequestController::class, 'confirmRequest'])->name('confirmRequest');
    });
