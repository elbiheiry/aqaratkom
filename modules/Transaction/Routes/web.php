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
use Modules\Transaction\Http\Controllers\Admin\TransactionController;
use Modules\Transaction\Http\Controllers\Api\UserTransactionController as ApiUserTransactionController;
use Modules\Transaction\Http\Controllers\Front\UserTransactionController;
use Modules\Transaction\Services\PaymentService;

Route::middleware(['auth:sanctum', 'role:admin'])->name('dashboard.')->prefix('dashboard')->group(function () {

    Route::get('transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('transaction/package-bills', [TransactionController::class, 'getPackageBills'])->name('package_bills.index');
    Route::get('transaction/service-bills', [TransactionController::class, 'getServiceBills'])->name('service_bills.index');
    Route::get('transaction/vat-bills', [TransactionController::class, 'getVatBills'])->name('vat_bills.index');
    Route::get('transaction/package-bills/{transaction}', [TransactionController::class, 'showPackageBills'])->name('package_bills.show');
    Route::get('transaction/package-bills/{transaction}/print', [TransactionController::class, 'printPackageBills'])->name('package_bills.print');
    Route::get('transaction/package-bills/edit/{transaction}', [TransactionController::class, 'editPackageBills'])->name('package_bills.edit');
    Route::put('transaction/package-bills/edit/{id}', [TransactionController::class, 'updatePackageBills'])->name('package_bills.update');
    Route::get('transaction-export', [TransactionController::class, 'exportExcel'])->name('transaction.export');
});
Route::group(['middleware' => 'auth'], function () {
    Route::name('front.')->prefix('profile/')->group(function () {
        Route::get('/transactions/ajax', [UserTransactionController::class, 'index'])->name('transactions.ajax');
        Route::get('/pre-paid-transactions/ajax', [UserTransactionController::class, 'prePaid'])->name('prepaid-transactions.ajax');
        Route::get('/transactions/{transactionID}', [UserTransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{transactionID}/print', [UserTransactionController::class, 'print'])->name('transactions.print');
        Route::get('/payment/{transactionID}', [UserTransactionController::class, 'payment'])->name('transactions.payment');
        Route::post('/pay/{transactionID}', [UserTransactionController::class, 'pay'])->name('transactions.pay');
    });
});

Route::get('success-payment', function () {
    $service = new PaymentService();
    $status = $service->checkPayment(request()->paymentId, request()->Id);
    return redirect()->route('payment', ['status' => $status]);
})->name('success-payment');
Route::get('failed-payment', function () {
    $service = new PaymentService();
    $status = $service->checkPayment(request()->paymentId, request()->Id);
    //return query params back
    return redirect()->route('payment', ['status' => $status]);
})->name('failed-payment');
Route::get('/transactions/{transactionID}/print', [ApiUserTransactionController::class, 'print'])->name('user.transactions.print');
