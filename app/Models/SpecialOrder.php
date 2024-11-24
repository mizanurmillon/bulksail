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


    public function special_carts()
    {
        return $this->hasMany(SpecialCart::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function location()
    {
        return $this->belongsTo(Locations::class);
    }
}
