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
use Modules\Ad\Http\Controllers\Front\AdMarketingController as ControllersAdMarketingController;
use Modules\Ad\Http\Controllers\Admin\AdController;
use Modules\Ad\Http\Controllers\Admin\AdFilterController;

use Modules\Ad\Http\Controllers\Admin\AdVisitController;
use Modules\Ad\Http\Controllers\Front\AdRequestController as FrontAdRequestController;
use Modules\Ad\Http\Controllers\Front\User\AdsController as UserAdsController;
use Modules\Ad\Http\Controllers\Front\AdsController;
use Modules\Ad\Http\Controllers\Front\AdStepController;
use Modules\Ad\Http\Controllers\Front\CheckLicenseController;
use Modules\AdLicense\Http\Controllers\Front\AdLicenseController;
use Modules\Ad\Http\Controllers\Front\User\AdMarketingController as UserAdMarketingController;

Route::prefix('dashboard')->name('dashboard.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::resource('ad', AdController::class);
        Route::get('unlicensed-ad', [AdController::class, 'unlicensed'])->name('unlicensed-ad.index');
        // Route::resource('ad-market', AdMarketingController::class);
        //ad marketing routes
        // Route::get('/ad-marketing', [AdMarketingController::class, 'index'])->name('ad-marketing.index');
        // Route::get('/ad-marketing/create', [AdMarketingController::class, 'create'])->name('ad-marketing.create');
        // Route::post('/ad-marketing/store', [AdMarketingController::class, 'store'])->name('ad-marketing.store');
        // Route::get('ad-requests', [AdController::class, 'requests'])->name('ad-requests.index');
        Route::resource('ad-visit', AdVisitController::class)->only(['index', 'destroy'])
            ->parameter('ad-visit', 'visit');
        // Route::resource('ad-request', AdRequestController::class)
        //     ->parameter('ad-request', 'request');
        // Route::resource('ad-report', AdReportController::class)->only(['index', 'destroy'])
        //     ->parameter('ad-report', 'report');
        Route::get('ad-filter-age', [AdFilterController::class, 'editAge'])->name('ad-filter-age.index');
        Route::put('ad-filter-age', [AdFilterController::class, 'updateAge'])->name('ad-filter-age.update');
        Route::resource('ad-filter', AdFilterController::class)->only(['index', 'edit', 'update'])
            ->parameter('ad-filter', 'filter');
        // Route::put('ad/{ad}/accept', [AdController::class, 'accept'])->name('ad.accept');
        // Route::put('ad/{ad}/cancel', [AdController::class, 'cancel'])->name('ad.cancel');

        // Route::put('ad-request/{ad}/accept', [AdRequestController::class, 'accept'])->name('ad_request.accept');
        // Route::put('ad-request/{ad}/cancel', [AdRequestController::class, 'cancel'])->name('ad_request.cancel');
    });

Route::get('aqar', [AdsController::class, 'index'])->name('front.aqar.index');
Route::get('marketing-requests', [ControllersAdMarketingController::class, 'index'])->name('front.marketing-requests.index')->middleware(['auth']);
Route::get('aqar/{ad}', [AdsController::class, 'show'])->name('front.aqar.show');

//ad-request-front
Route::get('aqar/requests', [FrontAdRequestController::class, 'index'])->name('front.aqar.requests.index');
Route::get('aqar/requests/{ad}', [FrontAdRequestController::class, 'show'])->name('front.aqar.requests.show');

Route::name('front.')->prefix('user')->middleware(['auth'])->group(function () {

    Route::get('check-license', [CheckLicenseController::class, 'showForm'])->name('user.check-license.show-form');
    Route::post('check-license', [CheckLicenseController::class, 'store'])->name('user.check-license.store');
    Route::get('ad-ajax', [UserAdsController::class, 'ajax'])->name('user.ad.ajax');
    Route::get('ad-marketing-ajax', [UserAdMarketingController::class, 'ajax'])->name('user.ad.marketing');
    Route::post('ad/{ad}/refresh', [UserAdsController::class, 'refresh'])->name('user.ad.refresh');
    Route::post('ad/{ad}/active', [UserAdsController::class, 'active'])->name('user.ad.active');
    Route::post('ad/{ad}/unactive', [UserAdsController::class, 'unactive'])->name('user.ad.unactive');
    Route::delete('ad/{ad}', [UserAdsController::class, 'destroy'])->name('user.ad.destroy');
    Route::resource('ad', UserAdsController::class)->except(['show']);
    Route::delete('media/{media}', [UserAdsController::class, 'destroyMedia'])->name('user.ad.media.destroy');
    Route::get('ad-steps', [AdStepController::class, "showForm"])->name('user.ad-steps.show-form');
    Route::post('ad-steps', [AdStepController::class, "redirect"])->name('user.ad-steps.redirect');
    // Route::resource('ad-marketing', UserAdMarketingController::class)->only(['create', 'store']);
    Route::get('/ad/{ad}/add-feature', [UserAdsController::class, 'addFeature'])->name('user.ad.add-feature');
    Route::get('/ad/{ad}/feature-packages', [UserAdsController::class, 'showFeaturePackages'])->name('user.ad.show-feature-packages');
    Route::get('/show-ad-feature', [UserAdsController::class, 'showFeatureForm'])->name('user.ad.show-feature-form');
    Route::post('/ad/{ad}/buy-ad-feature', [UserAdsController::class, 'buyAdFeature'])->name('user.ad.buy-feature');
});