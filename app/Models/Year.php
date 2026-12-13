<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Year extends Model
{
    protected $fillable = ['name'];
    public $timestamps = false; // or true if migration has them? Migration had timestamps, so I can leave defaults (true) or set false if I don't care. Safe to leave default.
}
