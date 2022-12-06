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
        $cityID = City::select(['id'])->where('name', "الرياض")->first()->id;
        return response()->json([
            'neighborhoods' => Neighborhood::select(['id', 'name'])
                ->filterCity($cityID)
                ->get(),
            'featured_categories' => FeaturedCategoryResource::collection(FeaturedCategoriesService::getAll())
        ]);
    }
}