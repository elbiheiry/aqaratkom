<?php

namespace Modules\Ad\Services;

use App\Exceptions\AdIsAlreadyFeaturedException;
use App\Exceptions\AdIsNotApprovedException;
use App\Exceptions\AdIsNotClosedException;
use App\Notifications\AdIsAcceptedNotification;
use App\Notifications\AdIsCancelledNotification;
use Exception;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Enums\AdStatusEnum;
use Modules\Coupon\Entities\Coupon;
use Modules\Coupon\Services\CouponService;
use Modules\Estate\Sort\Age as SortAge;
use Modules\Estate\Sort\Area as SortArea;
use Modules\Estate\Sort\Price;
use Modules\Estate\Sort\Recent;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Filters\Age;
use Modules\Estate\Filters\Area;
use Modules\Estate\Filters\Bedroom;
use Modules\Estate\Filters\Category;
use Modules\Estate\Filters\City;
use Modules\Estate\Filters\CompanyFilter;
use Modules\Estate\Filters\Furniture;
use Modules\Estate\Filters\Map;
use Modules\Estate\Filters\MarketerFilter;
use Modules\Estate\Filters\Neighborhood;
use Modules\Estate\Filters\Prices;
use Modules\Estate\Filters\Type;
use Modules\Estate\Services\EstateService;
use Modules\Estate\Filters\Search;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Setting\Services\SettingsService;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;

class AdService
{

