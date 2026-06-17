@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#f4f4f4] dark:bg-slate-950 text-slate-900 dark:text-white overflow-x-hidden">

    <div class="max-w-7xl mx-auto px-3 sm:px-5 lg:px-6 py-5">

        <div class="grid lg:grid-cols-[230px_1fr] gap-5">

            {{-- SIDEBAR --}}
            <aside class="hidden lg:flex flex-col justify-between bg-white dark:bg-slate-900 rounded-[2rem] p-5 shadow-sm border border-slate-200 dark:border-slate-800 min-h-[760px]">

                <div>
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-slate-900 dark:bg-cyan-500 text-white flex items-center justify-center text-xl">
                            ♻️
                        </div>

                        <h2 class="text-2xl font-black">
                            Orbit
                        </h2>
                    </div>

                    <nav class="space-y-2">

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 font-bold">
                            📊 Dashboard
                        </a>

                        <a href="{{ route('admin.manage.food') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                            🍱 Food Listings
                        </a>

                        <a href="{{ route('admin.users') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                            👥 Users
                        </a>

                        <a href="{{ route('admin.system.overview') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300">
                            📈 Analytics
                        </a>

                    </nav>
                </div>

                <div class="space-y-4">
                    <div class="rounded-3xl bg-slate-900 dark:bg-slate-800 text-white p-5">
                        <p class="text-xs text-white/60">
                            Pending Approvals
                        </p>

                        <h3 class="text-3xl font-black mt-2">
                            {{ $stats['pending'] ?? 0 }}
                        </h3>

                        <a href="{{ route('admin.manage.food') }}"
                           class="mt-4 inline-block bg-white text-slate-900 px-4 py-2 rounded-xl text-sm font-bold">
                            Review
                        </a>
                    </div>
                </div>

            </aside>

            {{-- MAIN --}}
            <main class="space-y-5">

                {{-- TOP BAR --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h1 class="text-3xl md:text-4xl font-black">
                            Dashboard
                        </h1>

                        <p class="text-slate-500 dark:text-slate-400 mt-1">
                            Welcome back, {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        <div class="hidden md:flex items-center gap-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl px-4 py-3 shadow-sm">
                            🔍
                            <input type="text"
                                   placeholder="Search..."
                                   class="bg-transparent outline-none text-sm w-40 text-slate-700 dark:text-white placeholder:text-slate-400">
                        </div>

                        <a href="{{ route('admin.manage.food') }}"
                           class="px-5 py-3 rounded-2xl bg-slate-900 dark:bg-cyan-500 text-white font-bold shadow">
                            Review Food
                        </a>

                    </div>

                </div>

                {{-- PENDING ALERT --}}
                @if(($stats['pending'] ?? 0) > 0)
                    <div class="bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-5 py-4 rounded-3xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">

                        <div>
                            <p class="font-black">
                                {{ $stats['pending'] }} Food Listing(s) Awaiting Approval
                            </p>

                            <p class="text-sm opacity-80">
                                Immediate action required from admin.
                            </p>
                        </div>

                        <a href="{{ route('admin.manage.food') }}"
                           class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-2xl text-sm font-bold text-center">
                            Review Now
                        </a>

                    </div>
                @endif

                {{-- TOP STATS --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    <a href="{{ route('admin.system.overview') }}"
                       class="rounded-[1.7rem] p-6 bg-slate-900 text-white shadow-sm">

                        <p class="text-white/60 text-sm">
                            Total Users
                        </p>

                        <h2 class="text-4xl font-black mt-3">
                            {{ $stats['total_users'] ?? 0 }}
                        </h2>

                        <p class="text-emerald-400 text-xs mt-3">
                            ↗ Platform accounts
                        </p>

                    </a>

                    <a href="{{ route('admin.system.overview') }}"
                       class="rounded-[1.7rem] p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">

                        <p class="text-slate-500 dark:text-slate-400 text-sm">
                            Donors
                        </p>

                        <h2 class="text-4xl font-black mt-3">
                            {{ $stats['donors'] ?? 0 }}
                        </h2>

                        <p class="text-emerald-600 dark:text-emerald-400 text-xs mt-3">
                            Food providers
                        </p>

                    </a>

                    <a href="{{ route('admin.system.overview') }}"
                       class="rounded-[1.7rem] p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">

                        <p class="text-slate-500 dark:text-slate-400 text-sm">
                            Volunteers
                        </p>

                        <h2 class="text-4xl font-black mt-3">
                            {{ $stats['volunteers'] ?? 0 }}
                        </h2>

                        <p class="text-indigo-600 dark:text-indigo-400 text-xs mt-3">
                            Active riders
                        </p>

                    </a>

                    <a href="{{ route('admin.system.overview') }}"
                       class="rounded-[1.7rem] p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">

                        <p class="text-slate-500 dark:text-slate-400 text-sm">
                            Food Listings
                        </p>

                        <h2 class="text-4xl font-black mt-3">
                            {{ $stats['food_listings'] ?? 0 }}
                        </h2>

                        <p class="text-orange-500 text-xs mt-3">
                            Total donations
                        </p>

                    </a>

                </div>

                {{-- MIDDLE GRID --}}
                <div class="grid lg:grid-cols-[1.35fr_.9fr] gap-5">

                    {{-- STATUS CHART STYLE --}}
                    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-6 shadow-sm border border-slate-200 dark:border-slate-800">

                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-black">
                                Food Status Overview
                            </h2>

                            <a href="{{ route('admin.manage.food') }}"
                               class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                ↗
                            </a>
                        </div>

                        @php
                            $statusData = [
                                ['label' => 'Pending', 'value' => $stats['pending'] ?? 0, 'color' => 'bg-yellow-500'],
                                ['label' => 'Approved', 'value' => $stats['approved'] ?? 0, 'color' => 'bg-emerald-500'],
                                ['label' => 'Assigned', 'value' => $stats['assigned'] ?? 0, 'color' => 'bg-indigo-500'],
                                ['label' => 'Completed', 'value' => $stats['completed'] ?? 0, 'color' => 'bg-blue-500'],
                                ['label' => 'Rejected', 'value' => $stats['rejected'] ?? 0, 'color' => 'bg-red-500'],
                            ];

                            $maxStatus = max(array_column($statusData, 'value')) ?: 1;
                        @endphp

                        <div class="h-72 flex items-end justify-between gap-3 border-l border-b border-slate-200 dark:border-slate-700 px-4 pb-4">

                            @foreach($statusData as $item)

                                @php
                                    $height = max(18, ($item['value'] / $maxStatus) * 210);
                                @endphp

                                <div class="flex-1 flex flex-col items-center justify-end gap-3">

                                    <div class="text-sm font-black">
                                        {{ $item['value'] }}
                                    </div>

                                    <div class="w-full max-w-[48px] rounded-t-2xl {{ $item['color'] }}"
                                         style="height: {{ $height }}px"></div>

                                    <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 text-center">
                                        {{ $item['label'] }}
                                    </p>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    {{-- QUICK FILTERS --}}
                    <div class="space-y-5">

                        <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-6 shadow-sm border border-slate-200 dark:border-slate-800">

                            <div class="flex items-center justify-between mb-5">
                                <h2 class="font-black text-lg">
                                    Quick Filters
                                </h2>

                                <span class="text-sm text-slate-400">
                                    Status
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                @foreach(['pending','approved','assigned','completed','rejected'] as $status)
                                    <a href="{{ route('admin.manage.food', ['status' => $status]) }}"
                                       class="px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition text-center">
                                        {{ ucfirst($status) }}
                                    </a>
                                @endforeach
                            </div>

                        </div>

                        <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-6 shadow-sm border border-slate-200 dark:border-slate-800">

                            <h2 class="font-black text-lg mb-5">
                                Community Growth
                            </h2>

                            <div class="flex items-center justify-between">

                                <div>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm">
                                        Completed Deliveries
                                    </p>

                                    <h3 class="text-4xl font-black mt-2">
                                        {{ $stats['completed'] ?? 0 }}
                                    </h3>

                                    <p class="text-emerald-600 dark:text-emerald-400 text-sm mt-2">
                                        Healthy platform activity
                                    </p>
                                </div>

                                <div class="w-24 h-24 rounded-full border-[12px] border-slate-200 dark:border-slate-800 border-t-slate-900 dark:border-t-cyan-400 flex items-center justify-center font-black">
                                    {{ $stats['completed'] ?? 0 }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- SYSTEM HEALTH --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div class="rounded-[1.7rem] bg-yellow-50 dark:bg-yellow-950/40 border border-yellow-200 dark:border-yellow-800 p-5">
                        <p class="text-yellow-700 dark:text-yellow-300 text-sm">
                            Pending Approvals
                        </p>

                        <h3 class="text-3xl font-black mt-2 text-yellow-800 dark:text-yellow-200">
                            {{ $stats['pending'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="rounded-[1.7rem] bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 p-5">
                        <p class="text-blue-700 dark:text-blue-300 text-sm">
                            Active Assignments
                        </p>

                        <h3 class="text-3xl font-black mt-2 text-blue-800 dark:text-blue-200">
                            {{ $stats['assigned'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="rounded-[1.7rem] bg-green-50 dark:bg-green-950/40 border border-green-200 dark:border-green-800 p-5">
                        <p class="text-green-700 dark:text-green-300 text-sm">
                            Completed Deliveries
                        </p>

                        <h3 class="text-3xl font-black mt-2 text-green-800 dark:text-green-200">
                            {{ $stats['completed'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="rounded-[1.7rem] bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 p-5">
                        <p class="text-red-700 dark:text-red-300 text-sm">
                            Rejected Listings
                        </p>

                        <h3 class="text-3xl font-black mt-2 text-red-800 dark:text-red-200">
                            {{ $stats['rejected'] ?? 0 }}
                        </h3>
                    </div>

                </div>

                {{-- QUICK ACTIONS --}}
                <div class="grid md:grid-cols-3 gap-5">

                    <a href="{{ route('admin.manage.food') }}"
                       class="rounded-[2rem] bg-white dark:bg-slate-900 p-6 shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-lg transition">

                        <h3 class="text-xl font-black mb-2">
                            🍱 Manage Food
                        </h3>

                        <p class="text-slate-500 dark:text-slate-400">
                            Approve, reject and manage all submitted food listings.
                        </p>

                    </a>

                    <a href="{{ route('admin.users') }}"
                       class="rounded-[2rem] bg-white dark:bg-slate-900 p-6 shadow-sm border border-slate-200 dark:border-slate-800 hover:shadow-lg transition">

                        <h3 class="text-xl font-black mb-2">
                            👥 Manage Users
                        </h3>

                        <p class="text-slate-500 dark:text-slate-400">
                            View user profiles, roles and platform activity.
                        </p>

                    </a>

                    <a href="{{ route('admin.system.overview') }}"
                       class="rounded-[2rem] bg-slate-900 dark:bg-cyan-500 text-white p-6 shadow-sm hover:scale-[1.02] transition">

                        <h3 class="text-xl font-black mb-2">
                            📈 Analytics
                        </h3>

                        <p class="text-white/80">
                            View detailed charts, graphs and platform analytics.
                        </p>

                    </a>

                </div>

                {{-- RECENT ACTIVITY --}}
                <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">

                    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-200 dark:border-slate-800">

                        <h2 class="text-xl font-black">
                            Recent Food Activity
                        </h2>

                        <a href="{{ route('admin.manage.food') }}"
                           class="text-sm font-bold text-slate-500 dark:text-slate-400">
                            View All
                        </a>

                    </div>

                    @if(isset($recentFoods) && $recentFoods->count() > 0)

                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[620px] text-left">

                                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-sm">
                                    <tr>
                                        <th class="px-6 py-4">Food</th>
                                        <th class="px-6 py-4">Donor</th>
                                        <th class="px-6 py-4">Time</th>
                                        <th class="px-6 py-4 text-right">Status</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">

                                    @foreach($recentFoods as $food)
                                        <tr>
                                            <td class="px-6 py-4 font-bold">
                                                {{ $food->food_name }}
                                            </td>

                                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                                                {{ $food->user->name ?? 'N/A' }}
                                            </td>

                                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                                                {{ $food->created_at->diffForHumans() }}
                                            </td>

                                            <td class="px-6 py-4 text-right">
                                                <span class="px-4 py-2 text-xs rounded-full bg-slate-100 dark:bg-slate-800 font-bold">
                                                    {{ ucfirst($food->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="p-8 text-center text-slate-500 dark:text-slate-400">
                            No recent activity found.
                        </div>

                    @endif

                </div>

            </main>

        </div>

    </div>

</div>

@endsection