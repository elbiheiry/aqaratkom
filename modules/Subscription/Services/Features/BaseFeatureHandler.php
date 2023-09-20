<?php

namespace Modules\Subscription\Services\Features;

use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Transaction\Services\Handlers\AdFeatureHandler;

class BaseFeatureHandler
{

    public static function make(PackageFeatureTypeEnum $enum)
    {


        return match ($enum) {
            PackageFeatureTypeEnum::AdFeature => new AdFeatureHandler(),
                // PackageFeatureTypeEnum::AdvertisingLicense => new AdLicensingHandler(),
                // PackageFeatureTypeEnum::MarketingAdByAqaratikom => new AdLicensingHandler(),
                // PackageFeatureTypeEnum::MarketingAdByMarketer => new AdLicensingHandler(),
                // PackageFeatureTypeEnum::NormalAds => new AdLicensingHandler(),
                // PackageFeatureTypeEnum::AdRequest => new AdLicensingHandler(),
                // PackageFeatureTypeEnum::ContactMarketers => new AdLicensingHandler(),
            default => throw new \Exception('Invalid package feature type')
        };
    }
}
