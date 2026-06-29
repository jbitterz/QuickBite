<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's convention)
    protected $table = 'menu_items';

    // Fillable fields for mass assignment
    protected $fillable = [
        'restaurant_id',
        'name',
        'category',
        'price',
        'description',
        'image',
    ];

    // Casts for automatic data type conversion
    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationship: MenuItem belongs to a Restaurant (User)
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }
}
