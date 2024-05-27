<?php

namespace Modules\EstateRequest\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class EstateRequestShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->uuid,
            'full_name' => $this->full_name,
            'nationality_id' => $this->nationality_id,
            'birth_date' => $this->birth_date,
            'type' => $this->type,
            'formatted_type' => __('admin.estate_request_type')[$this->type],
            'description' => $this->description,
            'category' => $this->category?->name,
            'category_id' => $this->category_id,
            'city' => $this->city?->name,
            'city_id' => $this->category_id,
            'price' => $this->price,
            'formatted_price' => __('admin.estate_request')[$this->price],
            'area' => $this->area,
            'payment_status' => $this->payment_status,
            'is_paid_request' => $this->is_paid_request,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'invoice' => $this->is_paid_request ? new EstateRequestInvoiceResource($this->requestInvoice) : null
        ];
    }
}
