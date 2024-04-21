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
        $newDetails = [];
        if ($this->has_new_details) {
            $newDetails = \json_decode($this->estate->authority_response, true);
        }
        $service = new AdDetailsService();
        return [
            'estate'        => $this->has_new_details ? new EstateDetailsResource($this->estate) : new EstateShowResource($this->estate),
            'has_new_details' => $this->has_new_details,
            'authority_details' => $this->has_new_details ? $service->formatShowDetails($newDetails) : [],
            'id'            => $this->uuid,
            'ad_id'         => $this->id,
            'type'          => $this->type,
            'status'        => $this->formattedStatus,
            'views'         => $views,
            'price'         => PriceFormatter::format($this->price),
            'price_of_meters' => $this->price_of_meters > 0 ? PriceFormatter::format($this->price_of_meters) : null,
            'is_dependable' => (bool)$this->is_dependable,
            'is_featured' => (bool)$this->is_featured,
            'is_viewed'     => true,
            'is_favorite' => $this->is_favorite ?? false,
            'accepted_at'   => $this->formattedAcceptedDate,
            'owner_id'    => is_null($this->owner) ? "" : get_user_id($this->owner),
            'owner_type'    => is_null($this->owner) ? "" : $this->owner->type,
            'owner_name'    => is_null($this->owner) ? $this->owner_name : \get_owner_name($this->owner),
            'owner_authorized' => $this->owner?->is_authorized,
            'owner_profile' => $this->owner?->formattedProfile,
            'owner_since' => $this->owner?->formattedSince,
            'phone'         => is_null($this->owner) ? $this->owner_phone : get_contact_number($this->owner),
            'whatsapp'      => is_null($this->owner) ? $this->owner_phone : \get_whatsapp_number($this->owner),
            'link'          => $this->shareLink,
            'subtype'       => $this->subtype->name,
            'is_request'    => (bool) $this->is_request,
            'instrument_number' => $this->instrument_number,
            'license_number' => $this->license_number ?? "",
            'advertiser_relation' => $this->advertiser_relation,
            'is_licensed' => (bool) $this->is_licensed,

        ];
    }
}