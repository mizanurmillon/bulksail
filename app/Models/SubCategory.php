<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{

    protected $fillable = [
        'name',
        'rate_of_duty',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
