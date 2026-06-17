@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">

    <h1 class="text-4xl font-bold text-slate-900 dark:text-white" mb-6">📜 Pickup History</h1>

    @if($completedPickups->count() > 0)
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($completedPickups as $food)
                <div class="bg-green-900/20 rounded-xl p-6 shadow border border-green-700">
                    <h3 class="text-xl font-bold text-white mb-2">
                        {{ $food->food_name }}
                    </h3>
                    <p class="text-gray-400">Quantity: {{ $food->quantity }}</p>
                    <p class="text-gray-400">Address: {{ $food->address }}</p>
                    <p class="text-gray-400">Accepted At: {{ $food->updated_at->diffForHumans() }}</p>
                    <p class="text-gray-400">Completed At: {{ $food->completed_at->diffForHumans() }}</p>
                    @if(isset($food->distance))
                        <p class="text-gray-400">Distance: {{ number_format($food->distance, 2) }} km</p>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-slate-800 p-6 rounded-xl text-gray-400">
            You have no completed pickups yet.
        </div>
    @endif

</div>
@endsection