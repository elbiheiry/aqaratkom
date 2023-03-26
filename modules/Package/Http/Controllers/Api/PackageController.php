<?php

namespace Modules\Package\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Package\Entities\Package;
use Modules\Package\Services\PackageService;

class PackageController extends Controller
{
    public function __invoke()
    {
        return (new PackageService)->getAll();
    }
}
