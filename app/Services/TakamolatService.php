<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TakamolatService
{

    public static function createRequest($licenceNumber , $advertiserId)
    {

        return Http::withHeaders([
            "X-IBM-Client-Id" => "",
            "X-IBM-Client-Secret" => ""
        ])->get('https://integration-gw.housingapps.sa/nhc/dev/v1/brokerage/AdvertisementValidator?adLicenseNumber='.$licenceNumber.'&advertiserId='.$advertiserId.'&idType=1')->json();
    }
}
