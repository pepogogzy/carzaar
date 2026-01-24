<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Manage Vehicles</h1>
                        <p class="mt-2 text-gray-400">Review and manage all vehicle listings</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition duration-200">
                        Back to Dashboard
                    </a>
                </div>
            </div>
            
            <div class="p-6">
                <div class="bg-gray-700 rounded-lg border border-gray-600 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-600">
                            <thead class="bg-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Seller</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Views</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Listed</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-700 divide-y divide-gray-600">
                                @foreach($vehicles as $vehicle)
                                    <tr class="hover:bg-gray-600 transition-colors cursor-pointer" onclick="window.location.href='/vehicles/{{ $vehicle->id }}'">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    @if($vehicle->images->count() > 0)
                                                        @php
                                                            $imagePath = $vehicle->images->first()->image_path;
                                                            // Handle both full URLs and storage paths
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ number_format($vehicle->views) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $vehicle->created_at->format('M j, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>