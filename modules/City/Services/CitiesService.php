<?php

namespace Modules\City\Services;

use Modules\City\Entities\City;

class CitiesService
{
    public static function getAll()
    {
        return City::select(['id', 'name', 'lat', 'long'])->get();
    }
}