@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-4xl">

        {{-- HEADER --}}
        <div class="text-center mb-10">

            <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl
            bg-gradient-to-r from-indigo-500 to-purple-600 shadow-2xl text-4xl text-white mb-5">

                🍱

            </div>

            <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white">
                Add Food Listing
            </h1>

            <p class="text-gray-500 dark:text-gray-400 mt-3 text-lg">
                Share surplus food and help reduce waste in your community.
            </p>

        </div>

        {{-- FORM CARD --}}
        <div class="relative overflow-hidden rounded-[2rem]
        bg-white/80 dark:bg-slate-800/80
        backdrop-blur-xl shadow-2xl border border-white/20 dark:border-slate-700">

            {{-- TOP GRADIENT --}}
            <div class="h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

            <div class="p-8 md:p-10">

                {{-- ERRORS --}}
                @if ($errors->any())

                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">

                        <ul class="space-y-1 text-sm">

                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif

                {{-- FORM --}}
                <form
                action="{{ route('donor.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-7">

                    @csrf

                    {{-- FOOD NAME --}}
                    <div>

                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            🍽 Food Name
                        </label>

                        <input
                        type="text"
                        name="food_name"
                        value="{{ old('food_name') }}"
                        placeholder="e.g. Biryani, Rice, Bread"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-slate-600
                        bg-white dark:bg-slate-700 dark:text-white
                        focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700
                        outline-none transition">

                    </div>

                    {{-- QUANTITY --}}
                    <div>

                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            📦 Quantity
                        </label>

                        <input
                        type="text"
                        name="quantity"
                        value="{{ old('quantity') }}"
                        placeholder="e.g. 5 Plates"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-slate-600
                        bg-white dark:bg-slate-700 dark:text-white
                        focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700
                        outline-none transition">

                    </div>

                    {{-- ADDRESS --}}
                    <div>

                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            📍 Pickup Address
                        </label>

                        <textarea
                        name="address"
                        rows="4"
                        placeholder="Enter complete pickup location..."
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-slate-600
                        bg-white dark:bg-slate-700 dark:text-white
                        focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700
                        outline-none transition resize-none">{{ old('address') }}</textarea>

                    </div>

                    {{-- DATE TIME --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- FROM --}}
            <div>

                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                    ⏰ Available From
                </label>

                <input
                type="datetime-local"
                name="available_from"
                value="{{ old('available_from') }}"
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-slate-600
                bg-white dark:bg-slate-700 dark:text-white
                focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700
                outline-none transition">

            </div>

            {{-- TO --}}
            <div>

                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                    🕒 Available To
                </label>

                <input
                type="datetime-local"
                name="available_to"
                value="{{ old('available_to') }}"
                class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-slate-600
                bg-white dark:bg-slate-700 dark:text-white
                focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700
                outline-none transition">

            </div>

        </div>

        {{-- FOOD EXPIRY TIME --}}
        <div>

            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                ⚠️ Food Expiry Date & Time
            </label>

            <input
            type="datetime-local"
            name="expires_at"
            value="{{ old('expires_at') }}"
            class="w-full px-5 py-4 rounded-2xl border border-red-200 dark:border-red-700
            bg-red-50 dark:bg-slate-700 dark:text-white
            focus:ring-4 focus:ring-red-300 dark:focus:ring-red-700
            outline-none transition">

            <p class="text-xs text-red-500 dark:text-red-400 mt-2">
                Food automatically expire ho jayega is time ke baad.
            </p>

        </div>

                       
                    {{-- IMAGE --}}
                    <div>

                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                            🖼 Upload Food Image
                        </label>

                       <div class="border-2 border-dashed border-indigo-300 dark:border-slate-600 rounded-2xl p-4 text-center bg-gray-50 dark:bg-slate-700">

                            <input
                            type="file"
                            name="food_image"
                            class="w-full text-sm text-gray-600 dark:text-gray-300">

                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">
                                JPG, PNG allowed — Max 2MB
                            </p>

                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-5">

                        {{-- BACK --}}
                        <a href="{{ route('donor.dashboard') }}"
                        class="w-full md:w-auto text-center px-6 py-4 rounded-2xl
                        bg-gray-200 hover:bg-gray-300
                        dark:bg-slate-700 dark:hover:bg-slate-600
                        text-gray-700 dark:text-white font-semibold transition">

                            ← Back to Dashboard

                        </a>

                        {{-- SUBMIT --}}
                        <button
                        type="submit"
                        class="w-full md:w-auto px-10 py-4 rounded-2xl
                        bg-gradient-to-r from-indigo-600 to-purple-600
                        hover:from-indigo-700 hover:to-purple-700
                        text-white font-bold shadow-2xl transition duration-300
                        hover:scale-105">

                            🚀 Save Food Listing

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection