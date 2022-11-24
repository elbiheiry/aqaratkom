<?php

namespace Modules\Ad\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\EstateShowResource;

class AdShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'estate'        => new EstateShowResource($this->estate),
            'id'          => $this->uuid,
            'type'          => $this->type,
            'status'        => $this->formattedStatus,
            'views'         => $this->views,
            'price'         => $this->price,
            'is_dependable' => (bool)$this->is_dependable,
            'is_viewed'     => auth('sanctum')->check(),
            'accepted_at'   => $this->formattedAcceptedDate,
        ];
    }
}