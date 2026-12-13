<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name', 'price', 'status', 'type', 'delivery_partner_id'];
    public $timestamps = false;

    public function deliveryPartner()
    {
        return $this->belongsTo(DeliveryPartner::class)->withDefault();
    }
}
