<?php

namespace Modules\Auction\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Entities\Bid;
use Modules\Auction\Http\Requests\BidRequest;
use Modules\Auction\Services\BidService;
use Modules\Auction\Transformers\BidResource;
use Symfony\Component\HttpFoundation\Response;

class BidController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function index(Request $request)
    {
        //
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
    public function store(Request $request, Auction $auction)
    {
        $request->validate(['amount' => 'required|numeric|min:1'], $request->all());
        $bid = BidService::newBid($auction, $request->user(), $request->all());
        return response(
            [
                "message" => __('messages.bid_created_successfully'),
                "bid" => new BidResource($bid)
            ],
            Response::HTTP_CREATED
        );
    }

    /**
     * Show the specified resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function show(Auction $auction)
    {
        $bid = Bid::with([
            'auction',
        ])->where('user_id', auth()->id())
            ->where('auction_id', $auction->id)
            ->latest()
            ->firstOrFail();
        return new BidResource($bid);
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
    public function update(Request $request, Auction $auction)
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