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

Route::prefix('transaction')->group(function () {
    Route::get('/', 'TransactionController@index');
});

Route::get('success-payment', function () {
    dd(request()->all());
})->name('success-payment');
Route::get('failed-payment', function () {
    dd(request()->all());
})->name('failed-payment');
