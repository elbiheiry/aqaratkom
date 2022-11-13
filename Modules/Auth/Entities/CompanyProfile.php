<?php

namespace Modules\Auth\Entities;

use Modules\Auth\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'description',
        'lat',
        'long',
        'whatsapp_number',
        'commercial_register_number'
    ];

    /**
     * Get the user that owns the company profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
