<?php

namespace Modules\Ad\Http\Controllers\Admin;

use App\DataTransferObjects\CoordinateDto;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\DataTransferObject\AdRequestDto;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Entities\AdVisit;
use Modules\Ad\Http\Requests\AdFilterRequest;
use Modules\Ad\Http\Requests\Api\AdRequestRequest;
use Modules\Ad\Services\AdRequestService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;

class AdRequestController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  * @return Renderable
    //  */
    // public function index()
    // {
    //     $visits = AdRequest::with(['city:id,name', 'category:id,name'])->latest()->paginate(15);
    //     return view('ad::requests', compact('visits'));
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  * @param int $id
    //  * @return Renderable
    //  */
    // public function destroy(AdRequest $request)
    // {
    //     $request->delete();
    //     return \success_delete('ad-request.index');
    // }

    /**
     * filter by status
     * filter by search
     * filter by city
     * page for pending ads
     */
    public function __construct(
        private AdRequestService $adService,
    ) {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(AdFilterRequest $request)
    {
        $categories = Category::select(['id', 'name'])->get();
        $cities = City::select(['id', 'name'])->get();
        $ads = $this->adService->getAdminAll()->paginate(15)->withQueryString();

        return view('ad::ads.index', compact('ads', 'categories', 'cities'));
    }

    public function show(AdRequest $ad)
    {
        $this->adService->loadRelations($ad);
        $ad->details = EstateService::formatDetails($ad->estate);
        return view('ad::ads.show', compact('ad'));
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function requests(AdFilterRequest $request)
    {
        $categories = Category::select(['id', 'name'])->get();
        $cities = City::select(['id', 'name'])->get();
        $ads = $this->adService->getAdminAll()->status('pending')->paginate(15)->withQueryString();
        return view('ad::ads-request', compact('ads', 'categories', 'cities'));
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
        return view('ad::ads.create', compact('cities', 'categories', 'coordinate'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdRequestRequest $request)
    {
        $media = [];
        // foreach ($request->file('media') as $file) {
        //     $mediaDto = new MediaDto($file, 'media');
        //     $media[] = $this->mediaService->create($mediaDto)->uuid;
        // }
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details') ?? [],
            $media,
        );
        $adDto = new AdRequestDto($request->get('type'), $request->get('price'), auth()->user());
        $ad = $this->adService->createOrUpdate($adDto, $estateDto);
        $this->adService->accept($ad);
        return \success_add('ad.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(AdRequest $ad)
    {
        $ad->load([
            'estate',
            'estate.category',
            'estate.details' => fn ($query) => $query->select(['estate_id', 'estate_attribute_id', 'estate_attribute_value_id', 'value']),
            'estate.details.attribute' => fn ($query) => $query->select(['id', 'name', 'type', 'unit']),
            'estate.details.attributeValue' => fn ($query) => $query->select(['id', 'value']),
            'estate.details.attribute.values' => fn ($query) => $query->select(['id', 'estate_attribute_id', 'value'])
        ]);
        $coordinate = new CoordinateDto(
            latName: "estate[lat]",
            longName: "estate[long]",
            lat: $ad->estate->lat,
            long: $ad->estate->long,
        );
        $categories = Category::select(['id', 'name', 'is_building'])->get();
        $cities = City::select(['id', 'name'])->get();
        $model = $ad;
        return view('ad::ads.edit', compact('cities', 'categories', 'model', 'coordinate'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(AdRequestRequest $request, AdRequest $ad)
    {

        $adDto = new AdRequestDto($request->get('type'), $request->get('price'), $ad->owner);
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details') ?? [],
            $request->get('media') ?? []
        );
        $this->adService->createOrUpdate($adDto, $estateDto, $ad);
        // $this->adService->accept($ad);
        return success_update('ad.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(AdRequest $ad)
    {

        $ad->delete();
        return \success_delete('ad.index');
    }

    public function accept(AdRequest $ad)
    {
        $this->adService->accept($ad);
        return success_update('ad.index');
    }
    
    public function cancel(AdRequest $ad)
    {
        $this->adService->cancel($ad);
        return success_update('ad.index');
    }
}