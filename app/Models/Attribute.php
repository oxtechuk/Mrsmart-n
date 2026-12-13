<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $fillable = ['item_id', 'name', 'name_ar', 'keyword'];

    public $timestamps = false;

    public function options()
    {
        return $this->hasMany('App\Models\AttributeOption', 'attribute_id', 'id');
    }

    public function getNameAttribute($value)
    {
        if (!request()->is('admin/*') && \Illuminate\Support\Facades\App::getLocale() == 'ar') {
            return $this->name_ar ?: $value;
        }
        return $value;
    }




}
