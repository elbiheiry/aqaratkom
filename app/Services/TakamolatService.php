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
            ->get($link . '/v1/brokerage/AdvertisementValidator?adLicenseNumber=' . $licenceNumber . '&advertiserId=' . $advertiserId . '&idType=' . $idType);

        if ($response->successful()) {
            $data = $response->json();
            if ($data['Body']['success']) {
                return [
                    'success' => $data['Body']['result']['isValid'],
                    'message' => $data['Body']['result']['isValid'] ? 'تم التحقق من العقار بنجاح' : __('messages.license_is_not_found'),
                    'body' => $data['Body']['result']['isValid'] ? $data['Body']['result']['advertisement'] : []
                ];
            } else
                return [
                    'success' => false,
                    'message' => $data['Body']['result']['message'],
                    'body' => [],
                ];
        }
        // error
        if ($response->status() == 400) {
            $data = $response->json();
            return [
                'success' => false,
                'message' => __('messages.something_happened'),
            ];
        }
        return [
            'success' => false,
            'message' => __('messages.something_happened'),
        ];
    }

    public static function createRequest2(string $licenceNumber, string $advertiserId, int $idType)
    {
        $link = \config('takamolat.mode') == 'sandbox' ? 'https://integration-gw.housingapps.sa/nhc/dev' : 'https://integration-gw.nhc.sa/nhc/prod';
        $response = Http::withHeaders([
            "X-IBM-Client-Id" => \config('takamolat.client_id'),
            "X-IBM-Client-Secret" => \config('takamolat.client_secret'),
        ])
            ->get($link . '/v2/brokerage/AdvertisementValidator?adLicenseNumber=' . $licenceNumber . '&advertiserId=' . $advertiserId . '&idType=' . $idType);

        if ($response->successful()) {
            $data = $response->json();
            if ($data['Body']['success']) {
                return [
                    'success' => $data['Body']['result']['isValid'],
                    'message' => $data['Body']['result']['isValid'] ? 'تم التحقق من العقار بنجاح' : __('messages.license_is_not_found'),
                    'body' => $data['Body']['result']['isValid'] ? $data['Body']['result']['advertisement'] : []
                ];
            } else
                return [
                    'success' => false,
                    'message' => $data['Body']['result']['message'],
                    'body' => [],
                ];
        }
        // error
        if ($response->status() == 400) {
            $data = $response->json();
            return [
                'success' => false,
                'message' => __('messages.something_happened'),
            ];
        }
        return [
            'success' => false,
            'message' => __('messages.something_happened'),
        ];
    }
}
