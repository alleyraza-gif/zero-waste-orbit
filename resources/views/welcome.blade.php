<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }"
      :class="{ 'dark': darkMode }"
      x-init="$watch('darkMode', val => localStorage.setItem('dark', val))">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zero Waste Orbit | Smart Food Donation Platform</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <style>
        html { scroll-behavior: smooth; }
        section { scroll-margin-top: 110px; }
        .swiper-pagination-bullet { background: white !important; opacity: .6; }
        .swiper-pagination-bullet-active { background: #10b981 !important; opacity: 1; }
        .swiper-button-next,
        .swiper-button-prev { color: white !important; transform: scale(.75); }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-white overflow-x-hidden transition-colors duration-300">

    {{-- BACKGROUND TEXTURE --}}
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.14),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(79,70,229,0.14),_transparent_30%)]"></div>

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 flex items-center justify-center text-white text-2xl shadow-lg">
                    ♻️
                </div>

                <div>
                    <h1 class="text-xl font-black tracking-tight text-slate-900 dark:text-white">
                        Zero Waste Orbit
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Save Food • Feed People
                    </p>
                </div>
            </div>

            <div class="hidden lg:flex items-center gap-8 text-sm font-bold">
                <a href="#mission" class="text-slate-600 dark:text-slate-300 hover:text-emerald-600">Mission</a>
                <a href="#features" class="text-slate-600 dark:text-slate-300 hover:text-emerald-600">Features</a>
                <a href="#how" class="text-slate-600 dark:text-slate-300 hover:text-emerald-600">How It Works</a>
                <a href="#contact" class="text-slate-600 dark:text-slate-300 hover:text-emerald-600">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                <button @click="darkMode = !darkMode"
                        class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center">
                    <span x-show="!darkMode">🌙</span>
                    <span x-show="darkMode">☀️</span>
                </button>

                <a href="{{ route('login') }}"
                   class="hidden sm:inline-block font-bold text-slate-600 dark:text-slate-300 hover:text-emerald-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-lg transition">
                    Join Now
                </a>
            </div>

        </div>
    </nav>

    {{-- HERO --}}
    <section id="mission" class="max-w-7xl mx-auto px-6 pt-16 pb-12">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-sm font-bold mb-6">
                    🌍 Smart Food Rescue Platform
                </div>

                <h1 class="text-5xl md:text-7xl font-black leading-tight text-slate-900 dark:text-white">
                    Reduce Waste. <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500">
                        Share Food.
                    </span>
                    <br>
                    Save Lives.
                </h1>

                <p class="mt-6 text-lg md:text-xl text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl">
                    Zero Waste Orbit connects donors, volunteers and admins in one smart platform to rescue surplus food before it expires.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 mt-10">
                    <a href="{{ route('register') }}"
                       class="px-8 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-center shadow-xl transition">
                        🍱 Become a Donor
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-center shadow-xl transition">
                        🚚 Become a Volunteer
                    </a>
                </div>
            </div>

            {{-- SLIDER --}}
            <div class="relative">
                <div class="swiper mySwiper rounded-[2rem] overflow-hidden shadow-2xl h-[360px] md:h-[520px]">

                    <div class="swiper-wrapper">

                        <div class="swiper-slide relative">
                            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=2070"
                                 class="w-full h-full object-cover brightness-50">
                            <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
                                <h2 class="text-4xl font-black">Share Surplus Food</h2>
                                <p class="mt-3 text-white/80">Turn extra meals into hope for families.</p>
                            </div>
                        </div>

                        <div class="swiper-slide relative">
                            <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070"
                                 class="w-full h-full object-cover brightness-50">
                            <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
                                <h2 class="text-4xl font-black">Volunteer Pickup</h2>
                                <p class="mt-3 text-white/80">Nearby volunteers collect food safely.</p>
                            </div>
                        </div>

                        <div class="swiper-slide relative">
                            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1974"
                                 class="w-full h-full object-cover brightness-50">
                            <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
                                <h2 class="text-4xl font-black">Track Impact</h2>
                                <p class="mt-3 text-white/80">Monitor donations, pickups and food saved.</p>
                            </div>
                        </div>

                        <div class="swiper-slide relative">
                            <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?q=80&w=2070"
                                 class="w-full h-full object-cover brightness-50">
                            <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
                                <h2 class="text-4xl font-black">Build Community</h2>
                                <p class="mt-3 text-white/80">Together we reduce hunger and waste.</p>
                            </div>
                        </div>

                    </div>

                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>

                </div>
            </div>

        </div>

    </section>

    {{-- STATS --}}
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow border border-slate-200 dark:border-slate-800 text-center">
                <h2 class="text-4xl font-black text-emerald-600">
    <span data-counter="5000">0</span>+
