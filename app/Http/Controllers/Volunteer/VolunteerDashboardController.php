<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodListing;

class VolunteerDashboardController extends Controller
{
    public function index()
    {
        $volunteer = auth()->user();

        // Agar volunteer ke latitude/longitude nahi hain
        if (!$volunteer->latitude || !$volunteer->longitude) {
            $foodListings = FoodListing::where('status', 'available')
                ->orderBy('expires_at', 'asc') // nearest expiry first
                ->get();
        } else {
            // Haversine formula for distance in KM
            $foodListings = FoodListing::selectRaw("
                *, 
                ( 6371 * acos(
                    cos(radians(?)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) * sin(radians(latitude))
                )) AS distance
            ", [$volunteer->latitude, $volunteer->longitude, $volunteer->latitude])
            ->where('status', 'available')
            ->orderBy('distance') // nearest first
            ->get();
        }

        return view('volunteer.dashboard', compact('foodListings', 'volunteer'));
    }
}