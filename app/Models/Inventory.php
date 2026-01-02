<?php

// app/Models/Inventory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['product_id','quantity','low_stock_alert'];

    public $timestamps = false; // Only updated_at is tracked manually

    /** Relationship: Inventory belongs to Product */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
