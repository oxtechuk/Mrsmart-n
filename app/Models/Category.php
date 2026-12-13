<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'name_ar', 'slug', 'slug_ar', 'photo', 'status', 'is_feature', 'meta_keywords', 'meta_descriptions', 'serial'];
    public $timestamps = false;

    public function getNameAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() == 'ar') {
            return $this->name_ar ?: $value;
        }
        return $value;
    }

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

    public function subcategory()
    {
        return $this->hasMany('App\Models\Subcategory');
    }

}
