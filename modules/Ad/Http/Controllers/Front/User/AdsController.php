<?php

namespace Modules\Ad\Http\Controllers\Front\User;

use App\DataTransferObjects\CoordinateDto;
use App\Events\AdminNotification;
use App\Helpers\JsonResponseMessages;
use App\Services\TakamolatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdFeatureRequest;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Http\Requests\AdUpdateRequest;
use Modules\Ad\Http\Requests\Api\AdFilterRequest;
use Modules\Ad\Http\Requests\Front\AdDetailsRequest;
use Modules\Ad\Http\Requests\UpdateAdDetailRequest;
use Modules\Ad\Services\AdDetailsService;
use Modules\Ad\Services\AdService;
use Modules\Ad\Services\ValidationService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Coupon\Entities\Coupon;
use Modules\Coupon\Services\CouponService;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Entities\EstateMedia;
use Modules\Estate\Services\EstateService;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;
use Modules\Package\Entities\AdFeaturePackage;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Setting\Services\SettingsService;
use Modules\Subscription\Services\Features\AdFeatureHandler;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentMethods;
use Modules\Transaction\Services\PaymentService;

class AdsController extends Controller
{
    public function __construct(
        private MediaService $mediaService,
        private AdService $adService,
        private AdDetailsService $service
    ) {
    }
    public function ajax(AdFilterRequest $request)
    {
        $ads = $this->adService->getUserAds(auth()->id(), $request->get('status'));
        $activeSubscription = SubscriptionService::getActiveSubscription();
        $haveToPay = true;
        if (!is_null($activeSubscription)) {
            $adFeature = $activeSubscription->features->where('type', 'ad_feature')->first();
            $haveToPay = isset($adFeature) ? $adFeature->remaining_count != 0 : true;
        }

        return response()->json([
            'data' =>  view('ad::front.user.ads-container', compact('ads', 'haveToPay'))->render(),
            'has_more' => $ads->hasMorePages(),
        ]);
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('ad::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        ValidationService::validateStep('licensed-ad');
        //check on package , count of ads free and type of user
        ValidationService::validateAddingAds();
        ValidationService::hasLicenseNumber();
        $categories = Category::select(['id', 'name', 'is_building', 'is_price_per_meter'])->get();
        $cities = City::select(['id', 'name'])->get();
        return view('ad::front.create', compact('cities', 'categories'));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdDetailsRequest $request)
    {
        ValidationService::validateStep('licensed-ad');
        //check on package , count of ads free and type of user
        ValidationService::validateAddingAds();
        ValidationService::hasLicenseNumber();
        $userID = null;
        $owner = auth()->user();
        if ($owner->isCompanyBranch()) {
            $userID = $owner->main_account_id;
        } else {
            $userID = $owner->id;
        }
        $media = [];
        foreach ($request->file('media') as $file) {
            $mediaDto = new MediaDto($file, 'media');
            $media[] = $this->mediaService->create($mediaDto)->uuid;
        }
        $result = TakamolatService::createRequest(
            $request->license_number,
            $request->nationality_number,
            $request->nationality_type == 'marketer' ? 1 : 2
        );
        if ($result['success']) {
            try {
                DB::beginTransaction();
                $ad = $this->service->moveToNewSchema($result['body'], $request->validated(), $media);
                $owner = auth()->user();
                if ($owner->isCompanyBranch()) {
                    DB::table('company_branch_ads')->insert([
                        'company_branch_id' => $owner->id,
                        'ad_id' => $ad->id
                    ]);
                }
                $ad->update(['user_id' => $userID]);
                if ($owner->free_ads != 0) {
                    $owner->free_ads--;
                    $owner->save();
                } else {
                    $activeSubscription = SubscriptionService::getActiveSubscription($userID);
                    $allowedFeatureTypes = [
                        PackageFeatureTypeEnum::UnlimitedNormalAds,
                        PackageFeatureTypeEnum::NormalAds,
                    ];
                    $feature = $activeSubscription->searchInMultipleFeature($allowedFeatureTypes);
                    $handler = new IncrementFeatureUsageHandler();
                    $handler->handle($feature, $ad);
                }

                event(new AdminNotification(__('messages.new_ad_is_added', ['name' => $owner->name])));
                $this->service->createBuyRentInvoice($ad);
                DB::commit();
                session()->forget('license_number');
                return \redirect()->route('front.aqar.show', $ad->uuid);
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error($e);
                return redirect()->back()->with('error', __('messages.something_went_wrong'));
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Ad $ad)
    {
        if ($ad->is_licensed) {
            return redirect()->back()->with('error', __('messages.ad_has_no_license'));
        }
        $ad->load([
            'estate',
            'estate.city:id',
            'estate.category',
            // 'estate.details' => fn ($query) => $query->select(['estate_id', 'estate_attribute_id', 'estate_attribute_value_id', 'value']),
            // 'estate.details.attribute' => fn ($query) => $query->select(['id', 'name', 'type', 'unit']),
            // 'estate.details.attributeValue' => fn ($query) => $query->select(['id', 'value']),
            // 'estate.details.attribute.values' => fn ($query) => $query->select(['id', 'estate_attribute_id', 'value'])
        ]);
        // $categories = Category::select(['id', 'name', 'is_building'])->get();
        // $cities = City::select(['id', 'name'])->get();
        // $neighborhoods = $ad->estate->city->neighborhoods()->select(['id', 'name'])->get();
        $newDetails = [];
        if ($ad->has_new_details) {
            $adDetailsService = new AdDetailsService();
            $newDetails = $adDetailsService->formatShowDetails(\json_decode($ad->estate->authority_response, true));
        }
        return view('ad::front.edit', compact('ad', 'newDetails'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateAdDetailRequest $request, Ad $ad)
    {
        $media = [];
        if ($request->has('media'))
            foreach ($request->file('media') as $file) {
                $mediaDto = new MediaDto($file, 'media');
                $media[] = $this->mediaService->create($mediaDto)->uuid;
            }
        try {
            if (!$ad->has_new_details) {
                $result = $this->service->checkIsCorrectData($ad);
                if ($result['success']) {
                    $this->service->updateAdDetails($result['body'], $ad);
                } else {
                    DB::rollBack();
                    \Log::error($result['message']);
                    \redirect()->back()->with('error', $result['message']);
                }
            }
            $estateService = new EstateService();
            $estateService->moveMedia($ad->estate, $media);
            $ad->estate->update($request->only(['title', 'description']));
            $ad->update(['price' => $request->get('price')]);
            DB::commit();
            return \redirect()->route('front.profile.ads');
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error($th);
            return \redirect()->back()->with('error', __('messages.something_went_wrong'));
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Ad $ad)
    {
        $ad->delete();
    }
    public function destroyMedia($media)
    {
        $media = EstateMedia::where('uuid', $media)->with(['estate:id', 'estate.ad:estate_id,user_id'])->firstOrFail();
        $this->adService->isAdOwner($media->estate->ad);
        $media->delete();
    }

    public function active(Ad $ad)
    {
        $this->adService->isAdOwner($ad);
        $this->adService->active($ad);
        return JsonResponseMessages::updated();
    }
    public function unactive(Ad $ad)
    {

        $this->adService->isAdOwner($ad);
        $this->adService->unactive($ad);
        return JsonResponseMessages::updated();
    }
    public function refresh(Ad $ad)
    {
        if ($ad->status->value == 'approved')
            $ad->update(['accepted_at' => now()->toDateTimeString()]);
        return JsonResponseMessages::updated();
    }
    public function showFeaturePackages(Ad $ad)
    {
        $packages = AdFeaturePackage::query()->type(auth()->user()->type)->get();
        return view('ad::front.feature-packages', compact('packages', 'ad'));
    }
    public function showFeatureForm()
    {
        if (!request()->has('package'))
            return redirect()->back();
        $ad = Ad::where('uuid', request()->get('ad'))->firstOrFail();
        $this->adService->isAdOwner($ad);
        $package = AdFeaturePackage::findOrFail(request()->get('package'));
        $methods = PaymentMethods::getPaymentMethods();
        return view('ad::front.feature-form', compact('ad', 'package', 'methods'));
    }
    public function buyAdFeature(AdFeatureRequest $request, Ad $ad)
    {
        $link = DB::transaction(function () use ($request, $ad) {
            $this->adService->isAdOwner($ad);
            $paymentService = new PaymentService();
            $package = AdFeaturePackage::find($request->get('package'));
            if ($request->has('coupon')) {
                $coupon = Coupon::where('code', $request->coupon)->first();
                CouponService::validate($coupon);
            }
            $amountDto = new PaymentAmountDTO($package->price, $request->get('coupon'));
            $paymentDto = new PaymentDTO(
                auth()->user()->name,
                auth()->user()->phone,
                auth()->user()->email,
                PaymentTypeEnum::AdFeature,
                $request->payment_method,
                $ad,
                $amountDto,
                $package
            );
            return $paymentService->createLink($paymentDto);
        });
        $link = $link['link'];
        if (strlen($link))
            return redirect()->away($link);
        return redirect()->to(route('front.index'));
    }
    public function addFeature(Ad $ad)
    {
        return  DB::transaction(function () use ($ad) {
            $this->adService->isAdOwner($ad);
            SubscriptionService::checkHasActiveSubscription();
            // $this->adService->isFeatured($ad);
            $activeSubscription = SubscriptionService::getActiveSubscription();
            if (is_null($activeSubscription)) {

                // $paymentService = new PaymentService();
                // $amountDto = new PaymentAmountDTO($request->get('price'), $request->get('coupon'));
                return response()->json([
                    'is_featured' => false,
                    'message' => __('messages.package_is_required_or_ad_feature_paying'),
                ]);
            } else {
                //feature ad from package feature through subscription
                $adFeatureService = new AdFeatureHandler();
                $adFeatureService->handle($activeSubscription->features->first(), $ad);
                return JsonResponseMessages::featuredSuccessfully();
            }
        });
    }
}
