<?php

namespace Modules\Transaction\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Subscription\Enums\SubscriptionStatusEnum;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'amount',
        'status',
        'service_type',
        'init_data',
        'response_data',
        'inquiry_data',
        'payment_method',
        'transaction_id',
        'uuid',
        'transactionable_id',
        'transactionable_type',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactionable()
    {
        return $this->morphTo();
    }
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
