<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="mt-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Buyer Dashboard</h1>
                        <p class="mt-2 text-gray-400">Welcome to your buyer dashboard!</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('profile.edit') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition duration-200">
                            Edit Profile
                        </a>
                        <a href="{{ route('buyer.wishlist') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                            View Wishlist
                        </a>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-700 p-4 rounded-lg border border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Saved Vehicles</h3>
                        <p class="text-3xl font-bold text-custom-red mt-2">
                            {{ auth()->user()->wishlistVehicles()->count() ?? 0 }}
                        </p>
                        <p class="text-sm text-gray-400 mt-2">Vehicles in your wishlist</p>
                    </div>

                    <a href="{{ route('inquiries.index') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Inquiries Sent</h3>
                        <p class="text-3xl font-bold text-blue-400 mt-2">
                            {{ auth()->user()->inquiries()->count() ?? 0 }}
                        </p>
                        <p class="text-sm text-gray-400 mt-2">View your inquiries →</p>
                    </a>

                    <div class="bg-gray-700 p-4 rounded-lg border border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Recent Searches</h3>
                        <p class="text-3xl font-bold text-green-400 mt-2">
                            {{ isset($recentSearchCount) ? $recentSearchCount : 0 }}
                        </p>
                        <p class="text-sm text-gray-400 mt-2">Searches from your recent activity</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
