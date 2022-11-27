<?php

namespace Modules\Auction\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Estate\Entities\Estate;
use Illuminate\Support\Str;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = ['initial_price', 'top_price', 'estate_id', 'end_at'];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    /**
     * Scope a query to only include closed auctions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return void
     */
    public function scopeClosed($query)
    {
        $query->where('is_closed', 1);
    }

    protected static function newFactory()
    {
        return \Modules\Auction\Database\factories\AuctionFactory::new();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }

    public function estate()
    {
        return $this->belongsTo(Estate::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function bidRequests()
    {
        return $this->hasMany(BidRequest::class);
    }
}
