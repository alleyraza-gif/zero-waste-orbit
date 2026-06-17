<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'food_listing_id',
        'volunteer_id',
        'rating',
        'comment'
    ];

    public function volunteer()
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }

    public function foodListing()
    {
        return $this->belongsTo(FoodListing::class);
    }
}