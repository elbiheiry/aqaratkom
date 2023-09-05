<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\DataTransferObject\AdRequestDto;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Http\Requests\Api\AdFilterRequest;
use Modules\Ad\Http\Requests\Api\AdRequestRequest;
use Modules\Ad\Services\AdRequestService;
use Modules\Ad\Transformers\User\AdRequestShowResource;
use Modules\Estate\DataTransferObject\EstateDto;

class AdRequestUserController extends Controller
{
    
    public function __construct(private AdRequestService $adService)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(AdFilterRequest $request)
    {

        return AdRequestShowResource::collection(
            $this->adService
                ->getUserAds(auth()->id(), $request->get('status'))
        );
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AdRequestRequest $request)
    {
        \abort_if(auth()->user()->type == 'customer', 422, __('messages.user_is_not_allowed_to_add_ad'));
        $adDto = new AdRequestDto(
            $request->get('type'),
            $request->get('price'),
            auth()->user(),
        );
        $estateDto = new EstateDto(
            [...$request->get('estate'), 'type' => 'ad'],
            $request->get('details') ?? [],
            $request->get('media'),
        );
        $ad = $this->adService->createOrUpdate($adDto, $estateDto);
        return new AdRequestShowResource($ad);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(AdRequest $ad)
    {
        $this->adService->isAdOwner($ad);
        $ad->load([
            ...$this->adService->getRelations(),
            'estate.details.attribute.values' => fn ($query) => $query->select(['id', 'estate_attribute_id', 'value'])
        ]);
        return new AdRequestShowResource($ad);
    }

    public function addFeature(AdRequest $ad)
    {
        return  DB::transaction(function () use ($ad) {
            $this->adService->isAdOwner($ad);
            $this->adService->isFeatured($ad);
            $transaction = $this->adService->addFeature($ad);
            return response()->json([
                'url' => route('transaction.callback', ['id' => $transaction->uuid,])
            ]);
        });
    }
    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(AdRequestRequest $request, AdRequest $ad)
    {
        \abort_if($ad->user_id != auth()->id(), 404);
        // estate media =>10 | deleted_media = 10 | new media =2
        // $estateMediaCount = EstateMedia::where('estate_id', $ad->estate_id)->count();
        // $newMediaCount = count($request->get('media') ?? []);
        // if ($estateMediaCount + $newMediaCount < 2) {
        //     throw new AdMediaMustBeAddedException();
        // }
        $adDto = new AdRequestDto(
            $request->get('type'),
            $request->get('price'),
            auth()->user(),
        );
        $estateDto = new EstateDto(
            [...$request->get('estate'), 'type' => 'ad'],
            $request->get('details') ?? [],
            $request->get('media') ?? []
        );
        $ad = $this->adService->createOrUpdate($adDto, $estateDto, $ad);
        return new AdRequestShowResource($ad);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(AdRequest $ad)
    {
        $this->adService->isAdOwner($ad);
        $ad->visits()->delete();
        $ad->reports()->delete();
        $ad->delete();
        return JsonResponseMessages::deleted();
    }
    
    public function active(AdRequest $ad)
    {
        $this->adService->isAdOwner($ad);
        $this->adService->active($ad);
        return JsonResponseMessages::updated();
    }
    
    public function unactive(AdRequest $ad)
    {
        $this->adService->isAdOwner($ad);
        $this->adService->unactive($ad);
        return JsonResponseMessages::updated();
    }
    
    public function refresh(AdRequest $ad)
    {
        if ($ad->status == 'approved')
            $ad->update(['accepted_at' => now()->toDateTimeString()]);
        return JsonResponseMessages::updated();
    }
}
