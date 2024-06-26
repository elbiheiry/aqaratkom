<?php

namespace Modules\Ad\Services;

use App\DataTransferObjects\QrcodeDto;
use App\Exceptions\AdDetailsIsNotCorrectException;
use App\Services\TakamolatService;
use Illuminate\Support\Facades\DB;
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
use Modules\Estate\Services\EstateService;
use Modules\Setting\Services\SettingsService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;

class AdDetailsService
{

    public function format(array $data, int $estateID)
    {
        $type =  $data['advertisementType'] == 'بيع' ? 'sell' : 'rent';
        if ($data['propertyType'] == 'ارض')
            $price = $data['landTotalPrice'];
        elseif ($type == 'rent')
            $price = $data['landTotalAnnualRent'] ?? $data['propertyPrice'];
        else
            $price = $data['propertyPrice'];
        $adData = [
            'type' => $type,
            'price' => $price,
            'user_price' => $data['user_price'],
            'price_of_meters' => $data['propertyPrice'],
            'license_number' => $data['adLicenseNumber'],
            'nationality_id' => $data['advertiserId'],
            'estate_id' => $estateID,
            'ad_type_id' => $type == 'sell' ? 1 : 4,
            'status' => 'approved',
            'owner_name' => auth()->user()->name,
            'owner_phone' => auth()->user()->phone,
            'estate_id' => $estateID,
            'uuid' => \Str::uuid(),
            'accepted_at' => now(),
            'is_licensed' => true,
        ];
        $adData = array_merge($adData, $this->formatAdSharedDetails($data));
        return Ad::create($adData);
    }
    public function updateAdDetails(array $data, Ad $ad, $request = [])
    {
        $updated_data = $this->formatAdSharedDetails($data);

        array_merge($request, $updated_data);
        $ad->update($updated_data);
        $this->updateEstateDetails($data, $ad->estate);
        $propertyUsages = $this->formatUsage($data, $ad->estate->id);
        $propertyUtilities = $this->formatUtility($data, $ad->estate->id);
        if (count($propertyUsages) > 0)
            DB::table('estate_property_usages')->insert($propertyUsages);
        if (count($propertyUtilities) > 0)
            DB::table('estate_property_utilities')->insert($propertyUtilities);
    }
    public function formatAdSharedDetails(array $data)
    {
        $data = [
            'instrument_number' => $data['deedNumber'],
            'building_number' => $data['location']['buildingNumber'],
            'postal_code' =>  $data['location']['postalCode'],
            'additional_number' => $data['location']['additionalNumber'],
            'has_new_details' => true,
            'is_updated' => true,
            'is_converted' => true,
            'is_failed' => false,
            'failed_reason' => null,
        ];
        if (!app()->runningInConsole()) {
            $data['nationality_type'] = request('nationality_type');
        }
        return $data;
    }
    public function formatEstateDetails(array $data, array $userDetails)
    {

        $city = City::query()->where('name', 'like', "%" . $data['location']['city'] . "%")->first();
        if (is_null($city)) {
            $city = City::create([
                'name' => $data['location']['city'],
                'lat' => 0.0,
                'long' => 0.0,
                'priority' => 100000
            ]);
        }
        $authorityCity = AuthorityCity::query()->where('authority_id', $data['location']['cityCode'])->first();
        $lat = ($data['location']['latitude'] ?? request('lat')) ?? $authorityCity->lat;
        $lng = ($data['location']['longitude'] ?? request('lng')) ?? $authorityCity->lng;
        $formattedData = [
            'city_id' => $city?->id,
            'address' =>   $data['location']['city'] . ' ' . $data['location']['district'],
            'lat' => $lat,
            'long' => $lng,
            'geo_hash' => \App\Helpers\Geohash::encode($lat, $lng),
            'title' => $userDetails['title'],
            'description' => $userDetails['description'],
        ];
        $formattedData = array_merge($formattedData, $this->formatSharedEstateDetails($data));
        return Estate::create($formattedData);
    }
    public function updateEstateDetails(array $data, Estate $estate)
    {
        $formattedData = $this->formatSharedEstateDetails($data);
        $estate->update($formattedData);
    }
    public function formatSharedEstateDetails(array $data)
    {

        $licenseUrl = $data['adLicenseUrl'] ?? "https://eservicesredp.rega.gov.sa/auth/queries";
        $qrCodeDto = new QrcodeDto($licenseUrl, 'license-qr-code');
        $qrCode = \create_license_qr_code($qrCodeDto);
        $area = $data['propertyArea'];
        $category = Category::query()->where('name', 'like', "%" . $data['propertyType'] . "%")->first();
        $age =  $data['propertyAge'] ? Age::query()->where('name', 'like', "%" . $data['propertyAge'] . "%")->first()?->id : null;
        $propertyFace = $data['propertyFace'] ? PropertyFace::query()->where('name', 'like', "%" . $data['propertyFace'] . "%")->first()?->id : null;
        $propertyInstrumentPaper = $data['titleDeedTypeName'] ? PropertyInstrumentPaper::query()->where('name', 'like', "%" . $data['titleDeedTypeName'] . "%")->first()?->id : null;
        $authorityCity = AuthorityCity::query()->where('id', $data['location']['cityCode'])->first();
        $bedrooms = $data['numberOfRooms'];
        return [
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
        $licenseUrl = $data['adLicenseUrl'] ?? "https://eservicesredp.rega.gov.sa/auth/queries";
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
        $propertyUsages = count($data['propertyUsages'] ?? []) ? PropertyUsages::query()->select('id')->whereIn('name', $data['propertyUsages'])->get()->pluck('id')->toArray() : [];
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
        $propertyUtilities = count($data['propertyUtilities'] ?? []) ? PropertyUtility::query()->select('id')->whereIn('name',  $data['propertyUtilities'])->get()->pluck('id')->toArray() : [];
        $formattedData = [];
        foreach ($propertyUtilities as $utility) {
            $formattedData[] = [
                'estate_id' => $estateID,
                'property_utility_id' => $utility
            ];
        }
        return $formattedData;
    }
    public function checkIsCorrectData(Ad $ad)
    {
        if (is_null($ad->nationality_type)) {
            $result =  TakamolatService::createRequest(
                $ad->license_number,
                $ad->nationality_id,
                1
            );
            if ($result['success'])
                return $result;
            $result = TakamolatService::createRequest(
                $ad->license_number,
                $ad->nationality_id,
                2
            );
            if ($result['success'])
                return $result;
            else {
                $ad->update([
                    'is_failed' => true,
                    'failed_reason' => $result['message'] . '' . ' license details is not correct'
                ]);
                DB::rollBack();
                throw new AdDetailsIsNotCorrectException();
            }
        }
        // if($result)
    }
    public function createBuyRentInvoice(Ad $ad)
    {
        $price = $ad->type == 'rent' ? SettingsService::getSingle('rent_buy_prices', 'rent_price')   : SettingsService::getSingle('rent_buy_prices', 'buy_price');
        $amountDto = new PaymentAmountDTO($price['value']);
        $paymentService = new PaymentService();
        $paymentDto = new PaymentDTO(
            auth()->user()->name,
            auth()->user()->phone,
            auth()->user()->email,
            PaymentTypeEnum::BuyRentPrice,
            2,
            $ad,
            $amountDto,
        );
        $paymentService->createLink($paymentDto);
    }
    public function moveToNewSchema(array $authorityData, array $adData, array $media)
    {
        if (isset($adData['user_price']))
            $authorityData['user_price'] = $adData['user_price'];
        $estate = $this->formatEstateDetails($authorityData, $adData);
        $estateService = new EstateService();
        $estateService->moveMedia($estate, $media);
        $ad = $this->format($authorityData, $estate->id);
        $propertyUsages = $this->formatUsage($authorityData, $estate->id);
        if (count($propertyUsages) > 0)
            DB::table('estate_property_usages')->insert($propertyUsages);
        $propertyUtilities = $this->formatUtility($authorityData, $estate->id);
        if (count($propertyUtilities) > 0)
            DB::table('estate_property_utilities')->insert($propertyUtilities);
        return $ad;
    }
}
