<?php 

namespace Modules\Transaction\DTO;

use Modules\Transaction\Enums\PaymentEnum;

class PaymentDTO {
    public function __construct(
        public string $customer_name,
        public string $customer_phone,
        public string $amount,
        public PaymentEnum $payment_type,
    )
    {
        
    }
}