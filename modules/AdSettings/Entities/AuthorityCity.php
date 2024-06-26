<?php

namespace Modules\AdSettings\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuthorityCity extends Model
{
    use HasFactory;

    protected $fillable = [];
    protected $table = 'authority_cities';
}