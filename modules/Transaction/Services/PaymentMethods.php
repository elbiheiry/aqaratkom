<?php

namespace Modules\Transaction\Services;

use Illuminate\Support\Facades\Cache;

class PaymentMethods
{

    public static function getPaymentMethods()
    {
        return Cache::remember('payment-methods', 36000, function () {
            $service = new PaymentService();
            return $service->initiate(10);
        });
    }
}
