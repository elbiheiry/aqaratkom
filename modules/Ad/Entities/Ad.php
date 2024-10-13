<?php

namespace Modules\Ad\Entities;

use App\Models\AdView;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Modules\Ad\Enums\AdStatusEnum;
use Modules\Ad\Enums\AdTypeEnum;
use Modules\Auth\Entities\User;
use Modules\Estate\Entities\Estate;
use Illuminate\Support\Str;

use Modules\Package\Enums\PackageFeatureTypeEnum;

use Modules\Ad\Enums\AdAdvertiser;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Spatie\Sitemap\Contracts\Sitemapable;

use Spatie\Sitemap\Tags\Url;

class Ad extends Model implements Sitemapable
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
        'accepted_at',
        'owner_name',
        'owner_phone',
        'is_featured',
        'featured_at',
        'featured_expires_at',
        'payment_type',
        'furniture_type',
        'rent_type',
        'usage',
        'owner_relation'
    ];
    protected $casts = [
        'status' => AdStatusEnum::class,
        'type' => AdTypeEnum::class,
        'accepted_at' => 'immutable_datetime',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = Str::ulid()->__toString();
        });
    }

    public function estate(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Estate::class);
    }

    public function owner(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function visits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdVisit::class);
    }

    public function reports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdReport::class);
    }

    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedStatus(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.approved_statuses')[$attributes['status']],
        );
    }

    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedPaymentType(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.payment_type')[$attributes['payment_type']],
        );
    }
    /**
     * Get the icon url.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function formattedFurnitureType(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.furniture_type')[$attributes['furniture_type']],
        );
    }
    protected function formattedRentType(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.rent_type')[$attributes['rent_type']],
        );
    }
    protected function formattedUsage(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.usage')[$attributes['usage']],
        );
    }
    protected function formattedOwnerRelation(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => __('admin.owner_relation')[$attributes['owner_relation']],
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
            get: function ($value, $attributes) {
                $formattedDate = null;
                if (!\is_null($attributes['accepted_at'])) {
                    $formattedDate = \str_replace('منذ', '', Carbon::parse($attributes['accepted_at'])->diffForHumans());
                    $numbers = ["1", "2", "3", "4", "5", "6", "7", "8", "9"];
                    foreach ($numbers as $number) {
                        $formattedDate = \str_replace($number, \get_arabic_number($number), $formattedDate);
                    }
                }
                return $formattedDate;
            },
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
            get: fn($value, $attributes) => route('front.aqar.show', ['ad' => $attributes['uuid']]),
            // get: fn ($value, $attributes) => "https://m.aqaratikom.com/#/adDetails_page/" . $attributes['uuid'],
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
        return $query->when(strlen($status), function ($builder) use ($status) {
            $builder->where('status', $status);
        });
    }
    public function toSitemapTag(): \Spatie\Sitemap\Tags\Url|array|string
    {
        return route('front.aqar.show', ['ad' => $this->uuid]);
    }

    public function adViews()
    {
        return $this->hasMany(AdView::class);
    }
    public function scopeOwner(Builder $builder, int $userID)
    {
        return $builder->where('user_id', $userID);
    }
    public function isFavorite()
    {
        if (auth('sanctum')->check()) {

            return auth('sanctum')->user()->favoriteAds->where('id', $this->id)->first();
        }

        return false;
    }
}
