<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodListing extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'food_name',
    'quantity',
    'address',
    'available_from',
    'available_to',
    'expires_at',
    'food_image',
    'status',
    'latitude',
    'longitude',
    'assigned_volunteer_id',
    'assigned_at',
    'completed_at',
    'pickup_otp',
    'otp_verified_at',
];
 protected $casts = [
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function volunteer()
{
    return $this->belongsTo(User::class, 'volunteer_id');
}
public function rating()
{
    return $this->hasOne(Rating::class);
}
}