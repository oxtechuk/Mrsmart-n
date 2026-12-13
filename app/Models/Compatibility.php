<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compatibility extends Model
{
    protected $table = 'compatibilities';
    protected $fillable = ['item_id', 'car_model_id', 'year_id'];
    public $timestamps = false; // Usually compat table doesn't need timestamps but migration had them? Let's check.

    public function item()
    {
        return $this->belongsTo('App\Models\Item');
    }

    public function carModel()
    {
        return $this->belongsTo('App\Models\CarModel');
    }

    public function year()
    {
        return $this->belongsTo('App\Models\Year');
    }
}
