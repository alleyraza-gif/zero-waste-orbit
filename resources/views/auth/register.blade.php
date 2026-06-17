<!DOCTYPE html>
<html lang="en"
      x-data="{
        darkMode: localStorage.getItem('dark') === 'true',
        showPw:false,
        showConfirm:false
      }"
      :class="{ 'dark': darkMode }"
      x-init="$watch('darkMode', v => localStorage.setItem('dark', v))">

<head>
    <meta charset="UTF-8">
    <title>Register | Zero Waste Orbit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
</head>

<body class="min-h-screen bg-[#30343a] dark:bg-slate-950 text-slate-100 overflow-x-hidden transition-colors">

<div class="min-h-screen flex flex-col items-center justify-center px-4 py-10 relative">

    {{-- DARK MODE TOGGLE --}}
    <button @click="darkMode = !darkMode"
            class="absolute top-5 right-5 w-11 h-11 rounded-xl bg-white/10 dark:bg-slate-800 border border-white/10 dark:border-slate-700 shadow flex items-center justify-center">
        <span x-show="!darkMode">🌙</span>
        <span x-show="darkMode">☀️</span>
    </button>

    {{-- LOGO --}}
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black tracking-tight">
            Zero<span class="text-cyan-400">Waste</span>
        </h1>
        <p class="text-slate-400 text-sm mt-2">
            Smart Food Rescue Registration
        </p>
    </div>

    {{-- FORM CARD --}}
    <div class="w-full max-w-md rounded-lg overflow-hidden shadow-2xl bg-[#20242a] dark:bg-slate-900 border border-slate-700">

        {{-- CARD HEADER --}}
        <div class="bg-[#555a66] dark:bg-slate-800 px-6 py-5 text-center border-b border-slate-700">
            <h2 class="text-xl text-slate-200">
                Sign up
            </h2>
        </div>

        <div class="p-7">

            @if ($errors->any())
                <div class="mb-5 bg-red-500/10 border border-red-500 text-red-300 p-4 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- NAME --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Username</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Username"
                        class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- PHONE --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="03XXXXXXXXX"
                        class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- ROLE --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Register As</label>
                    <select name="role" required
                        class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <option value="">Select Role</option>
                        <option value="donor" {{ old('role') == 'donor' ? 'selected' : '' }}>Donor / Restaurant</option>
                        <option value="volunteer" {{ old('role') == 'volunteer' ? 'selected' : '' }}>Volunteer / Rider</option>
                    </select>
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                        class="w-full px-4 py-3 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Password</label>
                    <div class="relative">
                        <input :type="showPw ? 'text' : 'password'" name="password" required placeholder="Password"
                            class="w-full px-4 py-3 pr-12 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <button type="button" @click="showPw = !showPw"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300">👁</button>
                    </div>
                </div>

                {{-- CONFIRM --}}
                <div>
                    <label class="block text-sm font-bold text-slate-300 mb-2">Retype password</label>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required placeholder="Retype password"
                            class="w-full px-4 py-3 pr-12 rounded-md bg-[#4b505c] dark:bg-slate-800 border border-[#5f6572] dark:border-slate-700 text-white placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                        <button type="button" @click="showConfirm = !showConfirm"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300">👁</button>
                    </div>
                </div>

                {{-- TERMS --}}
                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" required
                        class="w-4 h-4 rounded border-slate-500 bg-[#4b505c] text-cyan-400 focus:ring-cyan-400">
                    Accept the terms and policies
                </label>

                {{-- SIGNUP --}}
                <button type="submit"
                        class="inline-flex px-5 py-3 rounded-md bg-cyan-500 hover:bg-cyan-600 text-white font-black uppercase tracking-wide shadow-lg transition">
                    Sign Up
                </button>

                {{-- DIVIDER --}}
                <div class="border-t border-dashed border-slate-600 pt-5 text-center">
                    <p class="text-xs text-slate-300 mb-4">
                        Already have an account?
                    </p>

                    <a href="{{ route('login') }}"
                       class="block w-full py-3 rounded-md bg-[#555a66] dark:bg-slate-800 hover:bg-[#626877] text-white font-black uppercase transition">
                        Sign In
                    </a>
                </div>

            </form>

        </div>

    </div>

    <p class="text-slate-500 text-sm mt-8">
        Built with <span class="text-cyan-400">Zero Waste Orbit</span>
    </p>

</div>

</body>
</html>