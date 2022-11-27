<?php

namespace Modules\Ad\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdVisit extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email'];

    protected static function newFactory()
    {
        return \Modules\Ad\Database\factories\AdVisitFactory::new();
    }
}