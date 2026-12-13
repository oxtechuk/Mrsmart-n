<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name', 'slug', 'slug_ar', 'photo', 'status', 'is_popular'];
    public $timestamps = false;

    public function getSlugAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() === 'ar') {
            return $this->attributes['slug_ar'] ?: $value;
        }
        return $value;
    }

    public function items()
    {
        return $this->hasMany('App\Models\Item');
    }

    public function car_models()
    {
        return $this->hasMany('App\Models\CarModel');
    }

}
