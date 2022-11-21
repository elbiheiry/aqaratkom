<?php

namespace Modules\Ad\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdRequest;
use Modules\Ad\Http\Requests\AdUpdateRequest;
use Modules\Ad\Services\AdService;
use Modules\Ad\Transformers\AdShowResource;
use Modules\Estate\DataTransferObject\EstateDto;

class AdController extends Controller
{

    public function __construct(private AdService $adService)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdRequest $request)
    {
        $adDto = new AdDto(
            $request->get('type'),
            $request->get('price'),
            auth()->id(),
        );
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details'),
            $request->get('media'),
        );
        $ad = $this->adService->createOrUpdate($adDto, $estateDto);
        return new AdShowResource($ad);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(Ad $ad)
    {
        $ad->load([
            'estate',
            'estate.media' => fn ($query) => $query->select(['uuid', 'estate_id', 'url', 'type', 'storage_location']),
            'estate.details',
            'estate.city' => fn ($query) => $query->select(['id', 'name']),
            'estate.category' => fn ($query) => $query->select(['id', 'name']),
        ]);
        return new AdShowResource($ad);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(AdUpdateRequest $request, Ad $ad)
    {
        $adDto = new AdDto(
            $request->get('type'),
            $request->get('price'),
            auth()->id(),
        );
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details'),
            $request->get('new_media'),
        );
        $ad = $this->adService->createOrUpdate($adDto, $estateDto, $ad);
        return new AdShowResource($ad);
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
}