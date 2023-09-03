<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Helpers\FavoriteTrait;
use App\Helpers\JsonResponseMessages;
use App\Models\AdView;
use Illuminate\Routing\Controller;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Http\Requests\Api\AdStoreRequest;
use Modules\Ad\Services\AdRequestService;
use Modules\Ad\Services\AdTypesService;
use Modules\Ad\Transformers\User\AdRequestShowResource;
use Modules\Ad\Transformers\User\AdsRequestResource;

class AdRequestController extends Controller
{
    public function __construct(private AdRequestService $adService)
    {
    }
    public function search()
    {
        return $this->adService->search()->limit(50)->get()->map(function ($ad) {
            return [
                'id' => $ad->id,
                'title' => $ad->estate->title
            ];
        });
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return AdsRequestResource::collection($this->adService->getAll()->paginate(300));
    }
    
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(AdRequest $ad)
    {        
        $this->adService->loadRelations($ad);

        return new AdRequestShowResource($ad);
    }
}
