<?php

namespace Modules\Ad\Actions;

use Exception;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\AdLicense\Entities\AdLicense;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;

class CreateAdLicense
{
    public function handle(AdDto $adDto, EstateDto $estateDto)
    {
        $owner = $adDto->getOwner();
        $estateService = new EstateService();
        $feature = null;
        $userID = null;
        if ($owner->isCompanyBranch()) {
            $userID = $owner->main_account_id;
        }
        //if doesn't have we will make payment link for that
        $status = 'approved';
        $activeSubscription = SubscriptionService::getActiveSubscription($userID);
        if (is_null($activeSubscription)) {
            $status = 'pending';
        }
        $estate = $estateService->createOrUpdate($estateDto);
        $adDto->setEstateID($estate->id);
        $ad = AdLicense::create(
            [
                // 'is_dependable' => true,
                'accepted_at' => now(),
                'status' => $status,
                // 'is_license_request' => true,
                ...$adDto->toArray()
            ]
        );
        $owner = $adDto->getOwner();
        if ($owner->isCompanyBranch()) {
            DB::table('company_branch_ad_licenses')->insert([
                'company_branch_id' => $owner->id,
                'ad_license_id' => $ad->id
            ]);
        }
        if ($status == 'approved' && $adDto->getOwner()->type != 'company') {
            $feature = $activeSubscription->getFeature(PackageFeatureTypeEnum::MarketingAdByAqaratikom);
            $handler = new IncrementFeatureUsageHandler();
            try {
                $handler->handle($feature, $ad);
            } catch (Exception $e) {
                $ad->update(['status' => 'pending']);
            }
        }
        $ad->views = 0;
        return $ad;
    }
}
