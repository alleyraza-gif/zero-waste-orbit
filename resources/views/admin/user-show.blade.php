@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                User Profile
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Detailed information about this user
            </p>
        </div>

        <a href="{{ route('admin.users') }}"
           class="bg-gray-200 dark:bg-slate-700 text-gray-800 dark:text-white px-4 py-2 rounded-lg text-sm">
            Back
        </a>
    </div>

    <!-- User Info Card -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow border border-gray-100 dark:border-slate-700 p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Name</p>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $user->name }}
                </h3>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $user->email }}
                </h3>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Role</p>
                <span class="px-3 py-1 text-xs rounded-full
                    @if($user->role === 'admin') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                    @elseif($user->role === 'donor') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                    @elseif($user->role === 'volunteer') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                    @endif">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Joined</p>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $user->created_at->format('d M Y') }}
                </h3>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Food Listings</p>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $user->food_listings_count }}
                </h3>
            </div>

        </div>

    </div>

    <!-- Recent Food Listings -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow border border-gray-100 dark:border-slate-700 p-6">

        <h2 class="text-xl font-semibold mb-6 text-gray-800 dark:text-white">
            Recent Food Listings
        </h2>

        @if($user->foodListings->count() > 0)

            <div class="space-y-4">

                @foreach($user->foodListings->take(5) as $food)

                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-slate-700 pb-3">

                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white">
                                {{ $food->food_name }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $food->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <span class="px-3 py-1 text-xs rounded-full
                            @if($food->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                            @elseif($food->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                            @elseif($food->status === 'assigned') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                            @elseif($food->status === 'completed') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                            @elseif($food->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                            @endif">
                            {{ ucfirst($food->status) }}
                        </span>

                    </div>

                @endforeach

            </div>

        @else

            <p class="text-gray-500 dark:text-gray-400">
                No food listings submitted yet.
            </p>

        @endif

    </div>

</div>
@endsection