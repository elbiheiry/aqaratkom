<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthenticatedTokenController;
use Modules\Auth\Http\Controllers\ForgotPasswordController;
use Modules\Auth\Http\Controllers\GenerateOtpController;
use Modules\Auth\Http\Controllers\RegisteredUserController;
use Modules\Auth\Http\Controllers\ResetPasswordController;
use Modules\Auth\Http\Controllers\VerifyOtpController;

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

Route::group(['middleware' => 'guest'], function () {
  Route::post('/register', RegisteredUserController::class);
  Route::post('/login', [AuthenticatedTokenController::class, 'store']);
  Route::post('/forgot-password', ForgotPasswordController::class);
  Route::post('/reset-password', ResetPasswordController::class);
});

Route::group(['middleware' => 'auth:sanctum'], function () {
  Route::post('/logout', [AuthenticatedTokenController::class, 'destroy']);
  Route::post('/generate-otp', GenerateOtpController::class);
  Route::post('/verify-otp', VerifyOtpController::class);

  Route::post('/ping', fn() => response('ping'));
});