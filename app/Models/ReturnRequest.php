<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'item_id',
        'variation',
        'quantity',
        'reason',
        'admin_feedback',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User')->withDefault();
    }

    public function order()
    {
        return $this->belongsTo('App\Models\Order')->withDefault();
    }

    public function item()
    {
        return $this->belongsTo('App\Models\Item')->withDefault();
    }
}
