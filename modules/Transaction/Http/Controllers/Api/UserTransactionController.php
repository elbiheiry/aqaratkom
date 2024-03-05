<?php

namespace Modules\Transaction\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Modules\Transaction\Http\Requests\TransactionFilterRequest;
use Modules\Transaction\Services\TransactionsService;
use Modules\Transaction\Transformers\TransactionResource;
use Modules\Transaction\Transformers\TransactionShowResource;

class UserTransactionController extends Controller
{
    public function __construct(private TransactionsService $service)
    {
    }
    public function index(TransactionFilterRequest $request)
    {
        $transactions = $this->service->getAll(auth()->id(), $request->get('status'));
        return TransactionResource::collection($transactions);
    }
    public function show(string $transactionID)
    {
        $transaction = $this->service->getByID($transactionID);
        return new TransactionShowResource($transaction);
    }
    public function print(string $transactionID)
    {
        $transaction = $this->service->getByID($transactionID);
        return view('transaction::print', compact('transaction'));
    }
    public function pay(string $transactionID)
    {
        return $this->service->pay($transactionID);
    }
    public function prepaid()
    {
        $transactions = $this->service->getPrePaid(auth()->id());
        return TransactionResource::collection($transactions);
    }
}