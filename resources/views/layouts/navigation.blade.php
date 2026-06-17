<nav x-data="{ open: false }"
     class="bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800 overflow-x-hidden">

    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between min-h-16 gap-3">

            {{-- LEFT --}}
            <div class="flex items-center gap-2 min-w-0">

                <a href="{{ route('dashboard') }}" class="shrink-0">
                    <x-application-logo class="block h-8 w-8 sm:h-9 sm:w-auto fill-current text-gray-800 dark:text-white" />
                </a>

                <a href="{{ route('dashboard') }}"
                   class="truncate max-w-[120px] sm:max-w-[180px] text-sm sm:text-lg font-bold text-gray-800 dark:text-white">
                    Dashboard
                </a>

            </div>

            {{-- DESKTOP RIGHT --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">

                <span class="text-gray-700 dark:text-gray-200 font-medium max-w-[140px] truncate">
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

            {{-- MOBILE HAMBURGER --}}
            <div class="flex items-center md:hidden shrink-0">
                <button @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-gray-500 dark:text-gray-300 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 focus:outline-none transition">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': !open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>
            </div>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open"
         x-transition
         class="sm:hidden border-t border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900">

        <div class="px-4 py-4">

            <div class="mb-4">
                <div class="text-base font-bold text-gray-800 dark:text-white truncate">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="block w-full px-4 py-3 rounded-xl bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-white font-semibold">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full px-4 py-3 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold text-left">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>

</nav>