<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Events\AdminNotification;
use App\Exceptions\AdDetailsIsNotCorrectException;
use App\Exceptions\AdMediaMustBeAddedException;
use App\Helpers\JsonResponseMessages;
use App\Services\TakamolatService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\Api\AdDetailsRequest;
use Modules\Ad\Http\Requests\AdMarketingLicenseRequest;
use Modules\Ad\Http\Requests\Api\UpdateAdDetailRequest;
use Modules\Ad\Services\AdDetailsService;
use Modules\Estate\Entities\EstateMedia;
use Modules\Estate\Services\EstateService;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;


class AdDetailsController extends Controller
{
    public function __construct(private AdDetailsService $service)
    {
    }
    public function getDetails(AdMarketingLicenseRequest $request)
    {
        //validate with api of ministry of housing
        // $isUsed = DB::table('ads')->where('license_number', $request->get('license_number'))->exists();
        // abort_if($isUsed, 422, __('messages.license_is_used_before'));
        $result = TakamolatService::createRequest(
            $request->license_number,
            $request->nationality_number,
            $request->nationality_type == 'marketer' ? 1 : 2
        );
        if ($result['success']) {
            return \response()->json([
                'details' => $this->service->formatShowDetails($result['body']),
            ]);
        } else {
            return \response()->json([
                'message' => $result['message']
            ], 400);
        }
    }


    public function storeAd(AdDetailsRequest $request)
    {
        //check on takamolat , check on subscription
        $isUsed = DB::table('ads')->where('license_number', $request->get('license_number'))->exists();
        abort_if($isUsed, 422, __('messages.license_is_used_before'));
        $userID = null;
        $owner = auth()->user();
        if ($owner->isCompanyBranch()) {
            $userID = $owner->main_account_id;
        } else {
            $userID = $owner->id;
        }
        if (auth()->user()->free_ads == 0) {
            SubscriptionService::checkHasActiveSubscription($userID);
        }
        $result = TakamolatService::createRequest(
            $request->license_number,
            $request->nationality_number,
            $request->nationality_type == 'marketer' ? 1 : 2
        );

        if ($result['success']) {
            try {
                DB::beginTransaction();
                $ad = $this->service->moveToNewSchema($result['body'], $request->validated(), $request->media);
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
                return \response()->json([
                    'ad' => $ad->uuid,
                    'message' => __('messages.added_successfully'),
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error($e);
                return \response()->json([
                    'message' => __('messages.something_happened')
                ], 400);
            }
            $this->service->formatShowDetails($result['body']);
        } else {
            return \response()->json([
                'message' => $result['message']
            ], 400);
        }
    }
    public function updateAd(UpdateAdDetailRequest $request, Ad $ad)
    {
        //check if ad has license number or not
        \abort_if($ad->is_licensed === false, 422, __('messages.ad_has_no_license'));
        try {
            DB::beginTransaction();
            if (!$ad->has_new_details) {
                $result = $this->service->checkIsCorrectData($ad);
                if ($result['success']) {
                    $this->service->updateAdDetails($result['body'], $ad, $request->validated());
                } else {
                    DB::rollBack();
                    \Log::error($result['message']);
                    return JsonResponseMessages::error($result['message']);
                }
            }
            $estateMediaCount = EstateMedia::where('estate_id', $ad->estate_id)->count();
            $newMediaCount = count($request->get('media') ?? []);
            if ($estateMediaCount + $newMediaCount < 2) {
                throw new AdMediaMustBeAddedException();
            }
            $estateService = new EstateService();
            if (count($request->media ?? []))
                $estateService->moveMedia($ad->estate, $request->media);
            if (count($request->deletedMedia ?? []))
                $estateService->deleteMedia($request->deletedMedia);
            // $ad->update(['price' => $request->price]);
            $ad->estate->update([
                'title' => $request->title,
                'description' => $request->description
            ]);
            DB::commit();
            return JsonResponseMessages::updated();
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error($th);
            if (\get_class($th) == AdDetailsIsNotCorrectException::class)
                return JsonResponseMessages::error($th->getMessage());
            return JsonResponseMessages::error();
        }
    }
}
