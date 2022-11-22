<?php

namespace Modules\Auction\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Entities\AuctionView;

class AuctionViewController extends Controller
{

    public function __invoke(Request $request)
    {
        $request->validate([
            'auction_id' => 'required|exists:auctions,uuid'
        ]);

        $auction = Auction::where('uuid', $request->auction_id)->first();

        return AuctionView::updateOrCreate(
            ['user_id' => auth()->id(), 'auction_id' => $auction->id ]
        );
    }
}
