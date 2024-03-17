<?php

namespace Modules\AdLicense\Http\Controllers\Front;

use App\Helpers\LicensePriceService;
use Google\Service\Datastream\Validation;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Services\AdService;
use Modules\Ad\Services\ValidationService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Ad\Http\Requests\Api\AdFilterRequest;
use Modules\AdLicense\Entities\AdLicense;
use Modules\AdLicense\Http\Requests\AdLicensePropertyRequest;
use Modules\AdLicense\Http\Requests\Front\AdLicenseStoreRequest;
use Modules\AdLicense\Http\Requests\StoreAdLicenseRequest;
use Modules\AdLicense\Services\AdLicenseService;
use Modules\Coupon\Entities\Coupon;
use Modules\Coupon\Services\CouponService;
use Modules\Setting\Services\SettingsService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentMethods;
use Modules\Transaction\Services\PaymentService;

class AdLicenseController extends Controller
{
    public function __construct(
        private MediaService $mediaService,
        private AdService $adService,
        private AdLicenseService $adLicenseService,
    ) {
    }

    public function ajax(AdFilterRequest $request)
    {
        $ads = $this->adService->getUserLicenseAdRequests(auth()->id(), $request->get('status'));

        return response()->json([
            'data' =>  view('adlicense::front.container', compact('ads'))->render(),
            'has_more' => $ads->hasMorePages(),
        ]);
    }
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        ValidationService::validateStep('license-request');
        ValidationService::validatePropertyData();
        // SubscriptionService::checkHasActiveSubscription();
        $categories = Category::select(['id', 'name', 'is_building', 'is_price_per_meter'])->get();
        $cities = City::select(['id', 'name'])->get();
        return view('adlicense::front.create', compact('cities', 'categories'));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdLicenseStoreRequest $request)
    {
        ValidationService::validateStep('license-request');
        // SubscriptionService::checkHasActiveSubscription();
        $media = [];
        foreach ($request->file('media') as $file) {
            $mediaDto = new MediaDto($file, 'media');
            $media[] = $this->mediaService->create($mediaDto)->uuid;
        }
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details') ?? [],
            $media,
        );
        session()->forget('license_number');
        $ownerShipData = session()->get('ownership_data');
        $adDto = new AdDto($request->get('type'), $request->get('price'), auth()->user());
        $adDto
            ->setAdvertiserRelation($request->get('advertiser_relation', 'owner'))
            ->setInstrumentNumber($ownerShipData['instrument_number'])
            ->setCategoryID($request->estate['category'])
            ->setArea($request->area)
            ->setBuildingNumber($request->building_number)
            ->setAdditionalNumber($request->additional_number)
            ->setPostalNumber($request->postal_number)
            ->setOwnerShipData($ownerShipData)
            ->setNationalityNumber($ownerShipData['nationality_id']);
        // ->setAdTypeID($request->get('ad_type_id'));
        $ad = $this->adLicenseService->createOrUpdate($adDto, $estateDto);
        if ($ad->status->value == 'pending') {
            //redirect to pay fees
            return \redirect()->route('front.user.ad-license.pay-fees', $ad);
        }
        return \redirect()->route('front.index');
    }
    public function showPropertyForm()
    {
        ValidationService::validateStep('license-request');
        return view('adlicense::front.property-info');
    }
    public function storePropertyData(AdLicensePropertyRequest $request)
    {
        ValidationService::validateStep('license-request');
        session()->put('ownership_data', $request->get('ownership'));
        return \redirect()->route('front.license-request.create');
    }
    public function showPayFeesForm(AdLicense $ad)
    {
        $paymentMethods = PaymentMethods::getPaymentMethods();
        $price = LicensePriceService::getPrice();
        return view('adlicense::front.pay-fees', compact('ad', 'price', 'paymentMethods'));
    }
    public function payFees(StoreAdLicenseRequest $request, AdLicense $ad)
    {
        $link = DB::transaction(function () use ($request, $ad) {
            $service = new PaymentService();
            $price = LicensePriceService::getPrice();
            if ($request->has('coupon')) {
                $coupon = Coupon::where('code', $request->coupon)->first();
                CouponService::validate($coupon);
            }
            $amountDto = new PaymentAmountDTO($price, $request->get('coupon'));
            $paymentDto = new PaymentDTO(
                auth()->user()->name,
                auth()->user()->phone,
                auth()->user()->email,
                PaymentTypeEnum::AdvertisingLicense,
                $request->payment_method,
                $ad,
                $amountDto
            );
            return $service->createLink($paymentDto);
        });
        if (strlen($link))
            return redirect()->away($link);
    }
}
