<?php

namespace Modules\Ad\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\EstateMediaResource;
use Modules\Estate\Transformers\EstateResource;

class AdsResource extends JsonResource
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
            'id' => $this->uuid,
            'price' => $this->price,
            'type' => $this->type,
            'views' => $this->views,
            'accepted_at' => $this->formattedAcceptedDate,
            'link' => $this->shareLink,
            'estate' => new EstateResource($this->estate),
            'phone' => get_contact_number($this->owner),
            'owner_name' => get_owner_name($this->owner),
        ];
    }
}