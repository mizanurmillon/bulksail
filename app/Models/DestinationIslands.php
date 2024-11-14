<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationIslands extends Model
{
    protected $fillable = [
        'island',
        'island_code',
        'delivery_rate'
    ];
}
