<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FoodListing;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Admin Dashboard
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        // =========================
        // SYSTEM STATS
        // =========================
        $stats = [
            'total_users'   => User::count(),
            'donors'        => User::where('role', 'donor')->count(),
            'volunteers'    => User::where('role', 'volunteer')->count(),
            'food_listings' => FoodListing::count(),

            'pending'   => FoodListing::where('status', 'pending')->count(),
            'approved'  => FoodListing::where('status', 'approved')->count(),
            'assigned'  => FoodListing::where('status', 'assigned')->count(),
            'completed' => FoodListing::where('status', 'completed')->count(),
            'rejected'  => FoodListing::where('status', 'rejected')->count(),
        ];

        // =========================
        // RECENT ACTIVITY
        // =========================
        $recentFoods = FoodListing::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Dashboard ko charts ki zarurat nahi
        return view('admin.dashboard', compact(
            'stats',
            'recentFoods'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. System Overview (Analytics Page)
    |--------------------------------------------------------------------------
    */
    public function systemOverview()
    {
        // =========================
        // SUMMARY STATS
        // =========================
        $summary = [
            'total_users'   => User::count(),
            'admins'        => User::where('role', 'admin')->count(),
            'donors'        => User::where('role', 'donor')->count(),
            'volunteers'    => User::where('role', 'volunteer')->count(),
            'food_listings' => FoodListing::count(),
            'pending'       => FoodListing::where('status', 'pending')->count(),
            'approved'      => FoodListing::where('status', 'approved')->count(),
            'assigned'      => FoodListing::where('status', 'assigned')->count(),
            'completed'     => FoodListing::where('status', 'completed')->count(),
            'accept'      => FoodListing::where('status', 'accepted')->count(),
        ];

        // =========================
        // LAST 7 DAYS FOOD LISTINGS (Line Chart)
        // =========================
        $foodChart = FoodListing::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // =========================
        // ROLE DISTRIBUTION (Pie Chart)
        // =========================
        $roleChart = [
            'admins'     => $summary['admins'],
            'donors'     => $summary['donors'],
            'volunteers' => $summary['volunteers'],
        ];

        return view('admin.system-overview', compact(
            'summary',
            'foodChart',
            'roleChart'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Users Management
    |--------------------------------------------------------------------------
    */
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | 4. View Single User Profile
    |--------------------------------------------------------------------------
    */
    public function showUser($id)
    {
        $user = User::withCount('foodListings')->findOrFail($id);
        return view('admin.user-show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | 5. Food Listings Management
    |--------------------------------------------------------------------------
    */
    public function manageFood(Request $request)
    {
        $query = FoodListing::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $all_foods = $query->paginate(10);

        return view('admin.manage-food', compact('all_foods'));
    }

    /*
    |--------------------------------------------------------------------------
    | 6. Approve Food
    |--------------------------------------------------------------------------
    */
    public function approveFood($id)
{
    $food = FoodListing::findOrFail($id);

    $food->update([
        'status' => 'approved'
    ]);

    return back()->with('success', 'Food Approved Successfully');
}

    /*
    |--------------------------------------------------------------------------
    | 7. Reject Food
    |--------------------------------------------------------------------------
    */
    public function rejectFood($id)
    {
        $food = FoodListing::findOrFail($id);
        $food->update(['status' => 'Accepted']);

        return back()->with('success', 'Food accepted Successfully');
    }
}