<?php

namespace Modules\Transaction\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'id'                        => $this->uuid,
            'status'                    => __('admin.payment_statuses')[$this->status],
            'unformatted_status'        => $this->status,
            'payment_method'            => __('admin.my_fatoorah_payment_methods')[$this->payment_method],
            'amount'                    => $this->amount,
            'subtotal_before_discount'  => $this->subtotal_before_discount,
            'subtotal_after _discount'   => $this->subtotal_after_discount,
            'vat'                       => $this->vat,
            'coupon_discount'           => $this->coupon_discount,
            'unformatted_type'          => $this->service_type->value,
            'service'                   => __('admin.payment_service_types')[$this->service_type->value] . " " . $this->paid_package?->title,
            'created_at'                => $this->created_at,
        ];
    }
}
