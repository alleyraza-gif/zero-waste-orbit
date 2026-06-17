<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\FoodListing;   // ✅ IMPORTANT ADD THIS

class User extends Authenticatable
{
    public function notifications()
{
    return $this->hasMany(\App\Models\Notification::class);
}
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | Role Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDonor()
    {
        return $this->role === 'donor';
    }

    public function isVolunteer()
    {
        return $this->role === 'volunteer';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationship: User -> Food Listings
    |--------------------------------------------------------------------------
    */

    public function foodListings()
    {
        return $this->hasMany(FoodListing::class);
    }
    public function completedListings()
{
    return $this->hasMany(\App\Models\FoodListing::class, 'assigned_volunteer_id')
                ->where('status', 'completed');
}
public function ratings()
{
    return $this->hasMany(Rating::class, 'volunteer_id');
}
}