    public function createOrUpdate(AdDto $adDto, EstateDto $estateDto, ?Ad $ad = null): ?Ad
    {
        DB::transaction(function () use (&$ad, $estateDto, $adDto) {
            $estateService = new EstateService();
            if (is_null($ad)) {
                if (auth()->user()->free_ads == 0) {
                    subscriptionService::checkHasActiveSubscription();
                }
                $estate = $estateService->createOrUpdate($estateDto);
                $adDto->setEstateID($estate->id);
                $ad = Ad::create(
                    [
                        // 'is_dependable' => true,
                        'accepted_at' => now(),
                        'status' => 'approved',
                        'license_number' => request()->get('license_number'),
                        'is_licensed' => true,
                        'is_request' => false,
                        // 'is_license_request' => $is_license_request == true ? 1 : 0,
                        ...$adDto->toArray()
                    ]
                );
                // $ad->status = 'pending';
                $ad->views = 0;
                if (auth()->user()->free_ads == 0) {
                    $activeSubscription = SubscriptionService::getActiveSubscription();
                    if (auth()->user()->type != 'company')
                        $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::NormalAds);
                    else
                        $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::UnlimitedNormalAds);
                    $handler = new IncrementFeatureUsageHandler();
                    $handler->handle($feature, $ad);
                } else {
                    auth()->user()->free_ads--;
                    auth()->user()->save();
                }
                // $ad->accepted_at = null;
            } else {
                $estate = $estateService->createOrUpdate($estateDto, $ad->estate);
                $adDto->setEstateID($estate->id);
                $ad->update([
                    ...$adDto->toArray(),
                    // 'status' => 'pending',
                    // 'accepted_at' => null,
                ]);
            }
        });
        $this->loadRelations($ad);
        return $ad;
    }
    public function createOrUpdateAdLicense(AdDto $adDto, EstateDto $estateDto, ?Ad $ad = null): ?Ad
    {
        $ad =  DB::transaction(function () use (&$ad, $estateDto, $adDto) {
            $estateService = new EstateService();
            if (is_null($ad)) {
                $feature = null;
                //if doesn't have we will make payment link for that
                $status = 'approved';
                $activeSubscription = SubscriptionService::getActiveSubscription();
                if (is_null($activeSubscription)) {
                    $status = 'pending';
                } else {
                    if (auth()->user()->type == 'company')
                        $feature = null;
                    else
                        $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::MarketingAdByAqaratikom);
                }

                $estate = $estateService->createOrUpdate($estateDto);
                $adDto->setEstateID($estate->id);
                $ad = Ad::create(
                    [
                        // 'is_dependable' => true,
                        'accepted_at' => now(),
                        'status' => $status,
                        'is_license_request' => true,
                        'nationality_id' => request()->get('nationality_number'),
                        ...$adDto->toArray()
                    ]
                );
                if (!is_null($feature)) {
                    $handler = new IncrementFeatureUsageHandler();
                    try {

                        $handler->handle($feature, $ad);
                    } catch (Exception $e) {
                        $ad->update(['status' => 'pending']);
                    }
                }
                // $ad->status = 'pending';
                $ad->views = 0;
                return $ad;
            } else {
                $estate = $estateService->createOrUpdate($estateDto, $ad->estate);
                $adDto->setEstateID($estate->id);
                $ad->update([
                    ...$adDto->toArray(),
                    // 'status' => 'pending',
                    // 'accepted_at' => null,
                ]);
                return $ad;
            }
        });

        $this->loadRelations($ad);
        return $ad;
    }

    public function createOrUpdateAdMarket(AdDto $adDto, EstateDto $estateDto, ?Ad $ad = null): ?Ad
    {
        DB::transaction(function () use (&$ad, $estateDto, $adDto) {
            $estateService = new EstateService();
            if (is_null($ad)) {
                SubscriptionService::checkHasActiveSubscription();
                $activeSubscription = SubscriptionService::getActiveSubscription();
                $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::MarketingAdByMarketer);
                $handler = new IncrementFeatureUsageHandler();
                $estate = $estateService->createOrUpdate($estateDto);
                $adDto->setEstateID($estate->id);
                $ad = Ad::create(
                    [
                        // 'is_dependable' => true,
                        'accepted_at' => now(),
                        'status' => 'approved',
                        'is_request' => 1,
                        ...$adDto->toArray()
                    ]
                );
                // $ad->status = 'pending';
                $ad->views = 0;
                $handler->handle($feature, $ad);
                // $ad->accepted_at = null;
            } else {
                $estate = $estateService->createOrUpdate($estateDto, $ad->estate);
                $adDto->setEstateID($estate->id);
                $ad->update([
                    ...$adDto->toArray(),
                    // 'status' => 'pending',
                    // 'accepted_at' => null,
                ]);
            }
        });
        $this->loadRelations($ad);
        return $ad;
    }

    public function getAll()
    {
        $query = Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'user_id', 'is_dependable', 'is_featured', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_request', 'is_licensed', 'status'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.images' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                'owner' => fn ($query) => $query->select(['id', 'phone', 'name', 'phone', 'type']),
            ])
            ->where('status', AdStatusEnum::APPROVED)

            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('is_request', 0)
                        ->where('is_licensed', false);
                })->orWhere(function ($query) {
                    $query->where('is_request', 0)
                        ->where('is_licensed', true)
                        ->whereNotNull('license_number');
                });
            })
            // ->where('is_licensed', true)
            ->orderByDesc('ads.is_featured');
        if (request()->has('center') && request()->has('second_point')) {
            $center = request()->get('center');
            $lat = $center['lat'];
            $long = $center['long'];
            $query->selectRaw("ACOS(SIN(RADIANS(lat))*SIN(RADIANS($lat))+COS(RADIANS(lat))*COS(RADIANS($lat))*COS(RADIANS(estates.long)-RADIANS($long)))*6380 as distance")
                ->orderBy('distance');
        }
        return app(Pipeline::class)
            ->send($query)
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                City::class,
                Furniture::class,
                Neighborhood::class,
                Prices::class,
                Type::class,
                Search::class,
                SortAge::class,
                SortArea::class,
                Price::class,
                Recent::class,
                Map::class,
                CompanyFilter::class,
                MarketerFilter::class,
            ])
            ->thenReturn()
            ->orderByDesc('ads.accepted_at');
    }

    /**
     * return ad marketing requests
     *
     */
    public function getAllAdMarketing()
    {
        $query = Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'user_id', 'is_dependable', 'is_featured', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_request', 'is_licensed'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.images' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                'owner' => fn ($query) => $query->select(['id', 'phone', 'name', 'phone', 'type']),
            ])
            ->where('status', AdStatusEnum::APPROVED)
            ->where('is_request', 1)
            ->orderByDesc('ads.is_featured');
        if (request()->has('center') && request()->has('second_point')) {
            $center = request()->get('center');
            $lat = $center['lat'];
            $long = $center['long'];
            $query->selectRaw("ACOS(SIN(RADIANS(lat))*SIN(RADIANS($lat))+COS(RADIANS(lat))*COS(RADIANS($lat))*COS(RADIANS(estates.long)-RADIANS($long)))*6380 as distance")
                ->orderBy('distance');
        }
        return app(Pipeline::class)
            ->send($query)
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                City::class,
                Furniture::class,
                Neighborhood::class,
                Prices::class,
                Type::class,
                Search::class,
                SortAge::class,
                SortArea::class,
                Price::class,
                Recent::class,
                Map::class,
                // CompanyFilter::class,
                // MarketerFilter::class,
            ])
            ->thenReturn()
            ->orderByDesc('ads.accepted_at');
    }

    public function search()
    {
        $query = Ad::select(['estate_id', 'uuid', 'ads.id', 'accepted_at'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'area', 'title']),
            ])
            ->where('status', AdStatusEnum::APPROVED);
        return app(Pipeline::class)
            ->send($query)
            ->through([
                Search::class,
            ])
            ->thenReturn()
            ->orderByDesc('ads.accepted_at');
    }

    public  function getAdminAll()
    {
        return app(Pipeline::class)
            ->send(Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'status', 'owner_name', 'owner_phone', 'instrument_number', 'license_number', 'advertiser_relation', 'is_licensed'])
                ->join('estates', 'estates.id', '=', 'ads.estate_id')
                ->where('is_request', 0)
                ->with([
                    'estate' => fn ($query) => $query->select(['id',  'title', 'city_id', 'category_id']),
                    'estate.city' => fn ($query) => $query->select(['id', 'name']),
                    'estate.category' => fn ($query) => $query->select(['id', 'name'])
                ]))
            ->through([
                City::class,
                Search::class,
                Type::class,
            ])
            ->thenReturn()
            ->orderBy('ads.created_at', 'DESC');
    }
    public  function getAdminLicenseRequestsAll()
    {
        return app(Pipeline::class)
            ->send(Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'status', 'owner_name', 'owner_phone', 'instrument_number', 'license_number', 'advertiser_relation', 'is_licensed'])
                ->join('estates', 'estates.id', '=', 'ads.estate_id')
                ->where('is_request', 0)
                ->where('is_license_request', true)
                ->with([
                    'estate' => fn ($query) => $query->select(['id',  'title', 'city_id', 'category_id']),
                    'estate.city' => fn ($query) => $query->select(['id', 'name']),
                    'estate.category' => fn ($query) => $query->select(['id', 'name'])
                ]))
            ->through([
                City::class,
                Search::class,
                Type::class,
            ])
            ->thenReturn()

            ->orderBy('ads.created_at', 'DESC');
    }

    public  function getAdminAllMarketing()
    {
        return app(Pipeline::class)
            ->send(Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'status', 'owner_name', 'owner_phone', 'instrument_number', 'advertiser_relation', 'is_request'])
                ->join('estates', 'estates.id', '=', 'ads.estate_id')
                ->where('is_request', 1)
                ->with([
                    'estate' => fn ($query) => $query->select(['id',  'title', 'city_id', 'category_id']),
                    'estate.city' => fn ($query) => $query->select(['id', 'name']),
                    'estate.category' => fn ($query) => $query->select(['id', 'name'])
                ]))
            ->through([
                City::class,
                Search::class,
                Type::class,
            ])
            ->thenReturn()
            ->orderBy('ads.created_at', 'DESC');
    }

    public function updateStatus(Ad $ad, string $status)
    {
        $ad->update(['status' => $status]);
    }
    public function getUserAds(int $userID, string $status, bool $is_license_request = false)
    {
        return app(Pipeline::class)
            ->send(
                Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'is_dependable', 'is_featured', 'status', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_license_request', 'license_number', 'is_licensed'])
                    ->join('estates', 'estates.id', '=', 'ads.estate_id')
                    ->with([
                        'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                        'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                        'estate.category' => fn ($query) => $query->select(['id', 'name']),
                        'estate.city' => fn ($query) => $query->select(['id', 'name']),
                        'subtype:id,name'
                    ])
                    ->where('is_license_request', $is_license_request)
                    ->where('is_request', 0)
                    ->where('user_id', $userID)
                    ->status($status)
                    ->orderByDesc('ads.id')
            )
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                Furniture::class,
                Prices::class,
                Type::class,
            ])
            ->thenReturn()
            ->paginate(15);
    }

    public function getUserUnlicensedAds(int $userID)
    {
        return app(Pipeline::class)
            ->send(
                Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'is_dependable', 'is_featured', 'status', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_license_request', 'license_number'])
                    ->join('estates', 'estates.id', '=', 'ads.estate_id')
                    ->with([
                        'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                        'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                        'estate.category' => fn ($query) => $query->select(['id', 'name']),
                        'estate.city' => fn ($query) => $query->select(['id', 'name']),
                        'subtype:id,name'
                    ])
                    ->where([
                        ['license_number', null],
                        ['is_request', 0],
                        ['user_id', $userID]
                    ])
                    ->orderByDesc('ads.id')
            )
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                Furniture::class,
                Prices::class,
                Type::class,
            ])
            ->thenReturn()
            ->paginate(15);
    }

    public function getFeaturedUserAds(int $userID, bool $is_license_request = false)
    {
        return app(Pipeline::class)
            ->send(
                Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'is_dependable', 'is_featured', 'status', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_license_request', 'license_number'])
                    ->join('estates', 'estates.id', '=', 'ads.estate_id')
                    ->with([
                        'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                        'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                        'estate.category' => fn ($query) => $query->select(['id', 'name']),
                        'estate.city' => fn ($query) => $query->select(['id', 'name']),
                        'subtype:id,name'
                    ])
                    ->where('is_featured', 1)
                    ->where('user_id', $userID)
                    ->orderByDesc('ads.id')
            )
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                Furniture::class,
                Prices::class,
                Type::class,
            ])
            ->thenReturn()
            ->paginate(15);
    }

    public function getUserLicenseAds(int $userID, string $status , bool $licensed = true)
    {
        return Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'is_dependable', 'is_featured', 'status', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_license_request', 'license_number'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                'subtype:id,name'
            ])
            ->where([
                ['is_license_request', true],
                ['is_request', 0],
                ['user_id', $userID],
                ['is_licensed' , $licensed],
                ['license_number' , '!=' , null]
            ])
            ->status('approved')
            ->orderByDesc('ads.id')
            ->paginate(15);
    }
    
    public function getUserAdMarketing(int $userID, string $status)
    {
        return app(Pipeline::class)
            ->send(
                Ad::select(['estate_id', 'uuid', 'ads.type', 'views', 'accepted_at', 'price', 'is_dependable', 'is_featured', 'status', 'ad_type_id', 'instrument_number', 'advertiser_relation', 'is_license_request', 'license_number'])
                    ->join('estates', 'estates.id', '=', 'ads.estate_id')
                    ->with([
                        'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                        'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type']),
                        'estate.category' => fn ($query) => $query->select(['id', 'name']),
                        'estate.city' => fn ($query) => $query->select(['id', 'name']),
                        'subtype:id,name'
                    ])
                    ->where('is_request', 1)
                    ->where('user_id', $userID)
                    ->status($status)
                    ->orderByDesc('ads.id')
            )
            ->through([
                Age::class,
                Area::class,
                Bedroom::class,
                Category::class,
                Furniture::class,
                Prices::class,
                Type::class,
            ])
            ->thenReturn()
            ->paginate(15);
    }
    public function getRelations()
    {
        return [
            'estate',
            'estate.media' => fn ($query) => $query->select(['uuid', 'estate_id', 'url', 'type', 'storage_location']),
            'estate.details' => fn ($query) => $query->select(['estate_id', 'estate_attribute_id', 'estate_attribute_value_id', 'value']),
            'estate.details.attribute' => fn ($query) => $query->select(['id', 'name', 'type', 'unit']),
            'estate.details.attributeValue' => fn ($query) => $query->select(['id', 'value']),
            'estate.city' => fn ($query) => $query->select(['id', 'name']),
            'estate.neighborhood' => fn ($query) => $query->select(['id', 'name']),
            'estate.category' => fn ($query) => $query->select(['id', 'name']),
            'owner' => fn ($query) => $query->select(['id', 'phone', 'name', 'type']),
            'subtype:id,name'
        ];
    }
    public function loadRelations(Ad &$ad)
    {
        $ad->load($this->getRelations());
    }
    public function unactive(Ad $ad)
    {
        if ($ad->status != AdStatusEnum::APPROVED) {
            throw new AdIsNotApprovedException();
        }
        $this->updateStatus($ad, 'closed');
    }
    public function active(Ad $ad)
    {
        if ($ad->status != AdStatusEnum::CLOSED) {
            throw new AdIsNotClosedException();
        }
        $this->updateStatus($ad, 'approved');
    }
    public function isAdOwner(Ad $ad)
    {
        \abort_if($ad->user_id != auth()->id(), 404);
    }
    public function accept(Ad $ad)
    {
        $this->updateStatus($ad, 'approved');
        $ad->accepted_at = now();
        // $ad->is_dependable = true;
        if ($ad->owner->type != 'admin')
            $ad->owner->notify(new AdIsAcceptedNotification($ad->owner->mobile_token));
        $ad->save();
    }
    public function cancel(Ad $ad)
    {
        $this->updateStatus($ad, 'cancelled');
        $ad->owner->notify(new AdIsCancelledNotification($ad->owner->mobile_token));
        $ad->save();
    }
    public function isFeatured(Ad $ad)
    {
        if ($ad->is_featured && $ad->featured_expires_at->isFuture()) {
            throw new AdIsAlreadyFeaturedException();
        }
    }
    public function addFeature(Ad $ad, int $days)
    {
        if ($ad->is_featured) {
            $ad->update([
                'featured_expires_at' => Carbon::parse($ad->featured_expires_at)->addDays($days),
            ]);
        } else
            $ad->update([
                'is_featured' => true,
                'featured_at' => now(),
                'featured_expires_at' => now()->addDays($days),
            ]);
    }
    public function payFees(Ad $ad)
    {
        $this->isAdOwner($ad);
        \abort_if($ad->status->value != 'pending', 404);

        request()->validate([
            'payment_method' => 'required|numeric',
            'coupon' => 'nullable|string|min:3|max:255',
        ]);
        $paymentService = new PaymentService();
        $userType = auth()->user()->type;
        $licensePriceKey = match ($userType) {
            'owner' => 'ad-license-price',
            'marketer' => 'ad-license-marketer-price',
            'company' => 'ad-license-company-price',
        };
        $price = floatval(SettingsService::getSingle('ad_license', $licensePriceKey)['value']);
        if (request()->has('coupon')) {
            $coupon = Coupon::where('code', request()->coupon)->first();
            CouponService::validate($coupon);
        }
        $amountDto = new PaymentAmountDTO($price, request()->get('coupon'));
        $paymentDto = new PaymentDTO(
            auth()->user()->name,
            auth()->user()->phone,
            PaymentTypeEnum::AdvertisingLicense,
            request()->payment_method,
            $ad,
            $amountDto,
        );
        return $paymentService->createLink($paymentDto);
    }
}