<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'title_ar', 'slug', 'slug_ar', 'details', 'photo', 'category_id', 'tags', 'meta_keywords', 'meta_descriptions'];

    public function getSlugAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() === 'ar') {
            return $this->attributes['slug_ar'] ?: $value;
        }
        return $value;
    }
    public function category()
    {
    	return $this->belongsTo('App\Models\Bcategory')->withDefault();
    }
}
