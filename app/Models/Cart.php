<?php

// app/Models/Cart.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id','session_id'];

    public $timestamps = false; // Only created_at is tracked manually

    /** Relationship: Cart belongs to User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Relationship: Cart has many items (if you add cart_items later) */
    public function items()
    {
        return $this->hasMany(CartItem::class); // optional if you create cart_items table
    }
}
