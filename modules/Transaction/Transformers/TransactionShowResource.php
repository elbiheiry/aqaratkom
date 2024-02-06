<?php

namespace Modules\Transaction\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionShowResource extends JsonResource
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
            'id'                      => $this->uuid,
            'status'                    => __('admin.payment_statuses')[$this->status],
            'unformatted_status'        => $this->status,
            'amount'                    => $this->amount,
            'invoice_id'                => $this->transaction_id,
            'payment_id'                => $this->response_data['paymentId'] ?? "",
            'subtotal_before_discount'  => $this->subtotal_before_discount,
            'subtotal_after _discount'   => $this->subtotal_after_discount,
            'vat'                       => $this->vat,
            'coupon_discount'           => $this->coupon_discount,
            'created_at'                => $this->created_at,
            'amount'                    => $this->amount,
            'service'                   => __('admin.payment_service_types')[$this->service_type->value] . " " . $this->paid_package?->title,
            'payment_method'              => __('admin.my_fatoorah_payment_methods')[$this->payment_method],
            'package'                   => $this->paid_package?->title,
        ];
    }
}