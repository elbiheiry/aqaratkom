<?php

namespace Modules\Estate\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstateMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'url',
        'type',
        'storage_location',
        'estate_id',
    ];
    
}