</h2>
                <p class="mt-2 text-sm font-bold text-slate-500">Meals Saved</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow border border-slate-200 dark:border-slate-800 text-center">
                <h2 class="text-4xl font-black text-indigo-600">
    <span data-counter="1200">0</span>+
</h2>
                <p class="mt-2 text-sm font-bold text-slate-500">Volunteers</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow border border-slate-200 dark:border-slate-800 text-center">
                <h2 class="text-4xl font-black text-orange-500">
    <span data-counter="85">0</span>%
</h2>
                <p class="mt-2 text-sm font-bold text-slate-500">Waste Reduced</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow border border-slate-200 dark:border-slate-800 text-center">
                <h2 class="text-4xl font-black text-blue-600">
    <span data-counter="24">0</span>/7
</h2>
                <p class="mt-2 text-sm font-bold text-slate-500">Support</p>
            </div>

        </div>
    </section>

{{-- LIVE ACTIVITY FEED --}}
<section class="max-w-7xl mx-auto px-6 py-10">

    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-xl border border-slate-200 dark:border-slate-800 overflow-hidden">

        <div class="flex items-center justify-between mb-6">

            <div>
                <p class="text-emerald-600 font-black uppercase tracking-widest">
                    Live Activity
                </p>

                <h2 class="text-3xl font-black mt-2">
                    Real-Time Rescue Feed
                </h2>
            </div>

            <div class="flex items-center gap-2 text-emerald-500 font-bold">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                LIVE
            </div>

        </div>

        <div class="space-y-4">

            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                <div class="text-3xl">🍱</div>

                <div class="flex-1">
                    <h3 class="font-bold">Ahmed donated 20 meals</h3>
                    <p class="text-sm text-slate-500">2 minutes ago • Gujranwala</p>
                </div>

                <div class="text-emerald-500 font-bold">
                    Completed
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                <div class="text-3xl">🚚</div>

                <div class="flex-1">
                    <h3 class="font-bold">Sarah accepted pickup request</h3>
                    <p class="text-sm text-slate-500">5 minutes ago • Lahore</p>
                </div>

                <div class="text-indigo-500 font-bold">
                    Assigned
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                <div class="text-3xl">🎉</div>

                <div class="flex-1">
                    <h3 class="font-bold">Food delivery completed successfully</h3>
                    <p class="text-sm text-slate-500">12 minutes ago • Islamabad</p>
                </div>

                <div class="text-green-500 font-bold">
                    Delivered
                </div>
            </div>

        </div>

    </div>

</section>

{{-- TRUSTED PARTNERS --}}
<section class="max-w-7xl mx-auto px-6 py-16">

    <div class="text-center mb-10">

        <p class="text-emerald-600 font-black uppercase tracking-widest">
            Trusted By
        </p>

        <h2 class="text-4xl font-black mt-3">
            Restaurants • NGOs • Communities
        </h2>

    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow text-center">
            <div class="text-5xl">🍴</div>
            <h3 class="mt-4 font-black">Foodies Hub</h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow text-center">
            <div class="text-5xl">🏢</div>
            <h3 class="mt-4 font-black">Helping Hands NGO</h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow text-center">
            <div class="text-5xl">🥗</div>
            <h3 class="mt-4 font-black">Green Kitchen</h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow text-center">
            <div class="text-5xl">🌍</div>
            <h3 class="mt-4 font-black">Care Foundation</h3>
        </div>

    </div>

