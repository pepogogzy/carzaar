<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">Add New Vehicle</h1>
                <p class="mt-2 text-gray-400">List your vehicle for sale</p>

                <form action="{{ route('seller.vehicles.store') }}" method="POST" class="mt-6 space-y-6" enctype="multipart/form-data" onsubmit="console.log('Form submitted'); return true;">
        @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Title</label>
                            <input type="text" name="title" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Price</label>
                            <input type="number" name="price" step="0.01" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Brand</label>
                            <select name="brand_id" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Model</label>
                            <input type="text" name="model" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('model')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Year</label>
                            <input type="number" name="year" min="1900" max="{{ date('Y') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('year')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Mileage</label>
                            <input type="number" name="mileage" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('mileage')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Horse Power</label>
                            <input type="number" name="horse_power" min="0" max="2000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 150">
                            @error('horse_power')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Engine Displacement (cc)</label>
                            <input type="number" name="engine_displacement" min="0" max="10000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 2000">
                            @error('engine_displacement')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Fuel Type</label>
                            <select name="fuel_type" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Fuel Type</option>
                                <option value="petrol">Petrol</option>
                                <option value="diesel">Diesel</option>
                                <option value="electric">Electric</option>
                                <option value="hybrid">Hybrid</option>
                                <option value="lpg">LPG</option>
                            </select>
                            @error('fuel_type')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Transmission</label>
                            <select name="transmission" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Transmission</option>
                                <option value="manual">Manual</option>
                                <option value="automatic">Automatic</option>
                                <option value="semi-automatic">Semi-automatic</option>
                            </select>
                            @error('transmission')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Color</label>
                            <input type="text" name="color" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('color')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Location</label>
                            <input type="text" name="location" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('location')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Doors</label>
                            <input type="number" name="doors" min="2" max="5" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('doors')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Seats</label>
                            <input type="number" name="seats" min="2" max="9" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('seats')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Description</label>
                        <textarea name="description" rows="4" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="Describe your vehicle's condition, features, history, etc." required></textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Images</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-600 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center items-center">
                                    <label class="relative cursor-pointer bg-blue-500 text-white rounded-md font-medium hover:bg-blue-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-1.5 py-1">
                                        <span>Upload files</span>
                                        <input type="file" name="images[]" class="sr-only" multiple accept="image/*" onchange="previewImages(event)">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB (Max 10 images)</p>
                                @error('images')
                                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Image Preview Container -->
                        <div id="imagePreview" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="request_featured" id="request_featured" class="h-4 w-4 text-custom-red bg-gray-700 border-gray-600 rounded focus:ring-custom-red focus:ring-2">
                        <label for="request_featured" class="ml-2 block text-sm text-gray-300">
                            Request featured status for this vehicle
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('seller.dashboard') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition duration-200 mr-4">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-custom-red text-white rounded-lg hover:bg-custom-red-dark transition duration-200" onclick="console.log('Submit button clicked');">
                            List Vehicle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImages(event) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';

            const files = event.target.files;

            if (files.length > 10) {
                alert('You can only upload a maximum of 10 images.');
                event.target.value = '';
                return;
            }

            for (let i = 0; i < files.length; i++) {
                const file = files[i];

                if (file.size > 10 * 1024 * 1024) {
                    alert('Image ' + file.name + ' is larger than 10MB.');
                    continue;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative group';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-32 object-cover rounded-lg';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity';
                    removeBtn.innerHTML = '×';
                    removeBtn.onclick = function() {
                        div.remove();
                    };

                    div.appendChild(img);
                    div.appendChild(removeBtn);
                    preview.appendChild(div);
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
