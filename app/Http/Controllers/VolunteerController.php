<?php

namespace App\Http\Controllers;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VolunteerController extends Controller
{
    /*
    |-------------------------------------------------------------------------- 
    | Volunteer Dashboard
    |-------------------------------------------------------------------------- 
    */
    public function dashboard()
    {
        
        $volunteerId = Auth::id();

        // ============================
        // 1️⃣ Auto Expire Listings
        // ============================
       /*
FoodListing::whereIn('status', ['approved', 'assigned'])
    ->whereNotNull('expires_at')
    ->where('expires_at', '<', now('Asia/Karachi'))
    ->update([
        'status' => 'expired'
    ]);
*/

            // ============================
        // 2️⃣ Available Listings
        // ============================
        $availableFoods = FoodListing::with('user')
            ->where('status', 'approved')
            ->latest()
            ->get();

        // ============================
        // ✅ STEP 15 Distance Calculation
        // ============================
        $volunteer = Auth::user();

        if ($volunteer->latitude && $volunteer->longitude) {

            $availableFoods = $availableFoods->map(function ($food) use ($volunteer) {

                if ($food->latitude && $food->longitude) {

                    $distance = 6371 * acos(
                        cos(deg2rad($volunteer->latitude)) *
                        cos(deg2rad($food->latitude)) *
                        cos(deg2rad($food->longitude) - deg2rad($volunteer->longitude)) +
                        sin(deg2rad($volunteer->latitude)) *
                        sin(deg2rad($food->latitude))
                    );

                    $food->distance = round($distance, 2);
                } else {
                    $food->distance = null;
                }

                return $food;

            })->sortBy('distance')->values();
        }


        // ============================
        // 🚨 Urgent Pickups (Expiring Soon)
        // ============================
        $urgentFoods = FoodListing::where('status', 'approved')

        // ✅ USE available_to
        ->where('available_to', '>', now())

        ->where('available_to', '<=', now()->addMinutes(60))

        ->latest()
        ->get();

        // ============================
        // 3️⃣ My Active Pickups
        // ============================
        $activePickups = FoodListing::where(function ($query) use ($volunteerId) {

        $query->where('assigned_volunteer_id', $volunteerId)
              ->where('status', 'assigned');

    })

    // ✅ ONLY NON EXPIRED
    ->where('available_to', '>', now())

    ->latest()

    ->get();

    // ✅ FORCE REFRESH ACTIVE PICKUPS
    $activePickups = FoodListing::where('assigned_volunteer_id', Auth::id())
        ->where('status', 'assigned')
        ->get();
    
        
        // ============================
// STEP 17 Multi Pickup Route
// ============================
$routeUrl = null;

if ($activePickups->count() > 0) {

    $locations = $activePickups->filter(function ($food) {
        return $food->latitude && $food->longitude;
    })->map(function ($food) {
        return $food->latitude . ',' . $food->longitude;
    })->values();

    if ($locations->count() > 0) {

        $origin = $locations->first();
        $destination = $locations->last();

        $waypoints = $locations->slice(1, -1)->implode('|');

        $routeUrl = "https://www.google.com/maps/dir/?api=1"
            . "&origin={$origin}"
            . "&destination={$destination}"
            . ($waypoints ? "&waypoints={$waypoints}" : '');
    }
}
        // ============================
        // 4️⃣ Completed Deliveries
        // ============================
        $completedPickups = FoodListing::where('assigned_volunteer_id', $volunteerId)
            ->where('status', 'completed')
            ->latest()
            ->get();

        // ============================
        // 5️⃣ Performance Statistics
        // ============================
        $totalCompleted = $completedPickups->count();
        $totalActive = $activePickups->count();
        $totalAssigned = FoodListing::where('assigned_volunteer_id', $volunteerId)->count();

        $completionRate = $totalAssigned > 0
            ? round(($totalCompleted / $totalAssigned) * 100, 2)
            : 0;

        $averageCompletionTime = $completedPickups->count() > 0
            ? round($completedPickups->avg(function ($item) {
                return ($item->assigned_at && $item->completed_at)
                    ? $item->assigned_at->diffInMinutes($item->completed_at)
                    : 0;
            }))
            : 0;

        $thisMonthDeliveries = $completedPickups->where('completed_at', '>=', now()->startOfMonth())->count();

        $stats = [

    // ✅ AVAILABLE
    'available' => FoodListing::where('status', 'approved')
        ->where('available_to', '>', now())
        ->count(),

    // ✅ ACTIVE
        'active' => $activePickups->count(),
        'active' => $totalActive,
        // ✅ COMPLETED
        'completed' => $totalCompleted,

        // ✅ TOTAL
        'total_deliveries' => $totalCompleted + $activePickups->count(),

        // ✅ RATE
        'completion_rate' => $completionRate,

        // ✅ AVG TIME
        'avg_time' => $averageCompletionTime,

        // ✅ MONTHLY
        'monthly' => $thisMonthDeliveries
    ];

        // =============================
        // 6️⃣ Volunteer Impact Score
        // =============================
        $impactScore = ($totalCompleted * 10) * ($completionRate / 100) - ($averageCompletionTime / 10);
        $impactScore = max(round($impactScore), 0);

        // =============================
        // 7️⃣ Achievement Badge System
        // =============================
        if ($impactScore >= 90) {
            $badge = ['title' => 'Legend', 'icon' => '🏆'];
        } elseif ($impactScore >= 70) {
            $badge = ['title' => 'Star', 'icon' => '🌟'];
        } elseif ($impactScore >= 50) {
            $badge = ['title' => 'Achiever', 'icon' => '🎖️'];
        } elseif ($impactScore >= 30) {
            $badge = ['title' => 'Gold Volunteer', 'icon' => '🥇'];
        } elseif ($impactScore >= 15) {
            $badge = ['title' => 'Silver Volunteer', 'icon' => '🥈'];
        } elseif ($impactScore >= 5) {
            $badge = ['title' => 'Bronze Volunteer', 'icon' => '🥉'];
        } else {
            $badge = ['title' => 'New Volunteer', 'icon' => '🎖️'];
        }

        // =============================
        // 8️⃣ Leaderboard
        // =============================
        $leaderboard = User::where('role', 'volunteer')
            ->withCount([
                'completedListings as completed_count' => function ($q) {
                    $q->where('status', 'completed');
                }
            ])
            ->orderByDesc('completed_count')
            ->take(5)
            ->get();

        // =============================
        // 9️⃣ Return Dashboard View
        // =============================
        return view('volunteer.dashboard', compact(
    'availableFoods',
    'activePickups',
    'completedPickups',
    'stats',
    'leaderboard',
    'urgentFoods',
    'badge',
    'impactScore',
    'routeUrl'
));
    }

