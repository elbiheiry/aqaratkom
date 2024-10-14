<?php

namespace Modules\City\Entities;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Estate\Entities\Estate;
use Modules\Neighborhood\Entities\Neighborhood;
use \Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class City extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'lat', 'long', 'is_featured', 'cover'];

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->select(['id', 'name', 'lat', 'long'])->where('id', $value)->firstOrFail();
    }
    /**
     * Undocumented function
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function neighborhoods(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Neighborhood::class);
    }
    public function estates(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Estate::class);
    }
    public function scopeFeaturedFilter(Builder $query)
    {
        return $query->where('is_featured', true);
    }
    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedCover(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => $attributes['cover'] ? Storage::disk('cities')->url($attributes['cover']) : '',
        );
    }
}
