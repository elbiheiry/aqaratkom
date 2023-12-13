<?php

namespace Modules\Ad\Http\Controllers\Front\User;

use App\DataTransferObjects\CoordinateDto;
use App\Helpers\JsonResponseMessages;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Http\Requests\AdUpdateRequest;
use Modules\Ad\Http\Requests\Api\AdFilterRequest;
use Modules\Ad\Services\AdService;
use Modules\Ad\Services\ValidationService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Entities\EstateMedia;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;

class AdsController extends Controller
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
        ValidationService::validateAddingAds();
        //check on package , count of ads free and type of user
        ValidationService::hasLicenseNumber();
        // if (!session()->has('license_number'))
        //     return redirect()->route('front.user.check-license.show-form');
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
}