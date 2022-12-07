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
use Modules\Setting\Http\Controllers\Admin\SettingController;

Route::prefix('dashboard/settings/')
    ->name('dashboard.settings-')
    ->middleware(['auth', 'role:admin', 'permission:manage-settings'])
    ->controller(SettingController::class)
    ->group(function () {
        Route::get('apis', 'apis')->name('apis.show');
        Route::put('apis', 'updateApis')->name('apis.update');
        Route::get('contact-us', 'contactUs')->name('contact-us.show');
        Route::put('contact-us', 'updateContactUs')->name('contact-us.update');
        Route::get('auction', 'auction')->name('auction.update');
        Route::put('auction', 'updateAuction')->name('auction.update');
    });