<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function orderItems(){
        return $this->hasMany(OrderItems::class);
    }

    protected $fillable = [
        'order_date',
        'user_id',
        'order_status',
        'track',
        'comments',
        'shipper',
        'shipping_price',
        'total_price',
        'payment_status',
        'provider'
    ];

    protected $attributes = [
        'comments' => '',
    ];
}
