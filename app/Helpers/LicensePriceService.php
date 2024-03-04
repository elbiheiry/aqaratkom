<?php

namespace App\Helpers;

use Modules\Setting\Services\SettingsService;

class LicensePriceService
{
    public static function getPrice(): float
    {
        $userType = auth()->user()->type;
        $licensePriceKey = match ($userType) {
            'owner' => 'ad-license-price',
            'marketer' => 'ad-license-marketer-price',
            'company' => 'ad-license-company-price',
        };
        return floatval(SettingsService::getSingle('ad_license', $licensePriceKey)['value']);
    }
}
