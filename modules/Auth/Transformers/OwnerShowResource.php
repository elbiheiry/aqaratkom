<?php

namespace Modules\Auth\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class OwnerShowResource extends JsonResource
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
            'id' => $this->uuid,
            'name' => $this->name,
            'phone' => $this->phone,
            'profile' => $this->formattedProfile,
            'ads_count' => $this->ads()->count(),
            'qr_code' => Storage::disk('owners')->url($this->ownerProfile->qr_code),
            'whatsapp_number' => $this->ownerProfile->whatsapp_number,
        ];
    }
}
