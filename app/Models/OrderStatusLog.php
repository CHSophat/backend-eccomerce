<?php

// app/Models/OrderStatusLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusLog extends Model
{
    protected $table = 'order_status_logs';

    protected $fillable = [
        'order_id',
        'status',
        'changed_at'
    ];

    public $timestamps = false;


    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
