<?php

namespace Modules\Auction\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auction\Enums\BidStatusEnum;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = ['phone','name','amount', 'national_number', 'total'];

    protected $casts = ['status' => BidStatusEnum::class];
    
    protected static function newFactory()
    {
        return \Modules\Auction\Database\factories\BidFactory::new();
    }

    /**
     * Get the user associated with the bid.
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the auction associated with the bid.
     */
    public function auction(){
        return $this->belongsTo(Auction::class);
    }
}
