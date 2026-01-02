<?php

// app/Models/Address.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id','full_name','phone','address','city','country','postal_code'];

    /** Relationship: Address belongs to User */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
