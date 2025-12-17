<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_type',
        'license_plate',
        'is_available',
    ];

    // A Rider belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Optional: Rider has many deliveries (Orders)
    public function deliveries()
    {
        return $this->hasMany(Order::class, 'rider_id');
    }
}
