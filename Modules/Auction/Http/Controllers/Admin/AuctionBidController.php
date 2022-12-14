<?php

namespace Modules\Auction\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Entities\Bid;
use Modules\Auction\Http\Requests\BidStoreRequest;

class AuctionBidController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Auction $auction)
    {
        $bids = $auction->bids;
        return view('auction::index', compact('auction', 'bids'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Auction $auction, Bid $bid)
    {
        return view('auction::edit', compact('auction', 'bid'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(BidStoreRequest $request, Auction $auction, Bid $bid)
    {
        //check bid is high
        $bid->update($request->validated());
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Auction $auction, Bid $bid)
    {
        $bid->delete();
        return success_delete('');
    }
}