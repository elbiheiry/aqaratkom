<?php

namespace Modules\Neighborhood\Services;


use Modules\Neighborhood\Entities\Neighborhood;

class NeighborhoodsService
{
    public static function getAll(int $cityId)
    {
        return Neighborhood::select(['id', 'name'])
            ->filterCity($cityId)
            ->get();
    }
}