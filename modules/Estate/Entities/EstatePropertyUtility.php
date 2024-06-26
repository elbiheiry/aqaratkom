<?php

namespace Modules\Estate\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstatePropertyUtility extends Model
{
    use HasFactory;

    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\Estate\Database\factories\EstatePropertyUtilityFactory::new();
    }
}
