<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FoodListing;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class DonorController extends Controller
{
    public function dashboard()
    {
        $foods = FoodListing::where('user_id', auth()->id())
            ->latest()
            ->paginate(6);

        // ✅ AUTO EXPIRE SYSTEM - only approved/assigned, based on expires_at
        /* foreach ($foods as $food) {
            if (
                $food->expires_at &&
                now('Asia/Karachi')->greaterThan(Carbon::parse($food->expires_at, 'Asia/Karachi')) &&
                in_array($food->status, ['approved', 'assigned'])
            ) {
                $food->status = 'expired';
                $food->save();
            }
        }*/

        $foodCollection = collect($foods->items());

        $total = $foods->total();
        $active = $foodCollection->where('status', 'approved')->count();
        $pending = $foodCollection->where('status', 'pending')->count();
        $completed = $foodCollection->where('status', 'completed')->count();

        $expired = $foodCollection->filter(function ($food) {
            return $food->status === 'expired'
                || (
                    $food->expires_at &&
                    now('Asia/Karachi')->greaterThan(Carbon::parse($food->expires_at, 'Asia/Karachi')) &&
                    $food->status !== 'completed'
                );
        })->count();

        $expiringSoon = $foodCollection->filter(function ($food) {
            return $food->expires_at
                && in_array($food->status, ['approved', 'assigned'])
                && now('Asia/Karachi')->lessThan(Carbon::parse($food->expires_at, 'Asia/Karachi'))
                && now('Asia/Karachi')->diffInHours(Carbon::parse($food->expires_at, 'Asia/Karachi'), false) <= 6;
        });

        return view('donor.dashboard', compact(
            'foods',
            'total',
            'active',
            'pending',
            'completed',
            'expired',
            'expiringSoon'
        ));
    }

    public function listings()
{
    $foods = FoodListing::where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('donor.listings', compact('foods'));
}

    public function create()
    {
        return view('donor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'food_name' => 'required',
            'quantity' => 'required',
            'address' => 'required',
            'available_from' => 'required|date',
            'available_to' => 'required|date|after:available_from',
            'expires_at' => 'required|date|after:available_from',
            'food_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('food_image')) {
            $imagePath = $request->file('food_image')->store('food_images', 'public');
        }

        $availableFrom = Carbon::createFromFormat('Y-m-d\TH:i', $request->available_from, 'Asia/Karachi');
        $availableTo = Carbon::createFromFormat('Y-m-d\TH:i', $request->available_to, 'Asia/Karachi');
        $expiresAt = Carbon::createFromFormat('Y-m-d\TH:i', $request->expires_at, 'Asia/Karachi');

        FoodListing::create([
            'user_id' => auth()->id(),
            'food_name' => $request->food_name,
            'quantity' => $request->quantity,
            'address' => $request->address,
            'available_from' => $availableFrom,
            'available_to' => $availableTo,
            'expires_at' => $expiresAt,
            'food_image' => $imagePath,
            'status' => 'pending'
        ]);

        return redirect()->route('donor.dashboard')
            ->with('success', 'Food added successfully!');
    }

    public function show($id)
    {
        $food = FoodListing::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('donor.show', compact('food'));
    }

    public function edit($id)
    {
        $food = FoodListing::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('donor.edit', compact('food'));
    }

    public function update(Request $request, $id)
    {
        $food = FoodListing::where('user_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'food_name' => 'required',
            'quantity' => 'required',
            'address' => 'required',
            'available_from' => 'required|date',
            'available_to' => 'required|date|after:available_from',
            'expires_at' => 'required|date|after:available_from',
            'food_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $food->food_name = $request->food_name;
        $food->quantity = $request->quantity;
        $food->address = $request->address;
        $food->available_from = Carbon::createFromFormat('Y-m-d\TH:i', $request->available_from, 'Asia/Karachi');
        $food->available_to = Carbon::createFromFormat('Y-m-d\TH:i', $request->available_to, 'Asia/Karachi');
        $food->expires_at = Carbon::createFromFormat('Y-m-d\TH:i', $request->expires_at, 'Asia/Karachi');

        if ($request->hasFile('food_image')) {
            if ($food->food_image && Storage::disk('public')->exists($food->food_image)) {
                Storage::disk('public')->delete($food->food_image);
            }

            $food->food_image = $request->file('food_image')->store('food_images', 'public');
        }

        $food->save();

        return redirect()->route('donor.dashboard')
            ->with('success', 'Food listing updated successfully!');
    }

    public function destroy($id)
    {
        $food = FoodListing::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($food->food_image && Storage::disk('public')->exists($food->food_image)) {
            Storage::disk('public')->delete($food->food_image);
        }

        $food->delete();

        return redirect()->route('donor.dashboard')
            ->with('success', 'Food listing deleted successfully!');
    }
}