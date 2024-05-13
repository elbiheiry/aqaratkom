<?php

namespace Modules\EstateRequest\Http\Controllers\Api\V1;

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
        \abort_if(auth()->user()->type != 'customer', 422, __('messages.user_is_not_allowed_to_add_estate_request'));
        $data =  $this->service->create(new EstateRequestStoreDto($request, auth()->user()));
        return response()->json($data);
    }
    public function pay(EstateRequest $request)
    {
        return $this->service->payInvoice($request);
    }
}