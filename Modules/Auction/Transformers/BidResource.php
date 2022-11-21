<?php

namespace Modules\Auction\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;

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
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'amount' => $this->amount,
            'national_number' => $this->national_number,
            'status' => $this->status,
            'total' => $this->total,
            'user' => new UserResource($this->user),
            'auction' => new AuctionResource($this->auction),
        ];
    }
}
