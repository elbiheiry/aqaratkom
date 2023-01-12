<?php

namespace Modules\Auction\Http\Controllers\Front;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Http\Requests\AuctionFilterRequest;
use Modules\Auction\Services\AuctionService;
use Modules\City\Services\CitiesService;

class AuctionController extends Controller
{

    public function filter(AuctionFilterRequest $request)
    {
        $auctions = AuctionService::getAll($request->closed)->withQueryString();
        return response()->json([
            'data' => view('auction::front.auctions-container', compact('auctions'))->render()
        ]);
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
    public function show(Auction $auction)
    {
        $auction->load([
            'estate.details',
            'estate.details.attribute',
            'estate.details.attributeValue',
        ]);
        return view('auction::front.show', compact('auction'));
    }
}