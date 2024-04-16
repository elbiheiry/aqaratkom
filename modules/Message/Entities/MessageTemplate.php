<?php

namespace Modules\Message\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MessageTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'content'
    ];

    // protected static function newFactory()
    // {
    //     return \Modules\Message\Database\factories\MessageTemplateFactory::new();
    // }
}
