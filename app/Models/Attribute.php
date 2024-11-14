<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Attribute extends Model
{
    protected $fillable = [
        'name',
    ];

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    // public function products()
    // {
    //     return $this->belongsToMany(Product::class, 'product_attributes', 'attribute_id', 'product_id');
    // }

    public function productAttributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function products()
    {
        return $this->hasManyThrough(Product::class, ProductAttributeValue::class);
    }
}
