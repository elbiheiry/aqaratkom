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
        'bedroom',
        'bathroom',
        'is_building',
        'lat',
        'long',
        'address',
        'geo_hash',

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

    public function ad()
    {
        return $this->hasOne(Ad::class);
    }
}
