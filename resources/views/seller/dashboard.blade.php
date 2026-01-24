<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="mt-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Seller Dashboard</h1>
                        <p class="mt-2 text-gray-400">Welcome to your seller dashboard!</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('seller.vehicles.create') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                            Add New Vehicle
                        </a>
                        <a href="{{ route('profile.edit') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition duration-200">
                            Edit Profile
                        </a>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-6">
                    <a href="{{ route('seller.vehicles') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Total Listings</h3>
                        <p class="text-3xl font-bold text-custom-red mt-2">{{ auth()->user()->vehicles()->count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">View all listings →</p>
                    </a>
                    <a href="{{ route('seller.vehicles') }}?status=active" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Active Listings</h3>
                        <p class="text-3xl font-bold text-green-400 mt-2">{{ auth()->user()->vehicles()->where('status', 'active')->count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">View active listings →</p>
                    </a>
                    <a href="{{ route('seller.inquiries') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Inquiries</h3>
                        <p class="text-3xl font-bold text-custom-red mt-2">{{ auth()->user()->receivedInquiries()->count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">View inquiries →</p>
                    </a>
                    <div class="bg-gray-700 p-4 rounded-lg border border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Total Views</h3>
                        <p class="text-3xl font-bold text-blue-400 mt-2">{{ number_format(auth()->user()->vehicles()->sum('views')) }}</p>
                        <p class="text-sm text-gray-400 mt-2">Total views across all listings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
