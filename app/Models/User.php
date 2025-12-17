<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'phone',    // optional if you store in User
        'address',  // optional if you store in User
        'name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Role-based relationships
    public function customer()
    {
        return $this->hasOne(Customer::class, 'user_id');
    }
    
    public function restaurant()
    {
        return $this->hasOne(Restaurant::class, 'owner_id');
    }
    
    public function rider()
    {
        return $this->hasOne(Rider::class, 'user_id');
    }
    
        public function menuItems()
    {
        return $this->hasMany(MenuItem::class, 'restaurant_id');
    }

}
