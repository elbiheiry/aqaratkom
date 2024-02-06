<?php

namespace Modules\Ad\Transformers;

use App\Helpers\Geohash;
use Illuminate\Http\Resources\Json\JsonResource;

class AdClusterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $coordinate =  Geohash::decode($this->cluster_id);
        return [
            'count' => $this->count,
            'lat' => $coordinate['lat'],
            'lng' => $coordinate['lon'],
        ];
    }
}
