<!DOCTYPE html>
<html lang="en"
      x-data="{ dark: localStorage.getItem('dark') === 'true', open: false }"
      :class="{ 'dark': dark }"
      x-init="$watch('dark', val => localStorage.setItem('dark', val))">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zero Waste Orbit</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <style>
        html,
        body {
            overflow-x: hidden !important;
            width: 100%;
            max-width: 100%;
            scroll-behavior: smooth;
        }

        * {
            box-sizing: border-box;
            max-width: 100%;
        }

        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900 dark:text-gray-100
bg-gray-100
bg-[radial-gradient(circle_at_1px_1px,rgba(0,0,0,0.05)_1px,transparent_0)]
bg-[length:20px_20px]
dark:bg-gradient-to-br dark:from-slate-950 dark:via-slate-900 dark:to-slate-950
transition-colors duration-300 min-h-screen">

<nav class="bg-white/90 dark:bg-slate-950/90 backdrop-blur-xl border-b border-gray-100 dark:border-slate-800 overflow-x-hidden sticky top-0 z-50">

    <div class="w-full px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-2">

            {{-- LEFT --}}
            <div class="flex items-center gap-2 min-w-0">

                <a href="{{ route('dashboard') }}" class="shrink-0">
                    <x-application-logo class="block h-8 w-8 fill-current text-gray-800 dark:text-white" />
                </a>

                <a href="{{ route('dashboard') }}"
                   class="truncate text-sm sm:text-lg font-bold text-gray-800 dark:text-white max-w-[120px] sm:max-w-none">
                    Dashboard
                </a>

            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-2 shrink-0">

                {{-- DARK MODE --}}
                <button @click="dark = !dark"
                    class="w-10 h-10 inline-flex items-center justify-center rounded-xl
                    bg-gray-100 dark:bg-slate-800
                    text-gray-700 dark:text-gray-200
                    border border-gray-200 dark:border-slate-700 shadow-sm">

                    <span x-show="!dark">🌙</span>
                    <span x-show="dark">☀️</span>

                </button>

                {{-- DESKTOP USER --}}
                <div class="hidden md:flex items-center gap-3">

                    <a href="{{ route('profile.edit') }}"
                       class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600 text-white font-semibold transition">
                        ✏️ Profile
                    </a>

                    <span class="text-gray-700 dark:text-gray-200 font-medium max-w-[120px] truncate">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl font-semibold">
                            Logout
                        </button>
                    </form>

                </div>

                {{-- MOBILE MENU BUTTON --}}
                <button @click="open = !open"
                    class="md:hidden w-10 h-10 inline-flex items-center justify-center rounded-xl
                    text-gray-600 dark:text-gray-200
                    bg-gray-100 dark:bg-slate-800
                    border border-gray-200 dark:border-slate-700">

                    <span x-show="!open">☰</span>
                    <span x-show="open">✕</span>

                </button>

            </div>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open"
         x-transition
         class="md:hidden bg-white dark:bg-slate-950 border-t border-gray-200 dark:border-slate-800">

        <div class="px-4 py-4 space-y-3">

            <div>
                <div class="font-bold text-gray-800 dark:text-white truncate">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 rounded-xl bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-white font-semibold">
                Dashboard
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 rounded-xl bg-cyan-500 text-white font-bold">
                ✏️ Edit Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full px-4 py-3 rounded-xl bg-red-500 text-white font-bold text-left">
                    Logout
                </button>
            </form>

        </div>
    </div>

</nav>

<main class="px-3 sm:px-4 md:px-6 py-4 md:py-6 bg-gray-50 dark:bg-gray-900 min-h-screen transition-colors duration-300 overflow-x-hidden">
    @yield('content')
</main>

</body>
</html>