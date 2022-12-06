<?php

namespace Modules\Auction\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auction\Entities\BidRequest;

class BidResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $userData = BidRequest::select(['phone', 'name', 'national_number', 'status'])
            ->where('user_id', auth()->id())
            ->where('auction_id', $this->auction->id)
            ->first();
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'total' => $this->total,
            'auction' => new AuctionResource($this->auction),
            'name' => $userData->name,
            'phone' => \str_replace("+9665", "", $userData->phone),
            'national_number' => $userData->national_number,
            'status' => $userData->status,
        ];
    }
}