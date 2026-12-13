<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubChildCategory extends Model
{
    protected $fillable = ['name', 'name_ar', 'slug', 'slug_ar', 'status', 'category_id', 'subcategory_id', 'childcategory_id'];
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
    public function subcategory()
    {
        return $this->belongsTo('App\Models\Subcategory')->withDefault();
    }
    public function childcategory()
    {
        return $this->belongsTo('App\Models\ChieldCategory', 'childcategory_id')->withDefault();
    }
    public function grandchildcategory()
    {
        return $this->hasMany('App\Models\GrandChildCategory', 'subchildcategory_id')->where('status', 1);
    }

    public function items()
    {
        return $this->hasMany('App\Models\Item', 'subchildcategory_id')->where('status', 1);
    }
}
