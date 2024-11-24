<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialCartItem extends Model
{
    protected $fillable = [
        'special_cart_id',
        'product_id',
        'value',
    ];

    public function specialCart()
    {
        return $this->belongsTo(SpecialCart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected $casts = [
        'value' => 'array',
    ];


}
