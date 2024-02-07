<?php

namespace Modules\Auth\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Auth\DataTransferObjects\CreateCompanyDTO;
use Modules\Auth\DataTransferObjects\CreateMarketerDTO;
use Modules\Auth\Http\Requests\Api\UpgradeToCompanyRequest;
use Modules\Auth\Http\Requests\Api\UpgradeToMarketerRequest;
use Modules\Auth\Services\UpgradeAccountService;

class UpgradeAccountController extends Controller
{

    public function __construct(private UpgradeAccountService $service)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function upgradeToOwner()
    {
        \abort_if(auth()->user()->type != 'customer', Response::HTTP_BAD_REQUEST, __('messages.you_are_not_customer'));
        $this->service->upgradeToOwner(auth()->user());
        return JsonResponseMessages::updated();
    }

    public function upgradeToMarketer(UpgradeToMarketerRequest $request)
    {
        $allowedTypes = ['customer', 'owner'];
        \abort_if(!in_array(auth()->user()->type, $allowedTypes), Response::HTTP_BAD_REQUEST, __('messages.you_cannot_upgrade_to_marketer'));
        $this->service->upgradeToMarketer(CreateMarketerDTO::fromRequest($request, auth()->user()));
        return JsonResponseMessages::updated();
    }
    // you_cannot_upgrade_to_company
    public function upgradeToCompany(UpgradeToCompanyRequest $request)
    {
        $allowedTypes = ['customer', 'owner', 'marketer'];
        \abort_if(!in_array(auth()->user()->type, $allowedTypes), Response::HTTP_BAD_REQUEST, __('messages.you_cannot_upgrade_to_marketer'));
        $this->service->upgradeToCompany(CreateCompanyDTO::fromRequest($request, auth()->user()));
        return JsonResponseMessages::updated();
    }
}