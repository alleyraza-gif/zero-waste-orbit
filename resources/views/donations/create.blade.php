<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Post Professional Food Listing') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-2xl sm:rounded-3xl p-12 border border-gray-100">
                
                <div class="flex items-center mb-10 border-b pb-6">
                    <span class="text-3xl mr-4">🍱</span>
                    <h3 class="text-2xl font-bold text-gray-800">Donation Details</h3>
                </div>

                <form action="{{ route('donations.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-8">
                        
                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-gray-700 uppercase">Food Item Name</label>
                            <div class="col-span-2">
                                <input type="text" name="food_name" class="w-full px-5 py-3 rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 shadow-sm" placeholder="e.g. Fresh Biryani" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-gray-700 uppercase">Add Food Image</label>
                            <div class="col-span-2">
                                <input type="file" name="food_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition cursor-pointer shadow-md">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-gray-700 uppercase">Quantity (Persons)</label>
                            <div class="col-span-2">
                                <input type="number" name="quantity" class="w-full px-5 py-3 rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 shadow-sm" placeholder="e.g. 15" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-gray-700 uppercase">Food Type</label>
                            <div class="col-span-2">
                                <select name="food_type" class="w-full px-5 py-3 rounded-2xl border-gray-200 bg-gray-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 shadow-sm">
                                    <option value="Veg">Vegetarian</option>
                                    <option value="Non-Veg">Non-Vegetarian</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-emerald-600 uppercase">Collection Deadline</label>
                            <div class="col-span-2">
                                <input type="datetime-local" name="collection_time" class="w-full px-5 py-3 rounded-2xl border-emerald-100 bg-emerald-50 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition duration-300 shadow-sm" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 items-center gap-4">
                            <label class="text-sm font-bold text-red-600 uppercase">Food Expiry Time</label>
                            <div class="col-span-2">
                                <input type="datetime-local" name="available_until" class="w-full px-5 py-3 rounded-2xl border-red-100 bg-red-50 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-100 transition duration-300 shadow-sm" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <label class="text-sm font-bold text-gray-700 uppercase pt-3">Special Instructions</label>
                            <div class="col-span-2">
                                <textarea name="description" rows="4" class="w-full px-5 py-3 rounded-3xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 shadow-sm" placeholder="e.g. Packaging details or specific entrance instructions..."></textarea>
                            </div>
                        </div>

                        <div class="mt-4 p-8 bg-gray-50 rounded-3xl border border-gray-200 border-dashed">
                           <div class="flex justify-between items-center mb-4">
                               <h4 class="font-bold text-gray-700 italic">📍 Automatic Pickup Location</h4>
                               <button type="button" onclick="getLocation()" class="text-xs font-bold bg-white border border-gray-300 px-4 py-2 rounded-full hover:bg-gray-100 shadow-sm transition">Refresh Location</button>
                           </div>
                           <div class="flex gap-4">
                                <input type="text" name="latitude" id="lat" placeholder="Latitude" readonly class="w-1/2 px-4 py-2 bg-white border-none rounded-xl shadow-inner text-gray-500 text-sm">
                                <input type="text" name="longitude" id="lng" placeholder="Longitude" readonly class="w-1/2 px-4 py-2 bg-white border-none rounded-xl shadow-inner text-gray-500 text-sm">
                           </div>
                        </div>

                        <div class="flex justify-center mt-12">
                            <button type="submit" style="
                                background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
                                color: white;
                                padding: 18px 60px;
                                border-radius: 50px;
                                font-weight: 800;
                                font-size: 1.2rem;
                                border: 4px solid #1d4ed8;
                                cursor: pointer;
                                display: flex;
                                align-items: center;
                                gap: 15px;
                                box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4);
                                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                            " onmouseover="this.style.transform='translateY(-5px) scale(1.02)'" onmouseout="this.style.transform='translateY(0) scale(1)'">
                                <span>🚀</span>
                                <span>Submit Listing</span>
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('lat').value = position.coords.latitude;
                    document.getElementById('lng').value = position.coords.longitude;
                });
            }
        }
        window.onload = getLocation;
    </script>
</x-app-layout>