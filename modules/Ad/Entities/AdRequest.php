<?php

namespace Modules\Ad\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;

class AdRequest extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'category_id', 'city_id', 'units_number', 'notes'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
}
