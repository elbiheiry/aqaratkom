<?php

namespace Modules\Ad\Transformers\User;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\User\EstateResource;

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
        return
            [
                'estate'        => new EstateResource($this->estate),
                'id'            => $this->uuid,
                'type'          => $this->type,
                'status'        => $this->formattedStatus,
                'views'         => $this->views,
                'price'         => $this->price,
                'is_dependable' => (bool)$this->is_dependable,
                'is_featured' => (bool)$this->is_featured,
                'accepted_at'   => $this->formattedAcceptedDate,
                'payment_type'  => $this->payment_type,
                'furniture_type' => $this->furniture_type,
                'rent_type' => $this->rent_type,
                'formatted_payment_type'  => $this->formattedPaymentType,
                'formatted_furniture_type' => $this->formattedFurnitureType,
                'formatted_rent_type' => $this->formattedRentType,
            ];
    }
}
