<?php

namespace Modules\AdLicense\Entities;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Enums\AdAdvertiser;
use Modules\Ad\Enums\AdStatusEnum;
use Modules\Ad\Enums\AdTypeEnum;
use Modules\Auth\Entities\User;
use Modules\Estate\Entities\Estate;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;

class AdLicense extends Ad
{
    use HasFactory;
    protected $table = "ads";
    protected static function booted()
    {
        static::addGlobalScope('license', function (Builder $builder) {
            $builder->where('is_license_request', true);
        });
    }

    public function licenseInvoice()
    {
        return $this->hasOne(Transaction::class, 'transactionable_id')
            ->where('service_type', PaymentTypeEnum::AdvertisingLicense);
    }
    public function getGoogleMapLinkAttribute()
    {
        return "https://www.google.com/maps/search/?api=1&query=" . $this->estate->lat . "," . $this->estate->long;
    }
}