<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreightCharge extends Model
{
    protected $fillable = [
        'usvi_charge', 'bvi_charge', 'st_maarten', 'size_category'
    ];
}
