<?php

namespace Modules\Estate\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Ad\Entities\Ad;
use Modules\AdSettings\Entities\Age;
use Modules\AdSettings\Entities\Channels;
use Modules\AdSettings\Entities\District;
use Modules\AdSettings\Entities\PropertyFace;
use Modules\AdSettings\Entities\PropertyInstrumentPaper;
use Modules\AdSettings\Entities\PropertyUsages;
use Modules\AdSettings\Entities\PropertyUtility;
use Modules\AdSettings\Entities\Region;
use Modules\Auction\Entities\Auction;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Neighborhood\Entities\Neighborhood;

class Estate extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'area',
        'category_id',
        'city_id',
        'neighborhood_id',
        'age',
        'bedroom',
        'is_building',
        'is_furniture',
        'lat',
        'long',
        'address',
        'type',
        'geo_hash',
        'region_id',
        'authority_city_id',
        'district_id',
        'age_id',
        'property_face_id',
        'property_instrument_paper_id',
        'authority_response',
        'district',
        'street',
        'region_id',
        'authority_city_id',
        'age_id',
        'property_face_id',
        'property_instrument_paper_id',
        'authority_response',
        'rerBorders',
        'qr_code',
        'brokerage_license_number',
        'is_constrained',
        'is_pawned',
        'is_halted',
        'is_testment',
        'rer_constraints',
        'street_width',
        'district',
        // 'estatable_id',
        // 'estatable_type',
    ];

    public function city(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(City::class);
    }
    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function neighborhood(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }
    public function details(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateDetail::class);
    }
    public function media(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EstateMedia::class);
    }
    public function images()
    {
        return $this->hasMany(EstateMedia::class)->where('type', 'image');
    }
    public function video()
    {
        return $this->hasOne(EstateMedia::class)->where('type', 'video');
    }
    public function auction()
    {
        return $this->hasOne(Auction::class);
    }
    public function ad()
    {
        return $this->hasOne(Ad::class);
    }
    public function region()
    {
        return $this->belongsTo(Region::class);
    }
    public function age()
    {
        return $this->belongsTo(Age::class);
    }
    public function propertyFace()
    {
        return $this->belongsTo(PropertyFace::class);
    }
    public function propertyInstrumentPaper()
    {
        return $this->belongsTo(PropertyInstrumentPaper::class);
    }
    public function channels()
    {
        return $this->hasMany(Channels::class);
    }
    public function utilities()
    {
        return $this->hasMany(PropertyUtility::class);
    }
    public function usages()
    {
        return $this->hasMany(PropertyUsages::class);
    }
}
