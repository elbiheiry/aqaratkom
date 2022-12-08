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
use Modules\Auction\Http\Controllers\Admin\BidRequestController;

Route::get('share-auction/{auction}', function () {
})->name('share-auction');

Route::prefix('dashboard')->name('dashboard.')
    ->middleware(['auth', 'role:admin', 'permission:manage-auctions'])
    ->group(function () {
        Route::resource('bid-request', BidRequestController::class)->only(['index', 'update', 'destroy']);
        // Route::resource("category/{category}/attribute")->except(['index', 'store']);
    });