<?php

namespace Modules\Ad\Actions;

use App\Events\AdminNotification;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;

class CreateAd
{

    public function handle(AdDto $adDto, EstateDto $estateDto)
    {
        $owner = $adDto->getOwner();
        $estateService = new EstateService();
        $userID = null;

        // if (auth()->user()->free_ads == 0) {
        //     SubscriptionService::checkHasActiveSubscription($userID);
        // }
        $estate = $estateService->createOrUpdate($estateDto);
        $adDto->setEstateID($estate->id);
        $ad = Ad::create(
            [
                'accepted_at' => now(),
                'status' => 'approved',
                ...$adDto->toArray()
            ]
        );

        // $ad->status = 'pending';
        $ad->views = 0;
        if ($owner->free_ads != 0) {
            $owner->free_ads--;
            $owner->save();
            return $ad;
        }
        event(new AdminNotification(__('messages.new_ad_is_added', ['name' => $adDto->getOwner()->name])));
        $activeSubscription = SubscriptionService::getActiveSubscription($userID);
        if (!$activeSubscription) {
            $ad->update(['status' => 'not-payed']);
            return $ad;
        }
        $allowedFeatureTypes = [
            PackageFeatureTypeEnum::UnlimitedNormalAds,
            PackageFeatureTypeEnum::NormalAds,
        ];
        $feature = $activeSubscription->searchInMultipleFeature($allowedFeatureTypes);
        $handler = new IncrementFeatureUsageHandler();
        try {
            $handler->handle($feature, $ad);
        } catch (\Throwable $th) {
            $ad->update(['status' => 'not-payed']);
        }




        return $ad;
    }
}
