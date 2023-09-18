<?php

namespace Modules\Package\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdFeaturePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'days',
        'price',
    ];
}
