<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{

    protected $fillable = [
        'category_id',
        'name',
        'rate_of_duty',
        'type',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
