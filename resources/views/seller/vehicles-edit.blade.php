<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">Edit Vehicle</h1>
                <p class="mt-2 text-gray-400">Update your vehicle listing</p>

                <form action="{{ route('seller.vehicles.update', $vehicle) }}" method="POST" class="mt-6 space-y-6" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300">Title</label>
                            <input type="text" name="title" value="{{ $vehicle->title }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Price</label>
                            <input type="number" name="price" value="{{ $vehicle->price }}" step="0.01" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Brand</label>
                            <select name="brand_id" required class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red">
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected((int)$selectedBrandId === (int)$brand->id)>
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
                            <input type="text" name="model" value="{{ $vehicle->model }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('model')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Year</label>
                            <input type="number" name="year" value="{{ $vehicle->year }}" min="1900" max="{{ date('Y') }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('year')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Mileage</label>
                            <input type="number" name="mileage" value="{{ $vehicle->mileage }}" min="0" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('mileage')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Horse Power</label>
                            <input type="number" name="horse_power" value="{{ $vehicle->horse_power ?? '' }}" min="0" max="2000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 150">
                            @error('horse_power')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Engine Displacement (cc)</label>
                            <input type="number" name="engine_displacement" value="{{ $vehicle->engine_displacement ?? '' }}" min="0" max="10000" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" placeholder="e.g., 2000">
                            @error('engine_displacement')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Fuel Type</label>
                            <select name="fuel_type" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Fuel Type</option>
                                <option value="petrol" {{ $vehicle->fuel_type === 'petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="diesel" {{ $vehicle->fuel_type === 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="hybrid" {{ $vehicle->fuel_type === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                <option value="electric" {{ $vehicle->fuel_type === 'electric' ? 'selected' : '' }}>Electric</option>
                            </select>
                            @error('fuel_type')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Transmission</label>
                            <select name="transmission" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Transmission</option>
                                <option value="manual" {{ $vehicle->transmission === 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automatic" {{ $vehicle->transmission === 'automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                            @error('transmission')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Color</label>
                            <input type="text" name="color" value="{{ $vehicle->color }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('color')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Doors</label>
                            <select name="doors" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Doors</option>
                                <option value="2" {{ $vehicle->doors === 2 ? 'selected' : '' }}>2</option>
                                <option value="3" {{ $vehicle->doors === 3 ? 'selected' : '' }}>3</option>
                                <option value="4" {{ $vehicle->doors === 4 ? 'selected' : '' }}>4</option>
                                <option value="5" {{ $vehicle->doors === 5 ? 'selected' : '' }}>5</option>
                            </select>
                            @error('doors')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Seats</label>
                            <select name="seats" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                                <option value="">Select Seats</option>
                                <option value="2" {{ $vehicle->seats === 2 ? 'selected' : '' }}>2</option>
                                <option value="4" {{ $vehicle->seats === 4 ? 'selected' : '' }}>4</option>
                                <option value="5" {{ $vehicle->seats === 5 ? 'selected' : '' }}>5</option>
                                <option value="6" {{ $vehicle->seats === 6 ? 'selected' : '' }}>6</option>
                                <option value="7" {{ $vehicle->seats === 7 ? 'selected' : '' }}>7</option>
                                <option value="8" {{ $vehicle->seats === 8 ? 'selected' : '' }}>8</option>
                            </select>
                            @error('seats')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Location</label>
                            <input type="text" name="location" value="{{ $vehicle->location }}" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>
                            @error('location')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Status</label>
                            <select name="status" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red">
                                <option value="active" {{ $vehicle->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $vehicle->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Description</label>
                        <textarea name="description" rows="6" class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red" required>{{ $vehicle->description }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-4">Current Images</label>
                        @if($vehicle->images->count() > 0)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6" id="currentImages">
                                @foreach($vehicle->images->sortBy('image_order') as $image)
                                    <div class="relative group" data-image-id="{{ $image->id }}">
                                        <img src="{{ $image->image_path }}" alt="Vehicle image" class="w-full h-32 object-cover rounded-lg">

                                        <div class="absolute inset-0 bg-black bg-opacity-50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-2">
                                            @if(!$image->is_primary)
                                                <button type="button" class="set-primary-btn bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600" data-image-id="{{ $image->id }}">
                                                    Set Primary
                                                </button>
                                            @endif
                                            <button type="button" class="remove-image-btn bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600" data-image-id="{{ $image->id }}">
                                                Remove
                                            </button>
                                        </div>

                                        @if($image->is_primary)
                                            <div class="absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded text-xs">
                                                Primary
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-400 mb-6">No images uploaded yet.</p>
                        @endif

                        <label class="block text-sm font-medium text-gray-300">Add New Images</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-600 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center items-center">
                                    <label class="relative cursor-pointer bg-blue-500 text-white rounded-md font-medium hover:bg-blue-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-1.5 py-1">
                                        <span>Upload files</span>
                                        <input type="file" name="images[]" class="sr-only" multiple accept="image/*" onchange="previewNewImages(event)">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB (Max 10 images total)</p>
                                @error('images')
                                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- New Image Preview Container -->
                        <div id="newImagePreview" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                    </div>

                    <!-- Featured Request Section -->
                    <div class="bg-gray-700 rounded-lg p-6 mt-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Featured Vehicle Request</h3>
                        <div class="flex items-center">
                            <input type="checkbox" id="request_featured" name="request_featured" class="h-4 w-4 text-custom-red focus:ring-custom-red border-gray-300 rounded">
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
                            Update Vehicle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Remove image functionality
            document.querySelectorAll('.remove-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.getAttribute('data-image-id');
                    if (confirm('Are you sure you want to remove this image?')) {
                        fetch(`/seller/vehicles/{{ $vehicle->id }}/images/${imageId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                const imageElement = document.querySelector(`.relative.group[data-image-id="${imageId}"]`);
                                if (imageElement) {
                                    imageElement.remove();
                                }
                                showSuccessMessage(data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Error removing image');
                        });
                    }
                });
            });

            // Set primary image functionality
            document.querySelectorAll('.set-primary-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.getAttribute('data-image-id');
                    fetch(`/seller/vehicles/{{ $vehicle->id }}/images/${imageId}/primary`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Remove all primary badges
                            document.querySelectorAll('.absolute.top-2.left-2').forEach(badge => badge.remove());
                            // Add primary badge to selected image
                            const imageElement = document.querySelector(`.relative.group[data-image-id="${imageId}"]`);
                            if (imageElement) {
                                const badge = document.createElement('div');
                                badge.className = 'absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded text-xs';
                                badge.textContent = 'Primary';
                                imageElement.appendChild(badge);
                                // Remove "Set Primary" button from this image
                                const setPrimaryBtn = imageElement.querySelector('.set-primary-btn');
                                if (setPrimaryBtn) {
                                    setPrimaryBtn.remove();
                                }
                                // Add "Set Primary" buttons to all other images
                                document.querySelectorAll('#currentImages .relative.group').forEach(img => {
                                    if (img.getAttribute('data-image-id') !== imageId.toString()) {
                                        const hoverDiv = img.querySelector('.absolute.inset-0');
                                        if (hoverDiv && !hoverDiv.querySelector('.set-primary-btn')) {
                                            const btn = document.createElement('button');
                                            btn.type = 'button';
                                            btn.className = 'set-primary-btn bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600';
                                            btn.setAttribute('data-image-id', img.getAttribute('data-image-id'));
                                            btn.textContent = 'Set Primary';
                                            hoverDiv.appendChild(btn);
                                        }
                                    }
                                });
                            }
                            showSuccessMessage(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error setting primary image');
                    });
                });
            });
        });

        let activeToasts = [];

        function showSuccessMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-y-full opacity-0 z-50';
            toast.textContent = message;

            // Calculate bottom position based on existing toasts
            const toastIndex = activeToasts.length;
            const bottomOffset = 16 + (toastIndex * 80); // 16px base + 80px per toast
            toast.style.bottom = `${bottomOffset}px`;
            toast.style.right = '16px';

            document.body.appendChild(toast);
            activeToasts.push(toast);

            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
                toast.classList.add('translate-y-0', 'opacity-100');
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.add('translate-y-full', 'opacity-0');

                // Remove from active toasts array
                const index = activeToasts.indexOf(toast);
                if (index > -1) {
                    activeToasts.splice(index, 1);
                }

                // Reposition remaining toasts
                repositionToasts();

                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }

        function repositionToasts() {
            activeToasts.forEach((toast, index) => {
                const bottomOffset = 16 + (index * 80); // 16px base + 80px per toast
                toast.style.transition = 'bottom 0.3s ease-in-out';
                toast.style.bottom = `${bottomOffset}px`;
            });
        }

        function setPrimaryImage(imageId) {
            fetch(`/seller/vehicles/{{ $vehicle->id }}/images/${imageId}/primary`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Remove all primary badges
                    document.querySelectorAll('.absolute.top-2.left-2').forEach(badge => badge.remove());
                    // Add primary badge to selected image
                    const imageElement = document.querySelector(`[data-image-id="${imageId}"]`);
                    if (imageElement) {
                        const badge = document.createElement('div');
                        badge.className = 'absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded text-xs';
                        badge.textContent = 'Primary';
                        imageElement.appendChild(badge);
                        // Remove "Set Primary" button from this image
                        const setPrimaryBtn = imageElement.querySelector('button[onclick*="setPrimaryImage"]');
                        if (setPrimaryBtn) {
                            setPrimaryBtn.remove();
                        }
                        // Add "Set Primary" buttons to all other images
                        document.querySelectorAll('#currentImages .relative.group').forEach(img => {
                            if (img.dataset.imageId !== imageId.toString()) {
                                const hoverDiv = img.querySelector('.absolute.inset-0');
                                if (hoverDiv && !hoverDiv.querySelector('button[onclick*="setPrimaryImage"]')) {
                                    const btn = document.createElement('button');
                                    btn.type = 'button';
                                    btn.className = 'bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600';
                                    btn.setAttribute('onclick', `setPrimaryImage(${img.dataset.imageId})`);
                                    btn.textContent = 'Set Primary';
                                    hoverDiv.appendChild(btn);
                                }
                            }
                        });
                    }
                    // Show success message
                    showSuccessMessage(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error setting primary image');
            });
        }

        function previewNewImages(event) {
            const preview = document.getElementById('newImagePreview');
            preview.innerHTML = '';

            const files = event.target.files;
            const currentImageCount = {{ $vehicle->images->count() }};

            if (currentImageCount + files.length > 10) {
                alert('You can only have a maximum of 10 images. Currently have ' + currentImageCount + ' images.');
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

                    div.appendChild(img);
                    preview.appendChild(div);
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
