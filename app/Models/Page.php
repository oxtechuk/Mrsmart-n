<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'title_ar', 'slug', 'slug_ar', 'details', 'details_ar', 'pos', 'meta_keywords', 'meta_descriptions'];
    public $timestamps = false;

    public function getSlugAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() === 'ar') {
            return $this->attributes['slug_ar'] ?: $value;
        }
        return $value;
    }

    public function getTitleAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() === 'ar') {
            return $this->title_ar ?: $value;
        }
        return $value;
    }
}
