<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="mt-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Your Listings</h1>
                        @if(request('status') === 'active')
                            <p class="text-sm text-gray-400 mt-1">Showing active listings only</p>
                        @endif
                    </div>
                    <a href="{{ route('seller.vehicles.create') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                        Add New Vehicle
                    </a>
                </div>

                @if(auth()->user()->vehicles()->count() > 0)
                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Images</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                <?php
                                $vehiclesQuery = auth()->user()->vehicles()->latest();
                                if (request('status') === 'active') {
                                    $vehiclesQuery->where('status', 'active');
                                }
                                $vehicles = $vehiclesQuery->get();
                                ?>
                                @foreach($vehicles as $vehicle)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                @if($vehicle->primaryImage)
                                                    <img src="{{ $vehicle->primaryImage->image_path }}" alt="{{ $vehicle->title }}" class="h-12 w-12 rounded object-cover mr-4">
                                                @else
                                                    <div class="h-12 w-12 bg-gray-700 rounded mr-4 flex items-center justify-center">
                                                        <svg class="h-6 w-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="text-sm font-medium text-white">{{ $vehicle->title }}</div>
                                                    <div class="text-sm text-gray-400">{{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-white">${{ number_format($vehicle->price) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $vehicle->status === 'active' ? 'bg-green-900 text-green-200' : 'bg-gray-900 text-gray-400' }}">
                                                {{ ucfirst($vehicle->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="text-sm text-white">{{ $vehicle->images->count() }}/10</span>
                                                @if($vehicle->images->count() < 10)
                                                    <a href="{{ route('seller.vehicles.images.index', $vehicle) }}" class="ml-2 text-blue-400 hover:text-blue-300 text-sm">
                                                        Add Images
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('vehicles.show', $vehicle) }}" class="text-blue-400 hover:text-blue-300">View</a>
                                            <a href="{{ route('seller.vehicles.edit', $vehicle) }}" class="text-yellow-400 hover:text-yellow-300">Edit</a>
                                            <a href="{{ route('seller.vehicles.images.index', $vehicle) }}" class="text-green-400 hover:text-green-300">Manage Images</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="mt-6 text-center py-12">
                        <svg class="w-16 h-16 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2V2M7 7h10"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-white mb-2">No vehicles listed yet</h3>
                        <p class="text-gray-400 mb-4">Start by adding your first vehicle for sale</p>
                        <a href="{{ route('seller.vehicles.create') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                            Add Your First Vehicle
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
