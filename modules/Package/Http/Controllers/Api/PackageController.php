<?php

namespace Modules\Package\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Package\Entities\Package;
use Modules\Package\Services\PackageService;
use Modules\Package\Transformers\PackageResource;

class PackageController extends Controller
{
    public function __invoke()
    {
        return PackageResource::collection(\Modules\Package\Services\Api\PackageService::getAll(auth()->user()->type));
    }
}