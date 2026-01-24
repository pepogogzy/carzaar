@php use Illuminate\Support\Facades\Storage; @endphp
<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Saved Vehicles</h1>
                        <p class="mt-2 text-gray-400">View and manage your saved vehicle listings</p>
                    </div>
                    <a href="{{ route('vehicles.index') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                        Browse All Vehicles
                    </a>
                </div>
            </div>
            
            <div class="p-6">
                @if($wishlistItems->count() > 0)
                    <div class="bg-gray-700 rounded-lg border border-gray-600 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-600">
                                <thead class="bg-gray-600">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Vehicle</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Seller</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Listed</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-gray-700 divide-y divide-gray-600">
                                    @foreach($wishlistItems as $vehicle)
                                        <tr class="hover:bg-gray-600 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap cursor-pointer" onclick="window.location.href='{{ route('vehicles.show', $vehicle) }}'">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        @if($vehicle->images->count() > 0)
                                                            @php
                                                                $imagePath = $vehicle->images->first()->image_path;
                                                                if (str_starts_with($imagePath, 'http')) {
                                                                    $imageUrl = $imagePath;
                                                                } elseif (str_starts_with($imagePath, '/storage/')) {
                                                                    $imageUrl = $imagePath;
                                                                } else {
                                                                    $imageUrl = Storage::url($imagePath);
                                                                }
                                                            @endphp
                                                            <img src="{{ $imageUrl }}" 
                                                                 alt="{{ $vehicle->make }} {{ $vehicle->model }}" 
                                                                 class="h-10 w-10 rounded object-cover"
                                                                 onerror="this.src='/storage/default_car_icon.png';">
                                                        @else
                                                            <img src="/storage/default_car_icon.png" 
                                                                 alt="{{ $vehicle->make }} {{ $vehicle->model }}" 
                                                                 class="h-10 w-10 rounded object-cover">
                                                        @endif
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-white">{{ $vehicle->make }} {{ $vehicle->model }}</div>
                                                        <div class="text-sm text-gray-400">{{ $vehicle->year }} • {{ $vehicle->mileage }} miles</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-white">{{ $vehicle->user->name }}</div>
                                                <div class="text-sm text-gray-400">{{ $vehicle->user->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">${{ number_format($vehicle->price) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $vehicle->status == 'active' ? 'bg-green-100 text-green-800' : 
                                                       ($vehicle->status == 'sold' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                    {{ ucfirst($vehicle->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $vehicle->created_at->format('M j, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                                <form action="{{ route('wishlist.toggle', $vehicle) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-red-400 hover:text-red-300 font-medium" onclick="return confirm('Remove this vehicle from your saved list?')">
                                                        Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-white">No saved vehicles</h3>
                        <p class="mt-1 text-gray-400">Start browsing and save vehicles you're interested in.</p>
                        <div class="mt-6">
                            <a href="{{ route('vehicles.index') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                                Browse Vehicles
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>