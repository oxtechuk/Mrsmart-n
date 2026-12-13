<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingService extends Model
{
    protected $fillable = ['title', 'price', 'status', 'is_condition', 'minimum_price', 'delivery_partner_id'];
    public $timestamps = false;

    public function deliveryPartner()
    {
        return $this->belongsTo(DeliveryPartner::class)->withDefault();
    }
}
