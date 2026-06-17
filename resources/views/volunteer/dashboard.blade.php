@extends('layouts.app')

@section('content')

<div class="min-h-screen px-3 sm:px-4 md:px-6 py-4 md:py-8 overflow-x-hidden

bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.08),_transparent_25%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.08),_transparent_25%)]

bg-slate-50

dark:bg-slate-950

text-slate-900 dark:text-slate-100">

    <div class="max-w-7xl mx-auto space-y-5 md:space-y-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold">
                    Volunteer Dashboard
                </h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Manage pickups, track deliveries, and monitor your impact.
                </p>

                <a href="{{ route('volunteer.dashboard') }}"
                   class="inline-flex items-center mt-3 text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">
                    📜 View Pickup History
                </a>
            </div>

            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl px-5 py-4 shadow-sm">
                <p class="text-sm text-slate-500 dark:text-slate-400">Your Rank</p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-3xl">{{ $badge['icon'] ?? '🎖️' }}</span>
                    <h2 class="text-xl font-bold">{{ $badge['title'] ?? 'Volunteer' }}</h2>
                </div>
            </div>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-700 px-5 py-4 rounded-2xl shadow-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-200 border border-red-300 dark:border-red-700 px-5 py-4 rounded-2xl shadow-sm">
                ❌ {{ session('error') }}
            </div>
        @endif

        {{-- MAP --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">
                    📍 Nearby Pickups Map
                </h2>
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    Live pickup locations
                </span>
            </div>

            <div id="map" class="w-full h-56 sm:h-72 md:h-80 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700"></div>
        </div>

        {{-- URGENT PICKUPS --}}
        @if(isset($urgentFoods) && $urgentFoods->count() > 0)
            <div class="bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-red-600 dark:text-red-400 mb-5">
                    🚨 Urgent Pickups
                </h2>

                <div class="grid md:grid-cols-2 gap-5">
                    @foreach($urgentFoods as $food)
                        @php
                            $expiry = $food->expires_at ?? $food->available_to;
                        @endphp

                        <div class="bg-white dark:bg-slate-900 border border-red-200 dark:border-red-800 rounded-2xl p-5 shadow-sm">
                            <h3 class="text-lg font-bold">{{ $food->food_name }}</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">📦 {{ $food->quantity }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">📍 {{ $food->address }}</p>

                            @if($expiry)
                                <p class="text-sm text-red-600 dark:text-red-400 font-semibold mt-2">
                                    ⏰ Expires {{ \Carbon\Carbon::parse($expiry)->diffForHumans() }}
                                </p>
                            @endif

                            {{-- WHATSAPP CONTACT --}}
                        @if($food->user && $food->user->phone)

                        <a href="https://wa.me/{{ $food->user->phone }}?text={{ urlencode('Hello ' . $food->user->name . ', I want to pickup your food donation: ' . $food->food_name) }}"
                        target="_blank"
                        class="flex items-center justify-center gap-2 w-full mt-4
                        bg-green-600 hover:bg-green-700
                        text-white py-3 rounded-xl font-semibold transition shadow-sm">

                            📱 Contact on WhatsApp

                        </a>

                        @endif

                        {{-- ACCEPT PICKUP --}}
                        <form method="POST" action="{{ route('volunteer.accept', $food->id) }}" class="mt-3">
                            @csrf

                            <button class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-semibold transition">
                                Accept Urgent Pickup
                            </button>
                        </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- STATS --}}
        <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">

            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-slate-500 dark:text-slate-400">Available Listings</p>
                <h2 class="text-4xl font-extrabold mt-3 text-slate-900 dark:text-white">
                    {{ $stats['available'] ?? 0 }}
                </h2>
            </div>

            <div class="bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-indigo-600 dark:text-indigo-400">Active Pickups</p>
                <h2 class="text-4xl font-extrabold mt-3 text-indigo-600 dark:text-indigo-300">
                    {{ $stats['active'] ?? 0 }}
                </h2>
            </div>

            <div class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-emerald-600 dark:text-emerald-400">Completed Deliveries</p>
                <h2 class="text-4xl font-extrabold mt-3 text-emerald-600 dark:text-emerald-300">
                    {{ $stats['completed'] ?? 0 }}
                </h2>
            </div>

            <div class="bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-blue-600 dark:text-blue-400">Impact Score</p>
                <h2 class="text-4xl font-extrabold mt-3 text-blue-600 dark:text-blue-300">
                    {{ $impactScore ?? 0 }}
                </h2>
            </div>

        </div>

        {{-- ACTIVE PICKUPS --}}
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">

    <h2 class="text-2xl font-bold mb-6">
        🚚 My Active Pickups
    </h2>

    @if($activePickups->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">

            @foreach($activePickups as $food)

                <div class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden shadow-lg">

                    <div class="p-6">

                        <div class="flex items-start justify-between gap-4">

                            <div>
                                <h3 class="text-2xl font-bold text-slate-900 dark:text-white">
                                    {{ $food->food_name }}
                                </h3>

                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    Secure assigned pickup
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-bold">
                                Assigned
                            </span>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4 mt-5 md:mt-6">

                            <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
                                <p class="text-xs text-slate-500 dark:text-slate-400">Quantity</p>
                                <h4 class="font-bold text-slate-900 dark:text-white mt-1">
                                    📦 {{ $food->quantity }}
                                </h4>
                            </div>

                            <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
                                <p class="text-xs text-slate-500 dark:text-slate-400">Pickup Address</p>
                                <h4 class="font-bold text-slate-900 dark:text-white mt-1">
                                    📍 {{ $food->address }}
                                </h4>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6">

                            @if($food->user && $food->user->phone)
                                <a href="https://wa.me/{{ $food->user->phone }}?text={{ urlencode('Hello ' . $food->user->name . ', I have accepted your food pickup for: ' . $food->food_name) }}"
                                   target="_blank"
                                   class="w-full flex items-center justify-center gap-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white py-3 font-bold transition">
                                    💬 WhatsApp
                                </a>
                            @endif

                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($food->address) }}"
                               target="_blank"
                               class="w-full flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white py-3 font-bold transition">
                                📍 Location
                            </a>

                        </div>

                        @if(!$food->otp_verified_at)

                            <div class="mt-6 rounded-3xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50 dark:bg-indigo-950/30 p-5">

                                <div class="flex items-center gap-3 mb-4">

                                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-xl">
                                        🔐
                                    </div>

                                    <div>
                                        <h3 class="text-slate-900 dark:text-white font-bold">
                                            Pickup Verification
                                        </h3>

                                        <p class="text-sm text-slate-500 dark:text-slate-400">
                                            Donor se 6-digit OTP le kar verify karein.
                                        </p>
                                    </div>

                                </div>

                                <form method="POST" action="{{ route('volunteer.verify.otp', $food->id) }}" class="space-y-3">
                                    @csrf

                                    <input
                                        type="text"
                                        name="pickup_otp"
                                        maxlength="6"
                                        placeholder="Enter OTP"
                                        class="w-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-center text-lg font-bold tracking-widest text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">

                                    <button
                                        type="submit"
                                        class="w-full rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white py-3 font-bold transition">
                                        ✅ Verify OTP
                                    </button>
                                </form>

                            </div>

                        @else

                            <div class="mt-6 rounded-2xl bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-300 dark:border-emerald-700 p-4 text-emerald-700 dark:text-emerald-300 font-bold">
                                ✅ OTP Verified — Pickup can be completed.
                            </div>

                        @endif

                        <form method="POST" action="{{ route('volunteer.complete', $food->id) }}" class="mt-5">
                            @csrf

                            <button class="w-full rounded-2xl bg-slate-900 hover:bg-slate-800 dark:bg-emerald-600 dark:hover:bg-emerald-700 text-white py-3 font-bold transition">
                                🚚 Mark as Completed
                            </button>
                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-6 text-slate-500 dark:text-slate-400">
            You have no active pickups.
        </div>

    @endif

