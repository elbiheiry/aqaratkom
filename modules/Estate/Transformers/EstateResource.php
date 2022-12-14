<?php

namespace Modules\Estate\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class EstateResource extends JsonResource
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
            'area'      => $this->area,
            'title'     => $this->title,
            'address'   => $this->address,
            'category'  => $this->category->name,
            'city'      => $this->city->name,
            'lat'       => (string)$this->lat,
            'long'      => (string)$this->long,
            'media'     => EstateMediaResource::collection($this->media),
        ];
    }
}
