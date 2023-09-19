<?php

namespace Modules\Package\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Package\Services\Api\OwnerPackageService;

class OwnerPackageResource extends JsonResource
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
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price,
            'months' => $this->months,
            'features' => OwnerPackageService::formatFeatures($this->features),
        ];
    }
}