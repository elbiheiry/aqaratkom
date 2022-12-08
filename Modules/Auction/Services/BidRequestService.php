<?php

namespace Modules\Auction\Services;

use Illuminate\Support\Facades\DB;
use Modules\Auction\Entities\BidRequest;

class BidRequestsService
{
    public function updateStatus(int $bidRequestID, string $status)
    {
        DB::table('bid_requests')->where('id', $bidRequestID)->update(['status' => $status]);
    }
    public function accept(BidRequest $bidRequest)
    {
        AuctionService::inProcess($bidRequest->auction);
        DB::transaction(function () use ($bidRequest) {
            $this->updateStatus($bidRequest->id, 'approved');
        });


        //change status
        //create bid
        //push notification
    }
}