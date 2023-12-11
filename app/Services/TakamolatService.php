<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TakamolatService
{

    public static function createRequest(string $licenceNumber, string $advertiserId, int $idType)
    {
        $link = \config('takamolat.mode') == 'sandbox' ? 'https://integration-gw.housingapps.sa/nhc/dev' : 'https://integration-gw.nhc.sa/nhc/prod';
        $response = Http::withHeaders([
            "X-IBM-Client-Id" => \config('takamolat.client_id'),
            "X-IBM-Client-Secret" => \config('takamolat.client_secret'),
        ])
            ->get($link . '/v1/brokerage/AdvertisementValidator?adLicenseNumber=' . $licenceNumber . '&advertiserId=' . $advertiserId . '&idType=' . $idType)->json();
        \dump($response);
        dd($response->json());
        if ($response->successful()) {
            $data = $response->json();
        }
        return null;
    }
}