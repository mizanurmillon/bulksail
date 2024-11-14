<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreightCharge extends Model
{
    protected $fillable = [
        'destination',
        'size_category',
        'charge',
    ];
}
