<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Category\Http\Resources\FeaturedCategoryResource;
use Modules\Category\Services\FeaturedCategoriesService;
use Modules\City\Entities\City;
use Modules\Neighborhood\Entities\Neighborhood;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $city = City::select(['id', 'lat', 'long', 'name'])->where('name', "الرياض")->first();

        return response()->json([
            'neighborhoods' => Neighborhood::select(['id', 'name'])
                ->filterCity($city->id)
                ->get(),
            'featured_categories' => FeaturedCategoryResource::collection(FeaturedCategoriesService::getAll()),
            'city' => [
                'id' => $city->id,
                'name' => $city->name,
                'lat' => (float)$city->lat,
                'long' => (float)$city->long,
            ],
        ]);
    }
}