<?php

namespace Modules\Ad\Services;

use App\DataTransferObjects\QrcodeDto;
use Illuminate\Support\Facades\Storage;
use Modules\Ad\Entities\Ad;
use Modules\AdSettings\Entities\Age;
use Modules\AdSettings\Entities\AuthorityCity;
use Modules\AdSettings\Entities\PropertyFace;
use Modules\AdSettings\Entities\PropertyInstrumentPaper;
use Modules\AdSettings\Entities\PropertyUsages;
use Modules\AdSettings\Entities\PropertyUtility;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\Entities\Estate;

class AdDetailsService
{

    public function format(array $data, int $estateID)
    {
        $type =  $data['advertisementType'] == 'بيع' ? 'sell' : 'rent';
        $price = $data['propertyArea'] * $data['propertyPrice'];
        $adData = [
            'type' => $type,
            'price' => $price,
            'price_of_meters' => $data['propertyPrice'],
            'license_number' => $data['adLicenseNumber'],
            'nationality_id' => $data['advertiserId'],
            'instrument_number' => $data['deedNumber'],
            'building_number' => $data['location']['buildingNumber'],
            'postal_code' =>  $data['location']['postalCode'],
            'additional_number' => $data['location']['additionalNumber'],
            'estate_id' => $estateID,
            'has_new_details' => true,
            'ad_type_id' => $type == 'sell' ? 1 : 4,
            'status' => 'approved',
            'owner_name' => auth()->user()->name,
            'owner_phone' => auth()->user()->phone,
            'estate_id' => $estateID,
            'uuid' => \Str::uuid(),
            'accepted_at' => now(),
            'is_licensed' => true,
            'nationality_type' => request('nationality_type'),
            'is_updated' => true,
        ];
        return Ad::create($adData);
    }
    public function formatEstateDetails(array $data, array $userDetails)
    {
        $licenseUrl = $data['adLicenseUrl'];
        $qrCodeDto = new QrcodeDto($licenseUrl, 'license-qr-code');
        $qrCode = \create_license_qr_code($qrCodeDto);
        $area = $data['propertyArea'];
        $category = Category::query()->where('name', 'like', "%" . $data['propertyType'] . "%")->first();
        $city = City::query()->where('name', 'like', "%" . $data['location']['city'] . "%")->first();
        $age =  $data['propertyAge'] ? Age::query()->where('name', 'like', "%" . $data['propertyAge'] . "%")->first()?->id : null;
        $propertyFace = $data['propertyFace'] ? PropertyFace::query()->where('name', 'like', "%" . $data['propertyFace'] . "%")->first()?->id : null;
        $propertyInstrumentPaper = $data['titleDeedTypeName'] ? PropertyInstrumentPaper::query()->where('name', 'like', "%" . $data['titleDeedTypeName'] . "%")->first()?->id : null;
        $authorityCity = AuthorityCity::query()->where('id', $data['location']['cityCode'])->first();
        $lat = ($data['location']['latitude'] ?? request('lat')) ?? $authorityCity->lat;
        $lng = ($data['location']['longitude'] ?? request('lng')) ?? $authorityCity->lng;
        $bedrooms = $data['numberOfRooms'];
        $formattedData = [

            'area' => $area,
            'bedrooms' => $bedrooms,
            'city_id' => $city?->id,
            'authority_city_id' => $authorityCity?->id,
            // 'district_id' => $data['location']['districtCode'],
            'district' => $data['location']['district'],
            'street' => $data['location']['street'],
            'brokerage_license_number' => $data['brokerageAndMarketingLicenseNumber'],
            'region_id' => $data['location']['regionCode'],
            'authority_city_id' => $data['location']['cityCode'],
            'age_id' => $age,
            'type' => 'ad',
            'address' =>   $data['location']['city'] . ' ' . $data['location']['district'],
            'property_face_id' => $propertyFace,
            'property_instrument_paper_id' => $propertyInstrumentPaper,
            'authority_response' => json_encode($data),
            'rerBorders' => json_encode($data['rerBorders']),
            'qr_code' => $qrCode,
            'is_constrained' => $data['isConstrained'],
            'is_pawned' => $data['isPawned'],
            'is_halted' => $data['isHalted'],
            'is_testment' => $data['isTestment'],
            'rer_constraints' => json_encode($data['rerConstraints']),
            'street_width' => $data['streetWidth'],
            'category_id' => $category?->id,
            'lat' => $lat,
            'long' => $lng,
            'geo_hash' => \App\Helpers\Geohash::encode($lat, $lng),
            'title' => $userDetails['title'],
            'description' => $userDetails['description'],
        ];
        return Estate::create($formattedData);
    }
    public function updateEstateDetails(array $data, Estate $estate)
    {
        $licenseUrl = $data['adLicenseUrl'];
        $qrCodeDto = new QrcodeDto($licenseUrl, 'license-qr-code');
        $qrCode = \create_license_qr_code($qrCodeDto);
        $area = $data['propertyArea'];
        $category = Category::query()->where('name', 'like', "%" . $data['propertyType'] . "%")->first();
        $age =  $data['propertyAge'] ? Age::query()->where('name', 'like', "%" . $data['propertyAge'] . "%")->first()?->id : null;
        $propertyFace = $data['propertyFace'] ? PropertyFace::query()->where('name', 'like', "%" . $data['propertyFace'] . "%")->first()?->id : null;
        $propertyInstrumentPaper = $data['titleDeedTypeName'] ? PropertyInstrumentPaper::query()->where('name', 'like', "%" . $data['titleDeedTypeName'] . "%")->first()?->id : null;
        $authorityCity = AuthorityCity::query()->where('id', $data['location']['cityCode'])->first();
        $bedrooms = $data['numberOfRooms'];
        $formattedData = [

            'area' => $area,
            'bedrooms' => $bedrooms,
            'authority_city_id' => $authorityCity?->id,
            // 'district_id' => $data['location']['districtCode'],
            'district' => $data['location']['district'],
            'street' => $data['location']['street'],
            'brokerage_license_number' => $data['brokerageAndMarketingLicenseNumber'],
            'region_id' => $data['location']['regionCode'],
            'authority_city_id' => $data['location']['cityCode'],
            'age_id' => $age,
            'type' => 'ad',
            'property_face_id' => $propertyFace,
            'property_instrument_paper_id' => $propertyInstrumentPaper,
            'authority_response' => json_encode($data),
            'rerBorders' => json_encode($data['rerBorders']),
            'qr_code' => $qrCode,
            'is_constrained' => $data['isConstrained'],
            'is_pawned' => $data['isPawned'],
            'is_halted' => $data['isHalted'],
            'is_testment' => $data['isTestment'],
            'rer_constraints' => json_encode($data['rerConstraints']),
            'street_width' => $data['streetWidth'],
            'category_id' => $category?->id,
        ];
        $estate->update($formattedData);
    }

