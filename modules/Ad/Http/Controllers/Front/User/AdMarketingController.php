<?php

namespace Modules\Ad\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\Services\AdService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;

class AdMarketingController extends Controller
{
    public function __construct(
        private MediaService $mediaService,
        private AdService $adService,
    ) {
    }
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if (!session()->has('license_number'))
            return redirect()->route('front.user.check-license.show-form');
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
        if (!session()->has('ad_type') && session('ad_type') != 'licensed-ad')
            return redirect()->route('front.user.ad-steps.show-form');
        if (!session()->has('license_number'))
            return redirect()->route('front.user.check-license.show-form');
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
        $request->merge([
            'license_number' => session('license_number')
        ]);
        session()->forget('license_number');
        $adDto = new AdDto($request->get('type'), $request->get('price'), auth()->user());
        $ad = $this->adService->createOrUpdate($adDto, $estateDto);
        return \redirect()->route('front.aqar.show', $ad->uuid);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Ad $ad)
    {
        $ad->load([
            'estate',
            'estate.city:id',
            'estate.category',
            'estate.details' => fn ($query) => $query->select(['estate_id', 'estate_attribute_id', 'estate_attribute_value_id', 'value']),
            'estate.details.attribute' => fn ($query) => $query->select(['id', 'name', 'type', 'unit']),
            'estate.details.attributeValue' => fn ($query) => $query->select(['id', 'value']),
            'estate.details.attribute.values' => fn ($query) => $query->select(['id', 'estate_attribute_id', 'value'])
        ]);
        $categories = Category::select(['id', 'name', 'is_building'])->get();
        $cities = City::select(['id', 'name'])->get();
        $neighborhoods = $ad->estate->city->neighborhoods()->select(['id', 'name'])->get();
        return view('ad::front.edit', compact('cities', 'categories', 'ad', 'neighborhoods'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(AdUpdateRequest $request, Ad $ad)
    {
        $media = [];
        if ($request->has('media'))
            foreach ($request->file('media') as $file) {
                $mediaDto = new MediaDto($file, 'media');
                $media[] = $this->mediaService->create($mediaDto)->uuid;
            }
        $adDto = new AdDto($request->get('type'), $request->get('price'), $ad->owner);
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details') ?? [],
            $media
        );
        $this->adService->createOrUpdate($adDto, $estateDto, $ad);
        return \redirect()->route('front.profile.ads');
    }
}