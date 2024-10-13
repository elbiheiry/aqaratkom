<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Ad\Http\Controllers\AdMapController;
use Modules\Ad\Http\Controllers\Api\AdFilterController;
use Modules\Ad\Http\Controllers\Api\AdController;
use Modules\Ad\Http\Controllers\Api\AdDetailsController;
use Modules\AdLicense\Http\Controllers\Api\AdLicenseController;
use Modules\Ad\Http\Controllers\Api\AdMarketingController;
use Modules\Ad\Http\Controllers\Api\AdMarketingUserController;
use Modules\Ad\Http\Controllers\Api\AdRequestController;
use Modules\Ad\Http\Controllers\Api\AdRequestUserController;
use Modules\Ad\Http\Controllers\Api\AdTypeController;
use Modules\Ad\Http\Controllers\Api\AdUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



Route::get('ad/{ad}', [AdController::class, 'show']);
Route::post('ad', [AdController::class, 'index']);
Route::post('ad-map', [AdController::class, 'getMapAds']);
Route::post('ad-map-geo-hash', AdMapController::class);



Route::get('ad-filters', AdFilterController::class);
Route::post('ad/{ad}/report', [AdController::class, 'report']);
Route::post('ad/{ad}/visit', [AdController::class, 'visit']);

Route::middleware('auth:sanctum')->prefix('user')->name('user.')->group(function () {
    Route::apiResource('ad', AdUserController::class);
    Route::post('ad/{ad}/active', [AdUserController::class, 'active']);
    Route::post('ad/{ad}/unactive', [AdUserController::class, 'unactive']);
    Route::delete('ad/{ad}/media/{media}', [AdUserController::class, 'deleteMedia']);
    Route::post('ad/{ad}/refresh', [AdUSerController::class, 'refresh']);
    Route::post('ad/{ad}/feature', [AdUSerController::class, 'addFeature']);


    Route::post('ad/{ad}/buy-ad-feature', [AdUSerController::class, 'buyAdFeature']);
});
Route::get('ad-search', [AdController::class, 'search'])->name('ad.search');
