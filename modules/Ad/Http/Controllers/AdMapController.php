<?php

namespace Modules\Ad\Http\Controllers;

use App\DataTransferObjects\CoordinateDto;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\Http\Requests\Api\AdMapFilterRequest;
use Modules\Ad\Services\AdService;

class AdMapController extends Controller
{
    public function __invoke(AdMapFilterRequest $request)
    {
        $coordinate = new CoordinateDto(
            lat: request()->get('second_point')['lat'],
            long: request()->get('second_point')['long'],
        );
        $secondCoordinate = new CoordinateDto(
            lat: request()->get('north_point')['lat'],
            long: request()->get('north_point')['long'],
        );
        return (new AdService)->getAdsByGeoHash($coordinate, $secondCoordinate);
    }
}
