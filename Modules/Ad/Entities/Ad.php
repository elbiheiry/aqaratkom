<?php

namespace Modules\Ad\Entities;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Ad\Enums\AdStatusEnum;
use Modules\Ad\Enums\AdTypeEnum;
use Modules\Auth\Entities\User;
use Modules\Estate\Entities\Estate;
use Illuminate\Support\Str;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'estate_id',
        'type',
        'status',
        'views',
        'price',
        'is_dependable',
        'accepted_at',
    ];
    protected $casts = [
        'status' => AdStatusEnum::class,
        'type'  => AdTypeEnum::class,
    ];
    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = \generate_uuid(Ad::class);
        });
    }


    public function estate(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    public function owner(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function views(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdView::class);
    }

    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedStatus(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => __('admin.approved_statuses')[$attributes['status']],
        );
    }
    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedAcceptedDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => $attributes['accepted_at']?->diffForHumans(),
        );
    }
    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function shareLink(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => route('share-ad', ['ad' => $attributes['uuid']]),
        );
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
    // protected static function newFactory()
    // {
    //     return \Modules\Ad\Database\factories\AdFactory::new();
    // }
}