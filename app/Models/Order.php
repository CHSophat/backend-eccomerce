<?php

// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id','order_number','total_amount','status','payment_status'];

    public $timestamps = false; // Only created_at is tracked manually

    /** Relationship: Order belongs to User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Optional: Relationship to order items if you have an order_items table */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
