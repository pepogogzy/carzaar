<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">Add New Vehicle</h1>
                <p class="mt-2 text-gray-400">List your vehicle for sale</p>

                <form action="{{ route('seller.vehicles.store') }}" method="POST" class="mt-6 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('title')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Price</label>
                            <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('price')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Brand</label>
                            <select name="brand_id" required class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red">
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Model</label>
                            <input type="text" name="model" value="{{ old('model') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('model')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Year</label>
                            <input type="number" name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('year')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Mileage</label>
                            <input type="number" name="mileage" value="{{ old('mileage') }}" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('mileage')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Horse Power</label>
                            <input type="number" name="horse_power" value="{{ old('horse_power') }}" min="0" max="2000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 150">
                            @error('horse_power')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Engine Displacement (cc)</label>
                            <input type="number" name="engine_displacement" value="{{ old('engine_displacement') }}" min="0" max="10000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 2000">
                            @error('engine_displacement')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Fuel Type</label>
                            <select name="fuel_type" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Fuel Type</option>
                                <option value="petrol" {{ old('fuel_type') === 'petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="diesel" {{ old('fuel_type') === 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="hybrid" {{ old('fuel_type') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                <option value="electric" {{ old('fuel_type') === 'electric' ? 'selected' : '' }}>Electric</option>
                            </select>
                            @error('fuel_type')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Transmission</label>
                            <select name="transmission" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Transmission</option>
                                <option value="manual" {{ old('transmission') === 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automatic" {{ old('transmission') === 'automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                            @error('transmission')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Color</label>
                            <input type="text" name="color" value="{{ old('color') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('color')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Doors</label>
                            <select name="doors" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Doors</option>
                                <option value="2" {{ old('doors') == 2 ? 'selected' : '' }}>2</option>
                                <option value="3" {{ old('doors') == 3 ? 'selected' : '' }}>3</option>
                                <option value="4" {{ old('doors') == 4 ? 'selected' : '' }}>4</option>
                                <option value="5" {{ old('doors') == 5 ? 'selected' : '' }}>5</option>
                            </select>
                            @error('doors')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Seats</label>
                            <select name="seats" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Seats</option>
                                <option value="2" {{ old('seats') == 2 ? 'selected' : '' }}>2</option>
                                <option value="4" {{ old('seats') == 4 ? 'selected' : '' }}>4</option>
                                <option value="5" {{ old('seats') == 5 ? 'selected' : '' }}>5</option>
                                <option value="6" {{ old('seats') == 6 ? 'selected' : '' }}>6</option>
                                <option value="7" {{ old('seats') == 7 ? 'selected' : '' }}>7</option>
                                <option value="8" {{ old('seats') == 8 ? 'selected' : '' }}>8</option>
                            </select>
                            @error('seats')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Location</label>
                            <input type="text" name="location" value="{{ old('location') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('location')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Status</label>
                            <select name="status" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Description</label>
                        <textarea name="description" rows="6" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>{{ old('description') }}</textarea>
                        @error('description')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Info box about images -->
                    <div class="bg-blue-900 bg-opacity-50 border border-blue-500 rounded-lg p-4">
                        <div class="flex">
                            <svg class="h-5 w-5 text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-blue-400">Add images after creating the vehicle</h3>
                                <p class="mt-1 text-sm text-blue-300">You'll be able to upload up to 10 images after the vehicle is created on the edit page.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Request Section -->
                    <div class="bg-gray-700 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Featured Vehicle Request</h3>
                        <div class="flex items-center">
                            <input type="checkbox" id="request_featured" name="request_featured" class="h-4 w-4 text-custom-red focus:ring-custom-red border-gray-300 rounded" {{ old('request_featured') ? 'checked' : '' }}>
                            <label for="request_featured" class="ml-2 block text-sm text-gray-300">
                                Request this vehicle to be featured on the homepage
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">Featured vehicles get priority placement and increased visibility.</p>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('seller.vehicles') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-custom-red text-white rounded-lg hover:bg-custom-red-dark transition duration-200">
                            Create Vehicle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
