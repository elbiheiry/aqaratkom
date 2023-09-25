<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Coupon\Http\Controllers\CouponController;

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

Route::middleware('auth:sanctum')->prefix('coupon')->name('coupon.')->group(function () {
    Route::post('apply', [CouponController::class, 'apply']);
    // Route::post('ad-request/{ad_request}/active', [AdRequestUserController::class, 'active']);
    // Route::post('ad-request/{ad_request}/unactive', [AdRequestUserController::class, 'unactive']);
    // Route::post('ad-request/{ad_request}/refresh', [AdRequestUserController::class, 'refresh']);
    // Route::post('ad-request/{ad_request}/feature', [AdRequestUserController::class, 'addFeature']);
});