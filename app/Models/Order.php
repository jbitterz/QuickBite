<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'date',
        'restaurant_id',
        'rider_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // FIX: Add this relationship
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rider()
    {
        return $this->belongsTo(Rider::class);
    }
}
