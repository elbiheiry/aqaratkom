<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Transaction\Http\Controllers\Api\TransactionController;
use Modules\Transaction\Http\Controllers\Api\UserTransactionController;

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

Route::middleware('auth:api')->get('/transaction', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->prefix('/v1/user')->group(function () {
    Route::get('/transactions', [UserTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/pre-paid', [UserTransactionController::class, 'prepaid'])->name('transactions.prepaid');
    Route::get('/transactions/{transactionID}', [UserTransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transactionID}/pay', [UserTransactionController::class, 'pay'])->name('transactions.print');
    Route::get('/transactions/{transactionID}/print', [UserTransactionController::class, 'print'])->name('transactions.print');
});
Route::get('/transaction-callback', TransactionController::class)->name('transaction.callback');
