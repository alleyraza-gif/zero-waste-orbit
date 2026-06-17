@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 space-y-8">

    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
            All Users
        </h1>
        <p class="text-gray-500 dark:text-gray-400">
            Manage and monitor platform users
        </p>
    </div>

    <!-- Users Table -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow border border-gray-100 dark:border-slate-700 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">

            <thead class="bg-gray-50 dark:bg-slate-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Role
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Joined
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">

                @forelse($users as $user)

                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">

                        <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full
                                @if($user->role === 'admin') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                                @elseif($user->role === 'donor') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($user->role === 'volunteer') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition">
                                View Profile
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            No users found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <!-- Pagination -->
    <div>
        {{ $users->links() }}
    </div>

</div>
@endsection