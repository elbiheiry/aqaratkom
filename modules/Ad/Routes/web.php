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
use Modules\Ad\Http\Controllers\Admin\AdFilterController;
use Modules\Ad\Http\Controllers\Admin\AdReportController;
use Modules\Ad\Http\Controllers\Admin\AdVisitController;
use Modules\Ad\Http\Controllers\Api\AdUserController;
use Modules\Ad\Http\Controllers\Front\AdsController;

Route::get('share-ad/{ad}', function () {
})->name('share-ad');

Route::prefix('dashboard')->name('dashboard.')
    ->middleware(['auth', 'role:admin', 'permission:manage-ads'])
    ->group(function () {
        Route::resource('ad', AdController::class);
        Route::get('ad-requests', [AdController::class, 'requests'])->name('ad-requests.index');
        Route::resource('ad-visit', AdVisitController::class)->only(['index', 'destroy'])
            ->parameter('ad-visit', 'visit');
        Route::resource('ad-report', AdReportController::class)->only(['index', 'destroy'])
            ->parameter('ad-report', 'report');
        Route::get('ad-filter-age', [AdFilterController::class, 'editAge'])->name('ad-filter-age.index');
        Route::put('ad-filter-age', [AdFilterController::class, 'updateAge'])->name('ad-filter-age.update');
        Route::resource('ad-filter', AdFilterController::class)->only(['index', 'edit', 'update'])
            ->parameter('ad-filter', 'filter');
        Route::put('ad/{ad}/accept', [AdController::class, 'accept'])->name('ad.accept');
        Route::put('ad/{ad}/cancel', [AdController::class, 'cancel'])->name('ad.cancel');
    });

Route::get('ad', [AdsController::class, 'index'])->name('front.ads.index');
Route::get('ad/{ad}', [AdsController::class, 'show'])->name('front.ads.show');
Route::name('front.')->group(function () {
    Route::resource('user/ad', AdUserController::class)->except(['show'])->middleware(['auth']);
});