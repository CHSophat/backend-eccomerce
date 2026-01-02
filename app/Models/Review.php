<?php

// app/Models/Review.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id','product_id','rating','comment','status'];

    public $timestamps = false; // Only created_at is tracked manually

    /** Relationship: Review belongs to User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Relationship: Review belongs to Product */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