    public function formatShowDetails(array $data)
    {
        $formattedData = [];
        foreach (__('ad_details_show') as $key => $value) {
            if (!isset($data[$key]) || empty($data[$key]) || is_null($data[$key])) continue;
            if (is_array($value)) {
                foreach ($value as $k => $v) {
                    if (empty($data[$key]) || is_null($data[$key])) continue;
                    if (isset($data[$key][$k])) {
                        $formattedData[] = [
                            'name' => $v,
                            'value' => $data[$key][$k] . ''
                        ];
                    }
                }
                continue;
            }
            if ($key == 'propertyUsages' || $key == 'propertyUtilities' || $key == 'channels') {
                $formattedData[] = [
                    'name' => $value,
                    'value' => implode(', ', $data[$key])
                ];
                continue;
            }

            $formattedData[] = [
                'name' => $value,
                'value' => $data[$key] . ''
            ];
        }
        $licenseUrl = $data['adLicenseUrl'];
        $qrCodeDto = new QrcodeDto($licenseUrl, 'license-qr-code');
        $qrCode = \create_license_qr_code($qrCodeDto);
        $formattedData[] = [
            'name' => 'qr_code',
            'value' => Storage::disk($qrCodeDto->disk)->url($qrCode),
            'creationDate' => $data['creationDate'],
            'endDate' => $data['endDate'],
        ];

        return $formattedData;
    }
    public function formatUsage(array $data, int $estateID)
    {
        $propertyUsages = count($data['propertyUsages'] ?? []) ? PropertyUsages::query()->select('id')->whereIn('name', 'like', "%" . $data['propertyUsages'] . "%")->get()->pluck('id')->toArray() : [];
        $formattedData = [];
        foreach ($propertyUsages as $usage) {
            $formattedData[] = [
                'estate_id' => $estateID,
                'property_usage_id' => $usage
            ];
        }
        return $formattedData;
    }
    public function formatUtility(array $data, int $estateID)
    {
        $propertyUtilities = count($data['propertyUtilities'] ?? []) ? PropertyUtility::query()->select('id')->whereIn('name', 'like', "%" . $data['propertyUtilities'] . "%")->get()->pluck('id')->toArray() : [];
        $formattedData = [];
        foreach ($propertyUtilities as $utility) {
            $formattedData[] = [
                'estate_id' => $estateID,
                'property_utility_id' => $utility
            ];
        }
        return $formattedData;
    }
}
