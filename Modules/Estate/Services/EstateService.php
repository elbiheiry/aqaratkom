<?php

namespace Modules\Estate\Services;

use Illuminate\Support\Facades\DB;
use Modules\Estate\DataTransferObject\EstatableDto;

class EstateService
{

    public function create(EstatableDto $estatableDto, array $data)
    {
        DB::transaction(function(){
            
        });
    }
    public function filter()
    {
    }
}