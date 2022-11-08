<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthenticatedTokenController;
use Modules\Auth\Http\Controllers\RegisteredUserController;
use Modules\Auth\Http\Controllers\ResetPasswordController;
use Modules\Auth\Http\Controllers\VerifyPhoneNumberController;
use Modules\Auth\Http\Controllers\VerifyPhoneNumberNotificationController;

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

Route::prefix('/auth')->group(function () {
  Route::middleware('guest')->post('/register', [RegisteredUserController::class, 'store']);
  Route::middleware('guest')->post('/login', [AuthenticatedTokenController::class, 'store']);
  Route::middleware('guest')->post('/reset-password', [ResetPasswordController::class, 'store']);
  
  Route::middleware('auth:sanctum')->post('/logout', [AuthenticatedTokenController::class, 'destroy']);
  // WIP
  Route::middleware('auth:sanctum')->post('/phone/verification-notification', [VerifyPhoneNumberController::class, 'store']);
  Route::middleware('auth:sanctum')->post('verify-phone/{id}/{hash}', [VerifyPhoneNumberNotificationController::class, 'store']);
});