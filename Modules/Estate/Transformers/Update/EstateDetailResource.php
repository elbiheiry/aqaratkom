<?php

namespace Modules\Estate\Transformers\Update;

use Illuminate\Http\Resources\Json\JsonResource;

class EstateDetailResource extends JsonResource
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
            'title' => $this->attribute->name,
            'value' => (string)$this->attributeValue?->value ?? $this->value['value'],
            'attribute_type'  => $this->type,
            'value_type' => isset($this->value['value']) ? $this->value['value'] : 'number',
        ];
    }
}