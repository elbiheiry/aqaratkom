<?php

namespace Modules\AdLicense\Transformers;

use App\Helpers\PriceFormatter;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Estate\Transformers\EstateResource;
use Modules\Setting\Services\SettingsService;

class AdLicenseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    //
    public function toArray($request)
    {
        $licensePriceKey = match ($userType) {
            'owner' => 'ad-license-price',
            'marketer' => 'ad-license-marketer-price',
            'company' => 'ad-license-company-price',
        };
        $price = floatval(SettingsService::getSingle('ad_license', $licensePriceKey)['value']);
        return [
            'id' => $this->uuid,
            'price' => PriceFormatter::format($this->price),
            'type' => $this->type,
            'is_featured' => (bool)$this->is_featured,
            'subtype'       => $this->subtype->name,
            'views' => $this->views,
            'accepted_at' => $this->formattedAcceptedDate,
            'link' => $this->shareLink,
            'estate' => new EstateResource($this->estate),
            'is_license_request' => (bool) $this->is_license_request,
            'license_number' => $this->license_number,
            'is_licensed' => (bool)$this->is_licensed,
            'license_request_status' => is_null($this->license_number) ? 'pending' : 'accepted',
            'is_payed' => $this->status->value == 'approved' ? true : false,
            'has_invoice' => !is_null($this->licenseInvoice),
            'invoice_id' => $this->licenseInvoice?->uuid,
            'license_cost' => $price,
        ];
    }
}