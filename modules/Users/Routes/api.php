<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\Admin\CompaniesController as AdminCompaniesController;
use Modules\Users\Http\Controllers\Admin\MarketersController as AdminMarketersController;
use Modules\Users\Http\Controllers\Api\MarketersController;
use Modules\Users\Http\Controllers\Api\CompaniesController;
use Modules\Users\Http\Controllers\Api\OwnersController;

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

Route::apiResource('company', CompaniesController::class)->only(['index', 'show']);
Route::get('company/{company}/ads', [CompaniesController::class, 'ads']);
Route::apiResource('marketer', MarketersController::class)->only(['index', 'show']);
Route::get('marketer/{marketer}/ads', [MarketersController::class, 'ads']);
Route::get('owner/{owner}/ads', [OwnersController::class, 'ads']);
Route::get('owner/{owner}', [OwnersController::class, 'show']);
Route::get('marketer/{marketer}/contact', [MarketersController::class, 'contact'])->middleware('auth:sanctum');

Route::get('companies-search', [AdminCompaniesController::class, 'search'])->name('companies.search');
Route::get('marketers-search', [AdminMarketersController::class, 'search'])->name('marketers.search');
