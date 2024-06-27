<?php

namespace Modules\Ad\Transformers;

use App\Helpers\PriceFormatter;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ad\Services\AdDetailsService;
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
        $views = 0;
        if ($this->views - $this->adViews()->count() <= 50) {
            $views = $this->adViews()->count();
        } else {
            $views = $this->views;
        }
        return [

            'id'            => $this->uuid,
            'ad_id'         => $this->id,
            'type'          => $this->type,
            'status'        => $this->formattedStatus,
            'views'         => $views,
            'price'         => PriceFormatter::format($this->price),
            'is_dependable' => (bool)$this->is_dependable,
            'is_featured' => (bool)$this->is_featured,
            'is_viewed'     => true,
            'is_favorite' => $this->is_favorite ?? false,
            'accepted_at'   => $this->formattedAcceptedDate,
            'owner_id'    => is_null($this->owner) ? "" : get_user_id($this->owner),
            'owner_type'    => is_null($this->owner) ? "" : $this->owner->type,
            'owner_name'    => is_null($this->owner) ? $this->owner_name : \get_owner_name($this->owner),

            'owner_since'   => $this->owner?->formattedSince,
            'phone'         => is_null($this->owner) ? $this->owner_phone : get_contact_number($this->owner),
            'whatsapp'      => is_null($this->owner) ? $this->owner_phone : \get_whatsapp_number($this->owner),
            'link'          => $this->shareLink,
            'payment_type'  => $this->payment_type,
            'furniture_type' => $this->furniture_type,
            'rent_type' => $this->rent_type,
            'formatted_payment_type'  => $this->formattedPaymentType,
            'formatted_furniture_type' => $this->formattedFurnitureType,
            'formatted_rent_type' => $this->formattedRentType,
            'estate'        =>  new EstateShowResource($this->estate),

        ];
    }
}
