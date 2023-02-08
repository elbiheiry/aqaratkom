<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Ad\Services\AdService;
use Modules\Category\Entities\Category;
use Modules\Category\Services\CategoriesService;
use Modules\Page\Entities\Page;

class FrontEndController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function home(Request $request)
    {
        $categories = CategoriesService::getAll();
        $latestAds = (new AdService())->getAll()->limit(6)->get();
        return view('front-end.index', \compact('categories', 'latestAds'));
    }
    public function policy()
    {
        $page = Page::firstWhere('slug', 'privacy-policy');
        return view('front-end.policy', \compact('page'));
    }
}