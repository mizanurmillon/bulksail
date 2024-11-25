<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSubCategory extends Model
{
    protected $fillable = [
        'product_category_id',
        'sub_category_name',
        'sub_category_slug',
        'status',
    ];
    public function product_category()
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
