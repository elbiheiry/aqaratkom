<?php

namespace Modules\Auth\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Modules\Users\Transformers\CompanyShowResource;

class AuthUserResource extends JsonResource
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
        $data =  [
            'id' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'profile' => $this->formattedProfile,
            'phone' => $this->phone,
            'created_at' => $this->formattedSince,
            'token' => $this->createToken('access token')->plainTextToken,
            'type' => $this->type,
        ];
        if ($this->type == 'marketer') {
            $data['advertisement_number'] = $this->marketerProfile->advertisement_number;
            $data['qr_code'] = Storage::disk('marketers')->url($this->marketerProfile->qr_code);
        }
        if ($this->type == 'company') {
            $data['company_profile'] = new CompanyShowResource($this->companyProfile);
        }
        return $data;
    }
}
