<?php

namespace Modules\Subscription\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'type', 'description'];

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }
}
