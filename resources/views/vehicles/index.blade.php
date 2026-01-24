<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700 p-6">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white">Vehicle Listings</h1>
                <p class="mt-2 text-gray-400">Browse our selection of quality vehicles</p>
            </div>

            <!-- Search and Filters -->
            <div class="bg-gray-700 p-6 rounded-lg border border-gray-600 mb-8">
                <form method="GET" action="{{ route('vehicles.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" 
                           class="px-4 py-2 bg-gray-800 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-custom-red">
                    
                    <select name="brand" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-custom-red">
                        <option value="">All Brands</option>
                        <option value="toyota" {{ request('brand') == 'toyota' ? 'selected' : '' }}>Toyota</option>
                        <option value="honda" {{ request('brand') == 'honda' ? 'selected' : '' }}>Honda</option>
                        <option value="ford" {{ request('brand') == 'ford' ? 'selected' : '' }}>Ford</option>
                        <option value="bmw" {{ request('brand') == 'bmw' ? 'selected' : '' }}>BMW</option>
                        <option value="mercedes" {{ request('brand') == 'mercedes' ? 'selected' : '' }}>Mercedes-Benz</option>
                        <option value="audi" {{ request('brand') == 'audi' ? 'selected' : '' }}>Audi</option>
                        <option value="volkswagen" {{ request('brand') == 'volkswagen' ? 'selected' : '' }}>Volkswagen</option>
                    </select>
                    
                    <select name="fuel_type" class="px-4 py-2 bg-gray-800 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-custom-red">
                        <option value="">All Fuel Types</option>
                        <option value="petrol" {{ request('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                        <option value="diesel" {{ request('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="electric" {{ request('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                        <option value="hybrid" {{ request('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="lpg" {{ request('fuel_type') == 'lpg' ? 'selected' : '' }}>LPG</option>
                    </select>
                    
                    <button type="submit" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                        Search
                    </button>
                </form>
            </div>

            <!-- Results -->
            <div class="mb-6">
                <p class="text-gray-400">Showing {{ $vehicles->count() }} of {{ $vehicles->total() }} vehicles</p>
            </div>

            <!-- Vehicle Grid -->
            @if($vehicles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($vehicles as $vehicle)
                <div class="bg-gray-800 rounded-lg shadow-md hover:shadow-xl transition duration-300 overflow-hidden border border-gray-700">
                    <div class="h-48 bg-gray-700 rounded-t-lg flex items-center justify-center">
                        @if($vehicle->primaryImage)
                            <img src="{{ $vehicle->primaryImage->image_path }}" alt="{{ $vehicle->title }}" class="w-full h-full object-cover rounded-t-lg">
                        @else
                            <svg class="w-16 h-16 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg text-white mb-2">{{ $vehicle->title }}</h3>
                        <p class="text-gray-400 text-sm mb-2">{{ $vehicle->brand }} • {{ $vehicle->model }} • {{ $vehicle->year }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-custom-red">${{ number_format($vehicle->price) }}</span>
                            <span class="text-sm text-gray-400">{{ number_format($vehicle->mileage) }} mi</span>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="bg-custom-red hover:bg-custom-red-dark text-white text-center font-medium py-2.5 rounded-lg transition duration-200 block">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $vehicles->links() }}
            </div>
            @else
            <!-- No Results Message -->
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M12 12h-.01M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-white mb-2">No vehicles found</h3>
                <p class="text-gray-400">Try adjusting your search or filters</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>