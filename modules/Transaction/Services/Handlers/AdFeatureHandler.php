<?php

namespace Modules\Transaction\Services\Handlers;

use Illuminate\Database\Eloquent\Model;
use Modules\Transaction\Contracts\IPaymentHandler;

class AdFeatureHandler implements IPaymentHandler
{
    public function handle(Model $ad)
    {
        /**
         * make feature logic
         */
    }
}