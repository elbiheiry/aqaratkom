<?php

namespace Modules\Auction\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\Update\EstateResource;

class AuctionResource extends JsonResource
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
            'uuid' => $this->uuid,
            'initial_price' => $this->initial_price,
            'top_price' => $this->top_price,
            'is_closed' => $this->is_closed,
            'end_at' => $this->end_at,
            'estate' => new EstateResource($this->estate)
        ];
    }
}
