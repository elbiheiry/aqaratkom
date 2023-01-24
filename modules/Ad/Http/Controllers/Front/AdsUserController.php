<?php

namespace Modules\Ad\Http\Controllers\Front;

use App\DataTransferObjects\CoordinateDto;
use App\Helpers\JsonResponseMessages;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Http\Requests\Api\AdFilterRequest;
use Modules\Ad\Services\AdService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;

class AdsUserController extends Controller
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
        $coordinate = new CoordinateDto(latName: "estate[lat]", longName: "estate[long]");
        $categories = Category::select(['id', 'name', 'is_building'])->get();
        $cities = City::select(['id', 'name'])->get();
        return view('ad::front.create', compact('cities', 'categories', 'coordinate'));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdStoreRequest $request)
    {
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
        $adDto = new AdDto($request->get('type'), $request->get('price'), auth()->user());
        $ad = $this->adService->createOrUpdate($adDto, $estateDto);
        return \redirect()->route('front.aqar.show', $ad->uuid);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('ad::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('ad::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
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
        if ($ad->status == 'approved')
            $ad->update(['accepted_at' => now()->toDateTimeString()]);
        return JsonResponseMessages::updated();
    }
}