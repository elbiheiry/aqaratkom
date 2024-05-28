<?php

namespace Modules\EstateRequest\Dto;

use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Auth\Entities\User;
use Modules\EstateRequest\Http\Requests\StoreEstateRequestRequest;
use Illuminate\Support\Str;

class EstateRequestStoreDto
{

    public function __construct(
        private StoreEstateRequestRequest $request,
        private User|Authenticatable $user
    ) {
    }
    public function toArray()
    {
        return \array_merge($this->request->validated(), [
            'uuid' => Str::ulid(),
            'user_id' => $this->user->id,
            'phone' => $this->user->phone,
            'status' => 'pending',
        ]);
    }
    public function getCoupon()
    {
        return $this->request->coupon;
    }
    public function getPaymentMethod()
    {
        return $this->request->payment_method ?? 2;
    }
}