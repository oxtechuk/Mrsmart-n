<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = ['name', 'name_ar', 'slug', 'slug_ar', 'category_id', 'status'];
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


    public function category()
    {
        return $this->belongsTo('App\Models\Category')->withDefault();
    }

    public function childcategory()
    {
        return $this->hasMany('App\Models\ChieldCategory')->where('status', 1);
    }

    public function items()
    {
        return $this->hasMany('App\Models\Item')->where('status', 1);
    }

}
