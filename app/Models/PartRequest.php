<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'city', 'category_id',
        'brand_id', 'car_model_id', 'year_id', 'vin',
        'part_name', 'description', 'quantity', 'image', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function brand() {
        return $this->belongsTo(Brand::class);
    }

    public function carModel() {
        return $this->belongsTo(CarModel::class);
    }

    public function year() {
        return $this->belongsTo(Year::class);
    }
}
