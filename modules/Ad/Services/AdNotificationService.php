<?php

namespace Modules\Ad\Services;

use Modules\Ad\Entities\Ad;
use Illuminate\Support\Facades\Http;
use Modules\Ad\Enums\AdNotificationReasonEnum;
use Modules\Ad\Enums\AdNotificationTypeEnum;

class AdNotificationService
{
    public function formatDetails(
        // Ad $ad,
        array $authorityData,
        string $shareLink,
        string $qrCode,
        AdNotificationTypeEnum $type,
        AdNotificationReasonEnum $reason
    ) {
        $authority_response = $authorityData;
        // json_decode($ad->estate->authority_response, true);
        return [
            'platformOwnerId' => config('takamolat.platform_owner_id'),
            'platformId' => config('takamolat.platform_id'),
            'operationType' => $type->value,
            'operationReason' => $reason->value,
            // 'adLinkInPlatform' => $ad->shareLink,
            'adLinkInPlatform' => $shareLink,
            'adLicenseURL' => $authority_response['adLicenseUrl'],
            'adLicenseNumber' => $authority_response['adLicenseNumber'],
            'brokerageAndMarketingLicenseNumber' => $authority_response['brokerageAndMarketingLicenseNumber'],
            'titleDeedNumber' => $authority_response['deedNumber'],
            'creationDate' => $authority_response['creationDate'],
            'endDate' => $authority_response['endDate'],
            'advertiserId' => $authority_response['advertiserId'],
            'advertiserName' => $authority_response['advertiserName'],
            'advertiserMobile' => $authority_response['phoneNumber'],
            'channels' => $authority_response['channels'],
            'isConstrained' => $authority_response['isConstrained'],
            'nationalAddress' => [
                "region" => $authority_response['location']['region'],
                "city" => $authority_response['location']['city'],
                "district" => $authority_response['location']['district'],
                "postalCode" => $authority_response['location']["postalCode"],
                "streetName" => $authority_response['location']["street"],
                "buildingNo" => $authority_response['location']["buildingNumber"],
                "additionalNo" => $authority_response['location']["additionalNumber"],
                "adMapLongitude" => $authority_response['location']["longitude"],
                "adMapLatitude" => $authority_response['location']["latitude"],
            ],
            'propertyFace' => $authority_response['propertyFace'],
            'propertyType' => $authority_response['propertyType'],
            'propertyArea' => $authority_response['propertyArea'],
            'propertyUsage' => $authority_response['propertyUsages'],
            'streetWidth' => $authority_response['streetWidth'],
            "propertyAge" => $authority_response['propertyAge'],
            "price" => $authority_response["propertyPrice"],
            "roomsNumber" => $authority_response["numberOfRooms"],
            "propertyUtilities" => $authority_response["propertyUtilities"],
            "adType" => $authority_response["advertisementType"],
            "constraints" => $authority_response["rerConstraints"],
            "obligationsOnTheProperty" => $authority_response["obligationsOnTheProperty"],
            "guaranteesAndTheirDuration" => $authority_response["guaranteesAndTheirDuration"],
            "planNumber" => $authority_response["planNumber"],
            "landNumber" => $authority_response["landNumber"],
            "complianceWithTheSaudiBuildingCode" => $authority_response["complianceWithTheSaudiBuildingCode"],
            // "qrCode" => $ad->estate->qr_code,
            "qrCode" => $qrCode,
            "titleDeedType" => $authority_response["titleDeedTypeName"],
            "northLimitName" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]['northLimitName'],
            "northLimitDescription" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["northLimitDescription"],
            "northLimitLengthChar" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["northLimitLengthChar"],
            "eastLimitName" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["eastLimitName"],
            "eastLimitDescription" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["eastLimitDescription"],
            "eastLimitLengthChar" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["eastLimitLengthChar"],
            "westLimitName" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["westLimitName"],
            "westLimitDescription" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["westLimitDescription"],
            "westLimitLengthChar" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["westLimitLengthChar"],
            "southLimitName" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["southLimitName"],
            "southLimitDescription" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["southLimitDescription"],
            "southLimitLengthChar" => is_null($authority_response["borders"]) ? "" : $authority_response["borders"]["southLimitLengthChar"],
            "borders" => $authority_response["rerBorders"],
            "adSource" => $authority_response["adSource"],
            "landTotalPrice" => $authority_response["landTotalPrice"],
            "totalAnnualRentForTheLand" =>  $authority_response["landTotalAnnualRent"],
            "notes" => $authority_response["notes"],
            "locationDescriptionAccordingToDeed" => $authority_response["locationDescriptionOnMOJDeed"]
        ];
    }
    public function sendNotification(array $data)
    {
        $link = \config('takamolat.mode') == 'sandbox' ? 'https://integration-gw.housingapps.sa/nhc/dev' : 'https://integration-gw.nhc.sa/nhc/prod';
        $response = Http::withHeaders([
            "X-IBM-Client-Id" => \config('takamolat.client_id'),
            "X-IBM-Client-Secret" => \config('takamolat.client_secret'),
            "RefId" => 1
        ])
            ->post($link . '/v1/brokerage/PlatformCompliance', $data);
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