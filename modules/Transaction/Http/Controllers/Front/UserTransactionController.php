<?php

namespace Modules\Transaction\Http\Controllers\Front;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Transaction\Services\PaymentMethods;
use Modules\Transaction\Services\TransactionsService;
use Modules\Transaction\Transformers\TransactionResource;

class UserTransactionController extends Controller
{
    public function __construct(private TransactionsService $transactionsService)
    {
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $transactions = TransactionResource::collection($this->transactionsService->getAll(auth()->id(), $request->status));

        return [
            'data' =>  view('transaction::front.transactions', compact('transactions'))->render(),
            'has_more' => $transactions->hasMorePages(),
        ];
    }

    public function prePaid(Request $request)
    {
        $transactions = TransactionResource::collection($this->transactionsService->getPrePaid(auth()->id()));

        return [
            'data' =>  view('transaction::front.prepaid_transactions', compact('transactions'))->render(),
            'has_more' => $transactions->hasMorePages(),
        ];
    }

    public function payment(string $transactionID)
    {
        $paymentMethods = PaymentMethods::getPaymentMethods();

        $transaction =  $this->transactionsService->getByID($transactionID);

        return view('transaction::front.payment', compact('paymentMethods', 'transaction'));
    }

    public function pay(string $transactionID)
    {
        $url = $this->transactionsService->pay($transactionID);

        return redirect()->away($url['link']);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('transaction::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(string $transactionID)
    {
        $transaction = $this->transactionsService->getByID($transactionID);

        return view('transaction::front.show', compact('transaction'));
    }

    public function print(string $transactionID)
    {
        $transaction = $this->transactionsService->getByID($transactionID);

        return view('transaction::print', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('transaction::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
