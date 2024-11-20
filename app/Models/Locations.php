<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{

    protected $fillable = [
        'location_name',
        'order_deadline',
        'pickup_day',
        'location_phone',
        'location_address',
    ];
}
