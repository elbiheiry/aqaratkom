<?php

namespace Modules\Ad\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdView;
use Modules\Ad\Http\Requests\AdUserFilterRequest;
use Modules\Ad\Services\AdService;
use Modules\Ad\Transformers\AdShowResource;
use Modules\Ad\Transformers\AdsResource;

class AdController extends Controller
{

    public function __construct(private AdService $adService)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(AdUserFilterRequest $request)
    {
        return AdsResource::collection($this->adService->getAll());
    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(Ad $ad)
    {
        //createOrUpdate view
        $this->adService->createView($ad);
        $this->adService->loadRelations($ad);
        return new AdShowResource($ad);
    }
}