<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r hidden md:block">
        <div class="px-6 py-5 text-xl font-bold text-green-600">
            Zero Waste Orbit
        </div>

        <nav class="px-4 space-y-1">
            <a href="/admin/dashboard" class="block px-4 py-2 rounded bg-green-100 text-green-700 font-semibold">
                Dashboard
            </a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-100">
                Users
            </a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-100">
                Food Listings
            </a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-100">
                Settings
            </a>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- TOP BAR -->
        <header class="bg-white border-b px-8 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold">Admin Dashboard</h1>

            <div class="text-right">
                <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">Administrator</p>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="p-8">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>