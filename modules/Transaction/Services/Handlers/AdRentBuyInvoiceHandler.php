<?php

namespace Modules\Transaction\Services\Handlers;

use Illuminate\Database\Eloquent\Model;
use Modules\Ad\Services\AdService;
use Modules\Transaction\Contracts\IPaymentHandler;
use Modules\Transaction\Entities\Transaction;

class AdRentBuyInvoiceHandler implements IPaymentHandler
{
    public function handle(Transaction $transaction)
    {
        $transaction->transactionable->is_paid_rent = true;
        $transaction->transactionable->save();
    }
}