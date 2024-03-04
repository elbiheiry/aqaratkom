<?php

namespace Modules\AdSettings\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PropertyInstrumentPaper extends Model
{
    use HasFactory;

    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\AdSettings\Database\factories\PropertyInstrumentPaperFactory::new();
    }
}
