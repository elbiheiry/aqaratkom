<?php

namespace Modules\Transaction\Services\Handlers;

use Illuminate\Database\Eloquent\Model;
use Modules\Ad\Services\AdService;
use Modules\Transaction\Contracts\IPaymentHandler;

class AdFeatureHandler implements IPaymentHandler
{
    public function handle(Model $ad)
    {
        $adService = new AdService();
        $adService->addFeature($ad);
        /**
         * make feature logic
         */
    }
}
