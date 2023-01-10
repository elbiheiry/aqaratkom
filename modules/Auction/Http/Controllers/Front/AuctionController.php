<?php

namespace Modules\Auction\Http\Controllers\Front;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Http\Requests\AuctionFilterRequest;
use Modules\Auction\Services\AuctionService;
use Modules\City\Services\CitiesService;

class AuctionController extends Controller
{

    public function filter()
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(AuctionFilterRequest $request)
    {
        $cities = CitiesService::getAll();
        $auctions = AuctionService::getAll($request->closed)->withQueryString();
        return view('auction::front.index', compact('cities', 'auctions'));
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('auction::show');
    }
}