</section>


    {{-- FEATURES --}}
    <section id="features" class="max-w-7xl mx-auto px-6 py-20">

        <div class="text-center mb-14">
            <p class="text-emerald-600 font-black uppercase tracking-widest">Platform Features</p>
            <h2 class="text-4xl md:text-5xl font-black mt-3">
                Built for Real Food Rescue
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl shadow border border-slate-200 dark:border-slate-800">
                <div class="text-5xl mb-5">🔐</div>
                <h3 class="text-2xl font-black">OTP Verification</h3>
                <p class="mt-3 text-slate-500 dark:text-slate-400">
                    Secure pickup confirmation ensures only assigned volunteers collect food.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl shadow border border-slate-200 dark:border-slate-800">
                <div class="text-5xl mb-5">📍</div>
                <h3 class="text-2xl font-black">Map Navigation</h3>
                <p class="mt-3 text-slate-500 dark:text-slate-400">
                    Volunteers can open pickup locations directly through map directions.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 p-8 rounded-3xl shadow border border-slate-200 dark:border-slate-800">
                <div class="text-5xl mb-5">🔔</div>
                <h3 class="text-2xl font-black">Smart Notifications</h3>
                <p class="mt-3 text-slate-500 dark:text-slate-400">
                    Donors receive updates when food is approved, accepted, verified and completed.
                </p>
            </div>

        </div>

    </section>

{{-- INTRO VIDEO --}}
<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="relative overflow-hidden rounded-[2.5rem] shadow-2xl">

        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=2070"
             class="w-full h-[500px] object-cover brightness-50">

        <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">

            <div class="w-24 h-24 rounded-full bg-white/20 backdrop-blur-xl border border-white/20 flex items-center justify-center text-5xl animate-pulse">
                ▶
            </div>

            <h2 class="mt-8 text-5xl font-black text-white">
                Watch How It Works
            </h2>

            <p class="mt-4 text-white/80 text-lg max-w-2xl">
                Discover how Zero Waste Orbit rescues food, connects volunteers and helps communities in real-time.
            </p>

        </div>

    </div>

</section>


    {{-- HOW IT WORKS --}}
    <section id="how" class="max-w-7xl mx-auto px-6 py-20">

        <div class="bg-slate-900 rounded-[2.5rem] p-8 md:p-14 shadow-2xl">

            <div class="text-center mb-12">
                <p class="text-emerald-400 font-black uppercase tracking-widest">Simple Process</p>
                <h2 class="text-4xl md:text-5xl font-black text-white mt-3">
                    How It Works
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-white/10 rounded-3xl p-8 border border-white/10">
                    <div class="text-5xl mb-5">🍱</div>
                    <h3 class="text-2xl font-black text-white">1. Donor Lists Food</h3>
                    <p class="mt-3 text-slate-400">
                        Donor adds food details, image, location and expiry time.
                    </p>
                </div>

                <div class="bg-white/10 rounded-3xl p-8 border border-white/10">
                    <div class="text-5xl mb-5">✅</div>
                    <h3 class="text-2xl font-black text-white">2. Admin Approves</h3>
                    <p class="mt-3 text-slate-400">
                        Admin reviews listing and approves safe donations.
                    </p>
                </div>

                <div class="bg-white/10 rounded-3xl p-8 border border-white/10">
                    <div class="text-5xl mb-5">🚚</div>
                    <h3 class="text-2xl font-black text-white">3. Volunteer Delivers</h3>
                    <p class="mt-3 text-slate-400">
                        Volunteer accepts pickup, verifies OTP and completes delivery.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 py-20">

        <div class="rounded-[2.5rem] bg-gradient-to-r from-emerald-600 to-teal-600 p-10 md:p-16 text-white text-center shadow-2xl">

            <h2 class="text-4xl md:text-6xl font-black">
                Ready to Save Food?
            </h2>

            <p class="mt-5 text-emerald-100 text-lg max-w-2xl mx-auto">
                Join Zero Waste Orbit today and become part of a smarter, safer and more caring food donation network.
            </p>

            <a href="{{ route('register') }}"
               class="inline-block mt-10 bg-white text-emerald-700 px-10 py-4 rounded-full font-black shadow-xl hover:scale-105 transition">
                Start Now — It’s Free
            </a>

        </div>

    </section>

