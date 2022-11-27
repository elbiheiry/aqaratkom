<?php

namespace Modules\Auction\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auction\Enums\BidRequestStatusEnum;
use Modules\Auth\Entities\User;

class BidRequest extends Model
{
    use HasFactory;

    protected $fillable = ['phone', 'name', 'amount', 'national_number', 'user_id', 'auction_id'];

    protected $casts = ['status' => BidRequestStatusEnum::class];

    
    protected static function newFactory()
    {
        return \Modules\Auction\Database\factories\BidRequestFactory::new();
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function auction(){
        return $this->belongsTo(Auction::class);
    }
}
