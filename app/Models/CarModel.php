<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $fillable = ['brand_id', 'name', 'slug', 'status'];

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand')->withDefault();
    }

    public function compatibilities()
    {
        return $this->hasMany('App\Models\Compatibility');
    }
}
