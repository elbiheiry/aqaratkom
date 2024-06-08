<?php

namespace Modules\AdLicense\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdLicense\Database\factories\CompanyBranchAdLicenseFactory;

class CompanyBranchAdLicense extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): CompanyBranchAdLicenseFactory
    {
        //return CompanyBranchAdLicenseFactory::new();
    }
}
