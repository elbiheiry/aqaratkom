<?php

namespace Modules\Ad\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdView extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'ad_id'];

    protected static function newFactory()
    {
        return \Modules\Ad\Database\factories\AdViewFactory::new();
    }
}