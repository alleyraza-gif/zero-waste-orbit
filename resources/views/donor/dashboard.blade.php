@extends('layouts.app')

@section('content')

@if(session('success'))

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 3000,
    background: '#1e293b',
    color: '#fff'
});
</script>

@endif
<div class="min-h-screen px-3 sm:px-4 md:px-6 py-4 md:py-6 overflow-x-hidden">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                Donor Dashboard
            </h1>

            <p class="text-gray-500 dark:text-gray-400 mt-1">
                Welcome back, {{ auth()->user()->name }}
            </p>
        </div>

        {{-- ADD FOOD BUTTON --}}
        <a href="{{ route('donor.create') }}"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl
           bg-gradient-to-r from-indigo-600 to-purple-600
           hover:from-indigo-700 hover:to-purple-700
           text-white font-semibold shadow-lg transition duration-300">

            <span class="text-xl">＋</span>
            Add Food

        </a>

    </div>

    {{-- PROFESSIONAL STATS --}}
    <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-3 md:gap-5 mb-8 md:mb-10">

        {{-- TOTAL --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow border border-gray-100 dark:border-slate-700">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Total
                    </p>

                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mt-2">
                        {{ $total }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-2xl">
                    📦
                </div>

            </div>
        </div>

        {{-- ACTIVE --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow border border-gray-100 dark:border-slate-700">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Active
                    </p>

                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $active }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-green-100 dark:bg-green-900 flex items-center justify-center text-2xl">
                    ✅
                </div>

            </div>
        </div>

        {{-- PENDING --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow border border-gray-100 dark:border-slate-700">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Pending
                    </p>

                    <h2 class="text-3xl font-bold text-yellow-500 mt-2">
                        {{ $pending }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center text-2xl">
                    ⏳
                </div>

            </div>
        </div>

        {{-- COMPLETED --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow border border-gray-100 dark:border-slate-700">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Completed
                    </p>

                    <h2 class="text-3xl font-bold text-blue-500 mt-2">
                        {{ $completed }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-2xl">
                    🎉
                </div>

            </div>
        </div>

        {{-- EXPIRED --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow border border-gray-100 dark:border-slate-700">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Expired
                    </p>

                    <h2 class="text-3xl font-bold text-red-500 mt-2">
                        {{ $expired }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-red-100 dark:bg-red-900 flex items-center justify-center text-2xl">
                    ❌
                </div>

            </div>
        </div>

    </div>

    {{-- EXPIRING ALERT --}}
    @if($expiringSoon->count())
    <div class="mb-8 bg-yellow-100 dark:bg-yellow-900 border border-yellow-300 dark:border-yellow-700 text-yellow-800 dark:text-yellow-200 px-5 py-4 rounded-2xl shadow">

        ⚠️
        <span class="font-semibold">
            {{ $expiringSoon->count() }}
        </span>

        listing(s) are expiring within 6 hours!

    </div>
    @endif

    {{-- TITLE --}}
    <div class="flex items-center justify-between mb-6">

        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            🍽 My Food Listings
        </h2>

    </div>

    {{-- SEARCH + FILTER --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-5 mb-8 border border-gray-100 dark:border-slate-700">

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">

            {{-- SEARCH --}}
            <div>

                <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    Search Listing
                </label>

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search food..."
                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">

            </div>

            {{-- FILTER --}}
            <div>

                <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    Filter Status
                </label>

                <select
                    id="statusFilter"
                    class="w-full mt-2 px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">

                    <option value="all">All Listings</option>
                    <option value="approved">Active</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="expired">Expired</option>

                </select>

            </div>

            {{-- TOTAL --}}
            <div class="flex items-end">

                <div class="w-full bg-indigo-600 text-white rounded-2xl px-5 py-4 shadow-lg">

                    <p class="text-sm opacity-80">
                        Total Listings
                    </p>

                    <h2 class="text-3xl font-bold mt-1">
                        {{ $total }}
                    </h2>

                </div>

            </div>

        </div>

    </div>

    {{-- FOOD LISTINGS --}}
    @if($foods->count())

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">

        @foreach($foods as $food)

        <div
class="food-card group bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-lg hover:shadow-2xl transition duration-300"
data-name="{{ strtolower($food->food_name) }}"
data-status="{{ $food->status }}">

    {{-- IMAGE --}}
    <div class="relative h-56 overflow-hidden">

        @if($food->food_image)
            <img src="{{ asset('storage/'.$food->food_image) }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-6xl">
                🍱
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

        {{-- STATUS --}}
        <div class="absolute top-4 right-4">
            @if($food->status == 'pending')
                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-xs font-black shadow">
                    ⏳ Pending
                </span>
            @elseif($food->status == 'approved')
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-xs font-black shadow">
                    ✅ Active
                </span>
            @elseif($food->status == 'completed')
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-xs font-black shadow">
                    🎉 Completed
                </span>
            @elseif($food->status == 'assigned')
                <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-xs font-black shadow">
                    🚚 Assigned
                </span>
            @else
                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-xs font-black shadow">
                    ❌ Expired
                </span>
            @endif
        </div>

        {{-- TITLE ON IMAGE --}}
        <div class="absolute bottom-4 left-4 right-4">
            <h3 class="text-3xl font-black text-white">
                {{ $food->food_name }}
            </h3>
            <p class="text-white/80 text-sm">
                Food Donation
            </p>
        </div>

    </div>

    {{-- BODY --}}
    <div class="p-5 space-y-5">

        {{-- INFO GRID --}}
        <div class="grid grid-cols-1 gap-3">

            <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl px-4 py-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center">
                    📦
                </div>
                <div>
                    <p class="text-xs text-slate-400">Quantity</p>
                    <h4 class="font-bold text-slate-800 dark:text-white">{{ $food->quantity }}</h4>
                </div>
            </div>

            <div class="flex items-start gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl px-4 py-3">
                <div class="w-10 h-10 rounded-xl bg-pink-100 dark:bg-pink-900/40 flex items-center justify-center">
                    📍
                </div>
                <div>
                    <p class="text-xs text-slate-400">Pickup Address</p>
                    <h4 class="font-bold text-slate-800 dark:text-white leading-relaxed">{{ $food->address }}</h4>
                </div>
            </div>

            <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl px-4 py-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center">
                    ⏰
                </div>
                <div>
                    <p class="text-xs text-slate-400">Available Till</p>
                    <h4 class="font-bold text-slate-800 dark:text-white">
                        {{ \Carbon\Carbon::parse($food->available_to)->format('d M Y - h:i A') }}
                    </h4>
                </div>
            </div>

        </div>

        {{-- OTP --}}
        @if($food->status === 'assigned' && $food->pickup_otp)
            <div class="rounded-2xl overflow-hidden border border-indigo-300 dark:border-indigo-700">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-4 py-3">
                    <p class="text-indigo-100 text-xs font-bold">🔐 Pickup OTP</p>
                    <h2 class="text-3xl font-black tracking-[8px] text-white mt-1">
                        {{ $food->pickup_otp }}
                    </h2>
                </div>

                @if($food->otp_verified_at)
                    <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 px-4 py-3 text-sm font-bold">
                        ✅ OTP Verified
                    </div>
                @endif
            </div>
        @endif

        {{-- FOOTER --}}
        <div class="pt-4 border-t border-slate-200 dark:border-slate-700">

            <div class="flex items-center justify-between gap-3 mb-4">
                <p class="text-xs text-slate-400">
                    Posted {{ $food->created_at->diffForHumans() }}
                </p>

                <div class="text-2xl">
                    🍽
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2">

                <a href="{{ route('donor.edit', $food->id) }}"
                   class="text-center rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white py-2.5 text-xs font-black transition">
                    ✏️ Edit
                </a>

                <button
                    onclick="openModal(
                    '{{ $food->food_name }}',
                    '{{ $food->quantity }}',
                    '{{ $food->address }}',
                    '{{ $food->status }}',
                    '{{ \Carbon\Carbon::parse($food->available_from)->format('d M Y - h:i A') }}',
                    '{{ \Carbon\Carbon::parse($food->available_to)->format('d M Y - h:i A') }}',
                    '{{ $food->food_image ? asset('storage/'.$food->food_image) : '' }}'
                    )"
                    class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 text-xs font-black transition">
                    👁 Details
                </button>

                <form action="{{ route('donor.delete', $food->id) }}"
                      method="POST"
                      onsubmit="return confirmDelete(event)">
                    @csrf
                    @method('DELETE')

                    <button class="w-full rounded-xl bg-red-500 hover:bg-red-600 text-white py-2.5 text-xs font-black transition">
                        🗑 Delete
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>
        @endforeach

    </div>

    @else

    {{-- EMPTY --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-10 text-center shadow">

        <div class="text-6xl mb-5">
            🍱
        </div>

        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            No Food Listings Yet
        </h2>

        <p class="text-gray-500 dark:text-gray-400 mt-3">
            Start helping the community by adding your first food donation.
        </p>

        <a href="{{ route('donor.create') }}"
           class="inline-block mt-6 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-semibold transition">

            ➕ Add Food Listing

        </a>

    </div>

    @endif

</div>

{{-- SEARCH SCRIPT --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');

    const cards = document.querySelectorAll('.food-card');

    function filterCards() {

        const search = searchInput.value.toLowerCase();
        const status = statusFilter.value;

        cards.forEach(card => {

            const name = card.dataset.name;
            const cardStatus = card.dataset.status;

            const matchesSearch = name.includes(search);

            const matchesStatus =
                status === 'all' || cardStatus === status;

            if (matchesSearch && matchesStatus) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }

        });

    }

    searchInput.addEventListener('keyup', filterCards);
    statusFilter.addEventListener('change', filterCards);

});

</script>
{{-- VIEW DETAILS MODAL --}}
<div id="foodModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-3 py-4">

    <div class="relative bg-white dark:bg-slate-900 rounded-3xl
                w-full max-w-xl max-h-[82vh]
                overflow-y-auto shadow-2xl border border-slate-200 dark:border-slate-700">

        {{-- CLOSE --}}
        <button onclick="closeModal()"
                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full
                bg-white/90 dark:bg-slate-800 text-slate-700 dark:text-white
                hover:bg-red-500 hover:text-white shadow transition">
            ✕
        </button>

        {{-- IMAGE --}}
        <div class="relative">
            <img id="modalImage"
                 src=""
                 class="w-full h-48 sm:h-56 object-cover">

            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

            <div class="absolute bottom-4 left-5 right-12">
                <h2 id="modalFoodName"
                    class="text-2xl sm:text-3xl font-black text-white">
                </h2>

                <p class="text-white/80 text-sm">
                    Food Donation Listing
                </p>
            </div>
        </div>

        {{-- BODY --}}
        <div class="p-5 space-y-4">

            <div class="grid grid-cols-1 gap-3">

                <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center">
                        📦
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Quantity</p>
                        <h3 id="modalQuantity" class="font-bold text-slate-800 dark:text-white"></h3>
                    </div>
                </div>

                <div class="flex items-start gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <div class="w-10 h-10 rounded-xl bg-pink-100 dark:bg-pink-900/40 flex items-center justify-center">
                        📍
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Address</p>
                        <h3 id="modalAddress" class="font-bold text-slate-800 dark:text-white leading-relaxed"></h3>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center">
                        📌
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Status</p>
                        <h3 id="modalStatus" class="font-bold text-slate-800 dark:text-white"></h3>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                <div class="bg-slate-100 dark:bg-slate-800 rounded-2xl p-4">
                    <p class="text-xs text-slate-400">Available From</p>
                    <h3 id="modalFrom" class="font-bold text-slate-800 dark:text-white mt-1"></h3>
                </div>

                <div class="bg-slate-100 dark:bg-slate-800 rounded-2xl p-4">
                    <p class="text-xs text-slate-400">Available To</p>
                    <h3 id="modalTo" class="font-bold text-slate-800 dark:text-white mt-1"></h3>
                </div>

            </div>

        </div>

    </div>

</div>

{{-- MODAL SCRIPT --}}
<script>

function openModal(name, quantity, address, status, from, to, image)
{
    document.getElementById('foodModal').classList.remove('hidden');
    document.getElementById('foodModal').classList.add('flex');

    document.getElementById('modalFoodName').innerText = name;
    document.getElementById('modalQuantity').innerText = quantity;
    document.getElementById('modalAddress').innerText = address;
    document.getElementById('modalStatus').innerText = status;
    document.getElementById('modalFrom').innerText = from;
    document.getElementById('modalTo').innerText = to;

    if(image){
        document.getElementById('modalImage').src = image;
    }
}

function closeModal()
{
    document.getElementById('foodModal').classList.add('hidden');
    document.getElementById('foodModal').classList.remove('flex');
}

</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(event)
{
    event.preventDefault();

    let form = event.target;

    Swal.fire({
        title: 'Delete Listing?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {

        if (result.isConfirmed) {
            form.submit();
        }

    });
}
</script>
@endsection