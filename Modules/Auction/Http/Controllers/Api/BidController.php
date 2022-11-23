<?php

namespace Modules\Auction\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Http\Requests\BidRequest;
use Modules\Auction\Services\BidService;
use Modules\Auction\Transformers\BidResource;

class BidController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function index(Request $request)
    {
        $status = $request->validate(['status' => 'required|string|in:approved,canceled,pending,closed']);
        return BidResource::collection(BidService::getUserBids(auth()->user(), $status));
    }

    /**
     * Show the form for creating a new resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function create()
    {
        // 
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Illuminate\Support\Facades\Response
     */
    public function store(BidRequest $request, Auction $auction)
    {
        $bid = BidService::newBid($auction, $request->user(), $request->all());
        return new BidResource($bid);
    }

    /**
     * Show the specified resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function show(Request $request)
    {
        // 
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function edit($id)
    {
        // 
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function destroy($id)
    {
        //
    }
}
