<?php

namespace Modules\Package\Enums;

enum PackageFeatureTypeEnum: string
{
    case AdFeature = 'ad_feature';
    case AdvertisingLicense = 'advertising_license';
    case MarketingAdByAqaratikom = 'marketing_ad_by_aqaratikom';
    case MarketingAdByMarketer = 'marketing_ad_by_marketer';
    case NormalAds = 'normal_ads';
    case AdRequest = 'ad_request';
    case ContactMarketers = 'contact_marketers';
}