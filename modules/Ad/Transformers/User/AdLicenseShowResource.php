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
                'instrument_number' => $this->instrument_number,
                'advertiser_relation' => $this->advertiser_relation,
                'is_license_request' => true,
                'license_number' => $this->license_number,
                'created_at' => $this->created_at,
                'number' => $this->id,
                'license_cost' => $this->license_cost,
                'license_request_status' => is_null($this->license_number) ? 'pending' : 'accepted',
            ];
    }
}
