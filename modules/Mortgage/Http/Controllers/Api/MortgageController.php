<?php

namespace Modules\Mortgage\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Mortgage\Entities\Mortgage;
use Modules\Mortgage\Http\Requests\MortgageRequest;

class MortgageController extends Controller
{

    public function __invoke(MortgageRequest $request)
    {
        $mortgage = Mortgage::create($request->all());
        return JsonResponseMessages::created();
    }
}
