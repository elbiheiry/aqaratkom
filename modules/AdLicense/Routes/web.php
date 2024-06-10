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
use Modules\AdLicense\Http\Controllers\Front\AddAdLicenseController;
use Modules\AdLicense\Http\Controllers\Front\AdLicenseController;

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
            Route::get('ad-license/{ad}/edit', [AdLicenseRequestsController::class, 'edit'])->name('ad-license.edit');
            Route::put('ad-license/{ad}', [AdLicenseRequestsController::class, 'update'])->name('ad-license.update');
            Route::get('ad-license/{ad}/show-invoice', [AdLicenseRequestsController::class, 'showInvoice'])->name('ad-invoice.show');
            Route::get('ad-license/{ad}/verify', [AdLicenseRequestsController::class, 'verify'])->name('ad.show-verify');
            Route::put('ad-license/{ad}/verifyAd', [AdLicenseRequestsController::class, 'verifyAd'])->name('ad.verify');
        }
    );

Route::name('front.')->middleware('auth')->group(
    function () {
        Route::get('user/ad-licence-ajax', [AdLicenseController::class, 'ajax'])->name('user.ad.licence');
        Route::resource('license-request', AdLicenseController::class)->only(['create', 'store']);
        Route::get('/user/{ad}/add-license-number', [AddAdLicenseController::class, 'showForm'])->name('user.ad.add-license-number');
        Route::post('/user/{ad}/add-license-number', [AddAdLicenseController::class, 'store'])->name('user.ad.add-license-number.store');
        Route::get('/user/{ad}/pay-fees', [AdLicenseController::class, 'showPayFeesForm'])->name('user.ad-license.show-pay-fees');
        Route::post('/user/{ad}/pay-fees', [AdLicenseController::class, 'payFees'])->name('user.ad-license.pay-fees');
        Route::get('ownership-data', [AdLicenseController::class, 'showPropertyForm'])->name('ad-license.ownership-data.show');
        Route::post('ownership-data', [AdLicenseController::class, 'storePropertyData'])->name('ad-license.ownership-data.store');
    }
);
