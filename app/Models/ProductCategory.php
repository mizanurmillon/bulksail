<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = ['category_name','category_slug','status'];

    public function product_subcategories()
    {
        return $this->hasMany(ProductSubCategory::class, 'product_category_id');
    }
}

