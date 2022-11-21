<?php

namespace Modules\Ad\Services;

use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdView;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;

class AdService
{
    private $baseQuery;
    public function __construct()
    {
        $this->baseQuery = Ad::select([
            'uuid', 'price', 'views', 'estate_id',
            'accepted_at', 'type', 'title', 'description',
            'area', 'address', 'category_id', 'user_id'
        ])
            ->join('estates', 'estates.id', '=', 'ads.estate_id');
    }
    public function createOrUpdate(AdDto $adDto, EstateDto $estateDto, ?Ad $ad = null): ?Ad
    {
        DB::transaction(function () use (&$ad, $estateDto, $adDto) {
            $estateService = new EstateService();
            $estate = $estateService->createOrUpdate($estateDto);
            $estate->load('media');
            $ad = Ad::create(
                $adDto->setEstateID($estate->id)
                    ->toArray()
            );
            $ad->estate = $estate;
            $ad->status = 'pending';
            $ad->views = 0;
            $ad->accepted_at = null;
        });
        return $ad;
    }
    public function filter()
    {
    }
    public function updateStatus(Ad $ad, string $status)
    {
        $ad->update(['status' => $status]);
    }
    public function getUserAds(int $userID)
    {
    }
    public function createView(int $adID): AdView
    {
        return AdView::updateOrCreate(['ad_id' => $adID, 'user_id' => auth()->id()]);
    }
    public function isViewed(int $adID): bool
    {
        return DB::table('ad_views')
            ->where('user_id', auth()->id())
            ->where('ad_id', $adID)
            ->exists();
    }
}