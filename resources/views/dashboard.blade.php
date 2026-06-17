@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 dark:bg-slate-900 p-6">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
            Volunteer Dashboard
        </h1>
        <p class="text-gray-500 dark:text-gray-400">
            Welcome back, {{ auth()->user()->name }}
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow">
            <h3 class="text-sm text-gray-500">Available Food</h3>
            <p class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $availableFoods->count() }}
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow">
            <h3 class="text-sm text-gray-500">My Pickups</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ $myPickups->count() }}
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow">
            <h3 class="text-sm text-gray-500">Completed</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2">
                {{ $myPickups->where('status','picked')->count() }}
            </p>
        </div>

    </div>

    <!-- Available Food -->
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
        🍱 Available Food
    </h2>

    @if($availableFoods->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach($availableFoods as $food)
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-6">

                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $food->food_name }}
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Quantity: {{ $food->quantity }}
                    </p>

                    <p class="text-gray-500 text-sm">
                        📍 {{ $food->address }}
                    </p>

                    <p class="text-gray-500 text-sm">
                        ⏰ {{ $food->available_from }} – {{ $food->available_to }}
                    </p>

                    <form method="POST" action="{{ route('volunteer.accept', $food->id) }}">
                        @csrf
                        <button class="mt-4 w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg">
                            Accept Pickup
                        </button>
                    </form>

                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl text-gray-500">
            No available food right now.
        </div>
    @endif

    <!-- My Pickups -->
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
        📦 My Pickups
    </h2>

    @if($myPickups->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($myPickups as $food)
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-6">

                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $food->food_name }}
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        📍 {{ $food->address }}
                    </p>

                    <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                        {{ ucfirst($food->status) }}
                    </span>

                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl text-gray-500">
            You haven't accepted any pickups yet.
        </div>
    @endif

</div>
@endsection