</div>
        {{-- PERFORMANCE --}}
        <div>
            <h2 class="text-2xl font-bold mb-5">
                📊 Performance Analytics
            </h2>

            <div class="grid md:grid-cols-3 gap-5">
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Completion Rate</p>
                    <h3 class="text-3xl font-extrabold mt-3">
                        {{ $stats['completion_rate'] ?? 0 }}%
                    </h3>
                    <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-3 mt-5">
                        <div class="bg-emerald-500 h-3 rounded-full"
                             style="width: {{ $stats['completion_rate'] ?? 0 }}%">
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Average Completion Time</p>
                    <h3 class="text-3xl font-extrabold mt-3">
                        {{ $stats['avg_time'] ?? 0 }} min
                    </h3>
                </div>

                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                    <p class="text-sm text-slate-500 dark:text-slate-400">This Month Deliveries</p>
                    <h3 class="text-3xl font-extrabold mt-3">
                        {{ $stats['monthly'] ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        {{-- AVAILABLE FOOD --}}
        <div>
            <h2 class="text-2xl font-bold mb-5">
                🍱 Available Food Listings
            </h2>

            @if($availableFoods->count() > 0)
                <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($availableFoods as $food)
                        @php
                            $expiry = $food->expires_at ?? $food->available_to;
                        @endphp

                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm hover:shadow-xl transition">
                            <h3 class="text-xl font-bold">{{ $food->food_name }}</h3>

                            <div class="mt-4 space-y-2 text-slate-600 dark:text-slate-400">
                                <p>📦 {{ $food->quantity }}</p>
                                <p>📍 {{ $food->address }}</p>

                                @if(isset($food->distance))
                                    <p class="text-emerald-600 dark:text-emerald-400 font-semibold">
                                        📏 {{ $food->distance }} km away
                                    </p>
                                @endif

                                @if($expiry)
                                    <p>⏰ Expires {{ \Carbon\Carbon::parse($expiry)->diffForHumans() }}</p>
                                @endif
                            </div>

                            @if($food->user && $food->user->phone)
                                <a href="https://wa.me/{{ $food->user->phone }}?text={{ urlencode('Hello ' . $food->user->name . ', I want to pickup your food donation: ' . $food->food_name) }}"
                                   target="_blank"
                                   class="mt-5 inline-flex w-full items-center justify-center bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-semibold transition">
                                    📱 WhatsApp Contact
                                </a>
                            @endif

                            <form method="POST" action="{{ route('volunteer.accept', $food->id) }}" class="mt-3">
                                @csrf
                                <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold transition">
                                    🚚 Accept Pickup
                                </button>
                            </form>

                            @if($food->latitude && $food->longitude)
                                <a target="_blank"
                                   href="https://www.google.com/maps/dir/?api=1&destination={{ $food->latitude }},{{ $food->longitude }}"
                                   class="block mt-3 text-center bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-white py-3 rounded-xl font-semibold transition">
                                    🗺 Get Directions
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-10 text-center shadow-sm">
                    <div class="text-6xl mb-4">🍱</div>
                    <h3 class="text-2xl font-bold">No Available Listings</h3>
                    <p class="text-slate-500 dark:text-slate-400 mt-2">
                        Approved food donations will appear here.
                    </p>
                </div>
            @endif
        </div>

    </div>
</div>

{{-- MAP SCRIPT --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const map = L.map('map').setView([24.8607, 67.0011], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

navigator.geolocation.getCurrentPosition(function(pos) {
    const lat = pos.coords.latitude;
    const lng = pos.coords.longitude;

    map.setView([lat, lng], 14);
    L.marker([lat, lng]).addTo(map).bindPopup("You").openPopup();
});

const foods = @json($availableFoods);

foods.forEach(food => {
    if (food.latitude && food.longitude) {
        L.marker([food.latitude, food.longitude])
            .addTo(map)
            .bindPopup(food.food_name);
    }
});
</script>

@endsection