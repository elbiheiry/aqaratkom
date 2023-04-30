<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Illuminate\Routing\Controller;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Http\Requests\Api\AdStoreRequest;
use Modules\Ad\Services\AdTypesService;

class AdRequestController extends Controller
{
    public function __invoke(AdStoreRequest $request)
    {
        AdRequest::create($request->all());
        return JsonResponseMessages::created();
    }
}
