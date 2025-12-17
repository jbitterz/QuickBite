<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'address',
        'owner_id',
    ];

    // A Restaurant belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
