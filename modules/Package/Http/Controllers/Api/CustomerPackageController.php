<?php

namespace Modules\Package\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Package\Transformers\OwnerPackageResource;

class CustomerPackageController extends Controller
{
    public function __invoke()
    {
        return OwnerPackageResource::collection(\Modules\Package\Services\Api\OwnerPackageService::getAll());
    }
}