@extends('layouts.app')

@section('content')

<div class="min-h-screen px-4 py-10">

    <div class="max-w-6xl mx-auto">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

            <div>

                <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white">
                    Food Details
                </h1>

                <p class="text-gray-500 dark:text-gray-400 mt-2">
                    View complete information about your food donation.
                </p>

            </div>

            <a href="{{ route('donor.dashboard') }}"
               class="inline-flex items-center justify-center px-6 py-3 rounded-2xl
               bg-gray-200 hover:bg-gray-300
               dark:bg-slate-700 dark:hover:bg-slate-600
               text-gray-700 dark:text-white font-semibold transition">

                ← Back to Dashboard

            </a>

        </div>

        {{-- MAIN CARD --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- IMAGE --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl overflow-hidden shadow-2xl border border-gray-100 dark:border-slate-700">

                @if($food->food_image)

                    <img
                    src="{{ asset('storage/'.$food->food_image) }}"
                    class="w-full h-[450px] object-cover">

                @else

                    <div class="w-full h-[450px] flex items-center justify-center text-8xl bg-gray-100 dark:bg-slate-700">
                        🍱
                    </div>

                @endif

            </div>

            {{-- DETAILS --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 shadow-2xl border border-gray-100 dark:border-slate-700">

                {{-- STATUS --}}
                <div class="mb-6">

                    @if($food->status == 'pending')

                        <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold">
                            ⏳ Pending Approval
                        </span>

                    @elseif($food->status == 'approved')

                        <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                            ✅ Active Donation
                        </span>

                    @elseif($food->status == 'completed')

                        <span class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                            🎉 Completed
                        </span>

                    @else

                        <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-bold">
                            ❌ Expired
                        </span>

                    @endif

                </div>

                {{-- FOOD NAME --}}
                <h2 class="text-4xl font-extrabold text-gray-800 dark:text-white mb-8">
                    {{ $food->food_name }}
                </h2>

                {{-- INFO LIST --}}
                <div class="space-y-6">

                    {{-- QUANTITY --}}
                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-2xl">
                            📦
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Quantity
                            </p>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ $food->quantity }}
                            </h3>
                        </div>

                    </div>

                    {{-- ADDRESS --}}
                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-pink-100 dark:bg-pink-900 flex items-center justify-center text-2xl">
                            📍
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Pickup Address
                            </p>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ $food->address }}
                            </h3>
                        </div>

                    </div>

                    {{-- AVAILABLE FROM --}}
                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-green-100 dark:bg-green-900 flex items-center justify-center text-2xl">
                            ⏰
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Available From
                            </p>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($food->available_from)->format('d M Y - h:i A') }}
                            </h3>
                        </div>

                    </div>

                    {{-- AVAILABLE TO --}}
                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center text-2xl">
                            🕒
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Available To
                            </p>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($food->available_to)->format('d M Y - h:i A') }}
                            </h3>
                        </div>

                    </div>

                    {{-- CREATED --}}
                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-2xl">
                            📅
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Posted
                            </p>

                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ $food->created_at->diffForHumans() }}
                            </h3>
                        </div>

                    </div>

                </div>

                {{-- ACTION BUTTONS --}}
                <div class="mt-10 flex flex-col sm:flex-row gap-4">

                    <a href="{{ route('donor.edit', $food->id) }}"
                       class="flex-1 text-center px-6 py-4 rounded-2xl
                       bg-indigo-600 hover:bg-indigo-700
                       text-white font-bold transition">

                        ✏️ Edit Listing

                    </a>

                    <a href="{{ route('donor.dashboard') }}"
                       class="flex-1 text-center px-6 py-4 rounded-2xl
                       bg-gray-200 hover:bg-gray-300
                       dark:bg-slate-700 dark:hover:bg-slate-600
                       text-gray-700 dark:text-white font-bold transition">

                        ← Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection