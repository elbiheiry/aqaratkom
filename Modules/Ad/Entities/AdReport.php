<?php

namespace Modules\Ad\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdReport extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'description'];

    protected static function newFactory()
    {
        return \Modules\Ad\Database\factories\AdReportFactory::new();
    }
}