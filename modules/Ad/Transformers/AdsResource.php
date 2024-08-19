<?php

namespace Modules\Ad\Transformers;

use App\Helpers\PriceFormatter;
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
        // is_request
        $data = [
            'id' => $this->uuid,
            'is_dependable' => (bool)$this->is_dependable,
            'is_featured' => (bool)$this->is_featured,
            'is_favorite' => (bool) $this->isFavorite(),
            'price' => PriceFormatter::format($this->price),
            'type' => $this->type,
            'type_text' => __('admin.ad_type')[$this->type->value],
            'views' => $this->views,
            'accepted_at' => $this->formattedAcceptedDate,
            'link' => $this->shareLink,
            'web_link' => route('front.aqar.show', ['ad' => $this->uuid]),
            'payment_type'  => $this->payment_type,
            'furniture_type' => $this->furniture_type,
            'rent_type' => $this->rent_type,
            'formatted_payment_type'  => $this->formattedPaymentType,
            'formatted_furniture_type' => $this->formattedFurnitureType,
            'formatted_rent_type' => $this->formattedRentType,
            'estate' => new EstateResource($this->estate),
        ];

        $data = \array_merge($data, [
            'owner_name'    => is_null($this->owner) ? $this->owner_name : \get_owner_name($this->owner),
            'phone'         => is_null($this->owner) ? $this->owner_phone : get_contact_number($this->owner),
        ]);

        return $data;
    }
}
