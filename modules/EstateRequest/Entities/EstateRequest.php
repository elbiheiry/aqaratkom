<?php

namespace Modules\EstateRequest\Entities;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auth\Entities\User;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\EstateRequest\Database\factories\EstateRequestFactory;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;

class EstateRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'nationality_id',
        'birth_date',
        'type',
        'description',
        'category_id',
        'city_id',
        'price',
        'area',
        'payment_status',
        'is_paid_request',
        'status',
        'uuid'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function scopeUserFilter(Builder $query, ?int $userID = null)
    {
        return $query->when($userID, function ($query, $userID) {
            return $query->where('user_id', $userID);
        });
    }
    public function scopeStatusFilter(Builder $query, ?string $status = null)
    {
        return $query->when($status, function ($query, $status) {
            return $query->where('status', $status);
        });
    }
    public function scopePaymentStatusFilter(Builder $query, ?string $payment_status = null)
    {
        return $query->when($payment_status, function ($query, $payment_status) {
            return $query->where('payment_status', $payment_status);
        });
    }
    public function scopeTypeFilter(Builder $query, ?string $type = null)
    {
        return $query->when($type, function ($query, $type) {
            return $query->where('type', $type);
        });
    }
    public function scopeCategoryFilter(Builder $query, ?int $category_id = null)
    {
        return $query->when($category_id, function ($query, $category_id) {
            return $query->where('category_id', $category_id);
        });
    }
    public function scopeCityFilter(Builder $query, ?int $city_id = null)
    {
        return $query->when($city_id, function ($query, $city_id) {
            return $query->where('city_id', $city_id);
        });
    }
    public function scopeRequestTypeFilter(Builder $builder, ?int $type = null)
    {
        return $builder->when(!\is_null($type), function ($builder, $type) {
            return $builder->where('is_paid_request', $type);
        });
    }
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function requestInvoice()
    {
        return $this->hasOne(Transaction::class, 'transactionable_id')
            ->where('service_type', PaymentTypeEnum::EstateRequest);
    }
}