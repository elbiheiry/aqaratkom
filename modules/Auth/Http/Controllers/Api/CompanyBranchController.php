<?php

namespace Modules\Auth\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Auth\DataTransferObjects\CreateCompanyBranchDTO;
use Modules\Auth\DataTransferObjects\MainAccountCompanyDTO;
use Modules\Auth\DataTransferObjects\UpdateCompanyBranchDTO;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\StoreCompanyBranchRequest;
use Modules\Auth\Http\Requests\UpdateCompanyBranchRequest;
use Modules\Auth\Services\CompanyBranchesService;
use Modules\Auth\Transformers\CompanyBranchResource;
use Modules\Subscription\Services\SubscriptionService;

class CompanyBranchController extends Controller
{
    public function __construct(private CompanyBranchesService $service)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(auth()->user()->type != 'company', Response::HTTP_BAD_REQUEST);
        return CompanyBranchResource::collection($this->service->getCompanyBranches(auth()->id()));
    }



    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StoreCompanyBranchRequest $request)
    {
        abort_if(auth()->user()->type != 'company', Response::HTTP_BAD_REQUEST);
        abort_if(!auth()->user()->is_authorized, Response::HTTP_BAD_REQUEST, __('messages.you_are_not_authorized'));
        SubscriptionService::checkHasActiveSubscription();
        $companyDto = new MainAccountCompanyDTO(
            auth()->user()->email,
            auth()->id(),
            auth()->user()->nationality_id
        );
        $this->service->create(CreateCompanyBranchDTO::fromRequest($request, $companyDto));
        return JsonResponseMessages::created();
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateCompanyBranchRequest $request, User $branch)
    {
        abort_if(auth()->id() != $branch->main_account_id, Response::HTTP_NOT_FOUND);
        $this->service->update(UpdateCompanyBranchDTO::fromRequest($request, $branch));
        return  JsonResponseMessages::updated();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(User $branch)
    {
        abort_if(auth()->id() != $branch->main_account_id, Response::HTTP_NOT_FOUND);
        $branch->delete();
        return JsonResponseMessages::deleted();
    }
}