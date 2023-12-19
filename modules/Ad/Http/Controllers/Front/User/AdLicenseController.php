<?php

namespace Modules\Ad\Http\Controllers\Front\User;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Services\AdService;
use Modules\Ad\Services\ValidationService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;
use Modules\Subscription\Services\SubscriptionService;

class AdLicenseController extends Controller
{
    public function __construct(
        private MediaService $mediaService,
        private AdService $adService,
    ) {
    }
    public function ajax(AdFilterRequest $request)
    {
        $ads = $this->adService->getUserAds(auth()->id(), $request->get('status'));

        return response()->json([
            'data' =>  view('ad::front.user.ads-container', compact('ads'))->render(),
            'has_more' => $ads->hasMorePages(),
        ]);
    }
    public function AdMarketing(AdFilterRequest $request)
    {
        $ads = $this->adService->getUserAdMarketing(auth()->id(), $request->get('status'));

        return response()->json([
            'data' =>  view('ad::front.user.ads-container', compact('ads'))->render(),
            'has_more' => $ads->hasMorePages(),
        ]);
    }
    public function AdLicence(AdFilterRequest $request)
    {
        $ads = $this->adService->getUserLicenseAds(auth()->id(), $request->get('status'));

        return response()->json([
            'data' =>  view('ad::front.user.ads-container', compact('ads'))->render(),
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
        // SubscriptionService::checkHasActiveSubscription();
        $categories = Category::select(['id', 'name', 'is_building', 'is_price_per_meter'])->get();
        $cities = City::select(['id', 'name'])->get();
        return view('ad::front.create', compact('cities', 'categories'));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdStoreRequest $request)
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
        $adDto = new AdDto($request->get('type'), $request->get('price'), auth()->user());
        $ad = $this->adService->createOrUpdateAdLicense($adDto, $estateDto);
        if ($ad->status->value == 'pending') {
            //pay fees
        }
        return \redirect()->route('front.index');
    }
}
