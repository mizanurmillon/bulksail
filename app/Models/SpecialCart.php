<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialCart extends Model
{
    protected $table = 'special_carts';

    protected $fillable = [
        'special_order_id',
        'quantity',
        'price',
    ];
    public function special_orders()
    {
        return $this->belongsTo(SpecialOrder::class);
    }

    public function special_cart_items()
    {
        return $this->hasMany(SpecialCartItem::class);
    }


    // product belongs to special cart
    // public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }

}
