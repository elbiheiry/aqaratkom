<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Ad\Services\AdService;
use Modules\Category\Entities\Category;
use Modules\Category\Services\CategoriesService;

class FrontEndController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $categories = CategoriesService::getAll();
        $latestAds = (new AdService())->getAll()->limit(6)->get();
        return view('front-end.index', \compact('categories', 'latestAds'));
    }
}