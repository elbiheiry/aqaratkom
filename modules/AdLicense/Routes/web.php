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
use Modules\Ad\Http\Controllers\Admin\AdController;
use Modules\AdLicense\Http\Controllers\Admin\AdLicenseRequestsController;

Route::prefix('adlicense')->group(function () {
    Route::get('/', 'AdLicenseController@index');
});

Route::prefix('dashboard')->name('dashboard.')
    ->middleware(['auth', 'role:admin'])
    ->group(
        function () {
            Route::get('ad-license/pending', [AdLicenseRequestsController::class, 'pending'])->name('ad-license-requests-pending.index');
            Route::get('ad-license/completed', [AdLicenseRequestsController::class, 'completed'])->name('ad-license-requests-completed.index');
            Route::get('ad-license/{ad}', [AdLicenseRequestsController::class, 'show'])->name('ad-license.show');
            Route::get('ad-license/{ad}/show-invoice', [AdLicenseRequestsController::class, 'showInvoice'])->name('ad-invoice.show');
            Route::get('ad-license/{ad}/verify', [AdLicenseRequestsController::class, 'verify'])->name('ad.show-verify');
            Route::put('ad-license/{ad}/verifyAd', [AdLicenseRequestsController::class, 'verifyAd'])->name('ad.verify');
        }
    );
