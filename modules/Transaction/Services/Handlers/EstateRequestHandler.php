<?php

namespace Modules\Transaction\Services\Handlers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Services\AdService;
use Modules\Subscription\Entities\SubscriptionFeature;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Transaction\Contracts\IPaymentHandler;
use Modules\Transaction\Entities\Transaction;

class EstateRequestHandler implements IPaymentHandler
{
    public function handle(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            if ($transaction->status != "approved")
                return;
            $request = $transaction->transactionable;
            $request->update([
                // 'status' => 'approved',
                'payment_status' => 'approved',
            ]);
        });
    }
}