<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">

            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Reset Password
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Enter your new password below.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Email
                    </label>
                    <input type="email" name="email" value="{{ old('email', $request->email) }}" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">
                        New Password
                    </label>
                    <input type="password" name="password" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>
                    <input type="password" name="password_confirmation" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div class="mt-6">
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold transition">
                        Reset Password
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-guest-layout>