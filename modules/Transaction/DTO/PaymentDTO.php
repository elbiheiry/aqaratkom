<?php

namespace Modules\Transaction\DTO;

use Illuminate\Database\Eloquent\Model;
use Modules\Transaction\Enums\PaymentTypeEnum;

class PaymentDTO
{
    public function __construct(
        public string $customerName,
        public string $customerPhone,
        public string $amount,
        public PaymentTypeEnum $paymentType,
        public int $paymentMethodId,
        public Model $model,
    ) {
    }
}