{{-- REVIEWS --}}
<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="text-center mb-14">

        <p class="text-emerald-600 font-black uppercase tracking-widest">
            Community Feedback
        </p>

        <h2 class="text-4xl md:text-5xl font-black mt-3">
            What People Say
        </h2>

        <p class="mt-4 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">
            Real feedback from donors, volunteers and organizations using Zero Waste Orbit.
        </p>

    </div>

    <div class="grid md:grid-cols-3 gap-6">

        {{-- REVIEW 1 --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-800 hover:-translate-y-1 transition">

            <div class="flex items-center gap-1 text-yellow-400 text-xl">
                ⭐ ⭐ ⭐ ⭐ ⭐
            </div>

            <p class="mt-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                “This platform helped our restaurant donate leftover food safely instead of wasting it.”
            </p>

            <div class="mt-8 flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-2xl">
                    👨‍🍳
                </div>

                <div>
                    <h4 class="font-black text-slate-900 dark:text-white">
                        Ahmed Raza
                    </h4>

                    <p class="text-sm text-slate-500">
                        Restaurant Owner
                    </p>
                </div>

            </div>

        </div>

        {{-- REVIEW 2 --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-800 hover:-translate-y-1 transition">

            <div class="flex items-center gap-1 text-yellow-400 text-xl">
                ⭐ ⭐ ⭐ ⭐ ⭐
            </div>

            <p class="mt-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                “The OTP verification system makes pickups secure and professional.”
            </p>

            <div class="mt-8 flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-2xl">
                    🚚
                </div>

                <div>
                    <h4 class="font-black text-slate-900 dark:text-white">
                        Sarah Khan
                    </h4>

                    <p class="text-sm text-slate-500">
                        Volunteer
                    </p>
                </div>

            </div>

        </div>

        {{-- REVIEW 3 --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-800 hover:-translate-y-1 transition">

            <div class="flex items-center gap-1 text-yellow-400 text-xl">
                ⭐ ⭐ ⭐ ⭐ ⭐
            </div>

            <p class="mt-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                “Zero Waste Orbit is one of the best smart food rescue systems we have seen.”
            </p>

            <div class="mt-8 flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-2xl">
                    🏢
                </div>

                <div>
                    <h4 class="font-black text-slate-900 dark:text-white">
                        Helping Hands NGO
                    </h4>

                    <p class="text-sm text-slate-500">
                        Community Partner
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

    {{-- CONTACT --}}
    <section id="contact" class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid md:grid-cols-2 gap-8 bg-white dark:bg-slate-900 rounded-[2.5rem] p-8 md:p-12 shadow border border-slate-200 dark:border-slate-800">

            <div>
                <p class="text-emerald-600 font-black uppercase tracking-widest">Contact</p>

                <h2 class="text-4xl font-black mt-3">
                    Get in Touch
                </h2>

                <p class="mt-5 text-slate-500 dark:text-slate-400 leading-relaxed">
                    Have a question or want to collaborate with Zero Waste Orbit?
                    We would love to hear from you.
                </p>

                <div class="mt-8 space-y-4">
                    <p class="font-bold text-slate-700 dark:text-slate-300">📧 contact@zerowasteorbit.com</p>
                    <p class="font-bold text-slate-700 dark:text-slate-300">📍 Gujranwala, Punjab, Pakistan</p>
                </div>
            </div>

            <form class="space-y-4">
                <input type="text" placeholder="Your Name"
                       class="w-full p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 outline-none focus:ring-2 focus:ring-emerald-500">

                <input type="email" placeholder="Your Email"
                       class="w-full p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 outline-none focus:ring-2 focus:ring-emerald-500">

                <textarea rows="4" placeholder="Your Message"
                          class="w-full p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 outline-none focus:ring-2 focus:ring-emerald-500"></textarea>

                <button type="button"
                        class="w-full p-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black">
                    Send Message
                </button>
            </form>

        </div>

    </section>

    <footer class="py-10 text-center text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800">
        © 2026 Zero Waste Orbit. Built to save food and support communities.
    </footer>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

document.addEventListener("DOMContentLoaded", () => {

    const counters = document.querySelectorAll("[data-counter]");

    counters.forEach(counter => {

        let start = 0;

        const end = parseInt(counter.dataset.counter);

        const speed = 25;

        const updateCounter = () => {

            start++;

            counter.innerText = start;

            if(start < end){
                setTimeout(updateCounter, speed);
            }

        };

        updateCounter();

    });

});

</script>
    <script>
        new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            }
        });
    </script>

</body>
</html>