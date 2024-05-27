<?php

namespace Modules\EstateRequest\Http\Controllers\Api\V1;

use App\Helpers\JsonResponseMessages;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\EstateRequest\Dto\EstateRequestFilterDto;
use Modules\EstateRequest\Dto\EstateRequestStoreDto;
use Modules\EstateRequest\Entities\EstateRequest;
use Modules\EstateRequest\Http\Requests\EstateRequestFilter;
use Modules\EstateRequest\Http\Requests\StoreEstateRequestRequest;
use Modules\EstateRequest\Services\EstateRequestService;
use Modules\EstateRequest\Transformers\EstateRequestResource;
use Modules\EstateRequest\Transformers\EstateRequestShowResource;

class EstateRequestController extends Controller
{
    public function __construct(private EstateRequestService $service)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(EstateRequestFilter $request)
    {
        $filterDto = new EstateRequestFilterDto();
        $filterDto->setUserID(auth()->id())
            ->setStatus($request->status)
            ->setPaymentStatus($request->payment_status)
            ->setType($request->type)
            ->setRequestType($request->request_type);
        return EstateRequestResource::collection($this->service->get($filterDto));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEstateRequestRequest $request)
    {
        // \abort_if(auth()->user()->type != 'customer', 422, __('messages.user_is_not_allowed_to_add_estate_request'));
        $data =  $this->service->create(new EstateRequestStoreDto($request, auth()->user()));
        return response()->json($data);
    }
    public function pay(EstateRequest $request)
    {
        return $this->service->payInvoice($request);
    }
    public function show(EstateRequest $request)
    {
        return new EstateRequestShowResource($request);
    }
    public function update(StoreEstateRequestRequest $request, EstateRequest $estate)
    {
        // \abort_if(auth()->user()->type != 'customer', 422, __('messages.user_is_not_allowed_to_add_estate_request'));
        abort_if(auth()->id() != $estate->user_id, 404);
        abort_if($estate->status == 'approved', 422, __('messages.estate_request_is_approved'));
        $estate->update($request->validated());
        return JsonResponseMessages::updated();
    }
    public function cancel(EstateRequest $request)
    {
        // \abort_if(auth()->user()->type != 'customer', 422, __('messages.user_is_not_allowed_to_add_estate_request'));
        abort_if(auth()->id() != $request->user_id, 404);
        abort_if($request->status == 'approved', 422, __('messages.estate_request_is_approved'));
        $request->update(['status' => 'cancelled']);
        return JsonResponseMessages::updated();
    }
}
