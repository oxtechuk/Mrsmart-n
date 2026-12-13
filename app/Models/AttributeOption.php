<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeOption extends Model
{
  protected $fillable = ['attribute_id', 'name', 'name_ar', 'keyword', 'price', 'stock', 'color', 'image'];

    public function attribute()
    {
        return $this->belongsTo('App\Models\Attribute')->withDefault();
    }

    public function getNameAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() == 'ar') {
            return $this->name_ar ?: $value;
        }
        return $value;
    }

    public $timestamps = false;

}
