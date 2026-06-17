@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 space-y-8">

    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
        System Overview & Analytics
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
                Food Listings (Last 7 Days)
            </h3>
            <canvas id="foodChart"></canvas>
        </div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
                User Role Distribution
            </h3>
            <canvas id="roleChart"></canvas>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const foodCtx = document.getElementById('foodChart');

new Chart(foodCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($foodChart->pluck('date')) !!},
        datasets: [{
            label: 'Food Listings',
            data: {!! json_encode($foodChart->pluck('count')) !!},
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.2)',
            fill: true,
            tension: 0.4
        }]
    }
});

const roleCtx = document.getElementById('roleChart');

new Chart(roleCtx, {
    type: 'pie',
    data: {
        labels: ['Admins','Donors','Volunteers'],
        datasets: [{
            data: [
                {{ $roleChart['admins'] }},
                {{ $roleChart['donors'] }},
                {{ $roleChart['volunteers'] }}
            ],
            backgroundColor: ['#ef4444','#3b82f6','#10b981']
        }]
    }
});
</script>

@endsection