<?php

// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'sku',
        'status'
    ];

    /** Relationship: Product belongs to Category */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

