@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 space-y-6">

    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
        Food Listings Management
    </h1>

    @if(session('success'))
        <div class="p-3 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 shadow rounded-lg overflow-hidden border border-gray-100 dark:border-slate-700">

        <table class="min-w-full">
            <thead class="bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left">Donor</th>
                    <th class="px-4 py-3 text-left">Food Title</th>
                    <th class="px-4 py-3 text-left">Quantity</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="text-gray-700 dark:text-gray-300">
                @forelse($all_foods as $food)
                    <tr class="border-t border-gray-200 dark:border-slate-700">

                        <td class="px-4 py-3">
                            {{ $food->user->name ?? 'N/A' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $food->food_name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $food->quantity }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-sm rounded
                                @if($food->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                @elseif($food->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($food->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                @else bg-gray-100 text-gray-800 dark:bg-slate-700 dark:text-gray-200
                                @endif">
                                {{ ucfirst($food->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right space-x-2">

                            @if($food->status === 'pending')
                                <form method="POST" action="{{ route('admin.approve.food', $food->id) }}" class="inline">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-sm">
                                        Approve
                                    </button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.reject.food', $food->id) }}"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                                    Reject
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                            No food listings found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $all_foods->links() }}
    </div>

</div>
@endsection