<?php

namespace Modules\Estate\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Estate\DataTransferObject\EstatableDto;

class EstateService
{

    public function __construct()
    {
    }
    public function create(EstatableDto $estatableDto, Request $request)
    {

        $estateData = $request->only('estate');
        $validatorService = new EstateValidatorService($request->get('details'), 1);
        $validatorService->validate();
        DB::transaction(function () {
        });
    }
    public function filter()
    {
    }
}