    public function acceptPickup($id)
{
    $food = FoodListing::where('status', 'approved')
        ->where('id', $id)
        ->firstOrFail();

    // ✅ BLOCK EXPIRED FOOD
    if (
    $food->expires_at &&
        now('Asia/Karachi')->greaterThan(\Carbon\Carbon::parse($food->expires_at, 'Asia/Karachi'))
    ) {
        return back()->with(
            'error',
            'This food listing has expired.'
        );
    }

    $pickupOtp = rand(100000, 999999);

    $food->update([
        'status' => 'assigned',
        'accepted_at' => now(),
        'assigned_volunteer_id' => Auth::id(),
        'assigned_at' => Carbon::now(),

        // ✅ OTP
        'pickup_otp' => $pickupOtp,
        'otp_verified_at' => null
    ]);
    // ✅ CREATE NOTIFICATION
Notification::create([

    'user_id' => $food->user_id,

    'title' => 'Food Pickup Accepted',

    'message' =>
        auth()->user()->name .
        ' accepted your food pickup request.',

    'is_read' => false
]);
    return back()->with(
        'success',
        'Pickup Accepted Successfully'
    );
}

// ============================
// VERIFY PICKUP OTP
// ============================
public function verifyPickupOtp(Request $request, $id)
{
    $request->validate([
        'pickup_otp' => 'required|digits:6'
    ]);

    $food = FoodListing::where('assigned_volunteer_id', Auth::id())
        ->where('status', 'assigned')
        ->where('id', $id)
        ->firstOrFail();

    // ✅ WRONG OTP
    if ($food->pickup_otp != $request->pickup_otp) {

        return back()->with(
            'error',
            'Invalid OTP. Please ask donor for correct OTP.'
        );
    }

    // ✅ VERIFY OTP
    $food->update([
        'otp_verified_at' => now()
    ]);

    // ✅ NOTIFICATION
    Notification::create([

        'user_id' => $food->user_id,

        'title' => 'OTP Verified',

        'message' =>
            auth()->user()->name .
            ' verified the pickup OTP successfully.',

        'is_read' => false
    ]);

    return back()->with(
        'success',
        'OTP verified successfully!'
    );
}


    

    public function markCompleted($id)
    {
        $food = FoodListing::where('assigned_volunteer_id', Auth::id())
            ->where('status', 'assigned')
            ->where('id', $id)
            ->firstOrFail();
    // ✅ BLOCK WITHOUT OTP
if (!$food->otp_verified_at) {

    return back()->with(
        'error',
        'Please verify pickup OTP first.'
    );
}

        $food->update([
            'status' => 'completed',
            'completed_at' => Carbon::now()
        ]);
    // ✅ COMPLETED NOTIFICATION
Notification::create([

    'user_id' => $food->user_id,

    'title' => 'Pickup Completed',

    'message' =>
        auth()->user()->name .
        ' marked your food donation as completed.',

    'is_read' => false
]);
        return back()->with('success', 'Delivery Marked as Completed');
    }
}