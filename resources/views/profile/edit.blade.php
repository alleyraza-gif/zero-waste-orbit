@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md rounded-lg overflow-hidden shadow-2xl bg-[#20242a] dark:bg-slate-900 border border-slate-700">

        {{-- HEADER --}}
        <div class="bg-[#555a66] dark:bg-slate-800 px-6 py-5 text-center border-b border-slate-700">
            <h2 class="text-xl text-slate-200">
                Edit Profile
            </h2>
        </div>

        <div class="p-7">

            @if(session('success'))
                <div class="mb-5 bg-emerald-500/10 border border-emerald-500 text-emerald-300 p-4 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 bg-red-500/10 border border-red-500 text-red-300 p-4 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf

                {{-- NAME --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">
                        Username
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', auth()->user()->name) }}"
                           required
                           class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- PHONE --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">
                        Phone Number
                    </label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone', auth()->user()->phone) }}"
                           placeholder="03XXXXXXXXX"
                           class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', auth()->user()->email) }}"
                           required
                           class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">
                        New Password
                    </label>

                    <input type="password"
                           name="password"
                           placeholder="Leave blank to keep current password"
                           class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">
                        Confirm New Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           placeholder="Confirm new password"
                           class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                <button type="submit"
                        class="inline-flex px-5 py-3 rounded-md bg-cyan-500 hover:bg-cyan-600 text-white font-black uppercase tracking-wide shadow-lg transition">
                    Update Profile
                </button>

                <div class="border-t border-dashed border-slate-600 pt-5 text-center">
                    <a href="{{ route('dashboard') }}"
                       class="block w-full py-3 rounded-md bg-[#555a66] dark:bg-slate-800 hover:bg-[#626877] text-white font-black uppercase transition">
                        Back to Dashboard
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection