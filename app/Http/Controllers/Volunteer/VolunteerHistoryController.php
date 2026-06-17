<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodListing;

class VolunteerHistoryController extends Controller
{
    public function index(Request $request)
    {
        $volunteerId = auth()->id();

        // Fetch completed pickups
        $completedPickups = FoodListing::where('volunteer_id', $volunteerId)
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('volunteer.history', compact('completedPickups'));
    }
}