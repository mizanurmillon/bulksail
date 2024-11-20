<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialOrder extends Model
{
    protected $fillable = [
        'location_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'category_id',
        'quantity',
        'description',
        'additional_instructions',
        'image_url',
        'status',
    ];
}
