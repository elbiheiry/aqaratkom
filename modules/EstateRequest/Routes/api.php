<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\EstateRequest\Http\Controllers\Api\V1\EstateRequestController;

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

Route::apiResource('estate-request', EstateRequestController::class)->only(['index', 'store']);
Route::post('estate-request/{request}/pay', [EstateRequestController::class, 'pay'])->name('estate-request.pay');
Route::get('estate-request/{request}', [EstateRequestController::class, 'show'])->name('estate-request.show');
Route::post('estate-request/{request}/cancel', [EstateRequestController::class, 'cancel'])->name('estate-request.cancel');
Route::put('estate-request/{estate}', [EstateRequestController::class, 'update'])->name('estate-request.update');
Route::get('/estate-price', function () {
    return response()->json([
        'data' => collect(__('admin.estate_request'))->map(function ($item, $key) {
            return [
                'key' => $key,
                'value' => $item,
            ];
        })->values()->toArray(),
    ]);
});
