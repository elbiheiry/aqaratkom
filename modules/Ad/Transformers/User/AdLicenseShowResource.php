<?php

namespace Modules\Ad\Transformers\User;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\User\EstateResource;

class AdLicenseShowResource extends JsonResource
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
                'views'         => 0,
                'price'         => $this->price,
                'price_of_meters' => $this->price_of_meters,
                'is_dependable' => false,
                'is_featured' => false,
                'accepted_at'   => $this->formattedAcceptedDate,
                'subtype'       => [
                    'id' => 1,
                    'name' => 'بيع',
                    'type' => 'sell'
                ],
                'created_at' => $this->created_at,
                'number' => $this->id,
            ];
    }
}
