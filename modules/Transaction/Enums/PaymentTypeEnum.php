<?php

namespace Modules\Transaction\Enums;

//create enum
enum PaymentTypeEnum: string
{
    case AdFeature = 'ad_feature';
    case AdvertisingLicense = 'advertising_license';
    case Subscription = 'subscription';
    case BuyRentPrice = 'buy_rent_price';
    case EstateRequest = 'estate_request';
}