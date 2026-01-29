<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manage Images</h1>
                        <p class="text-gray-600">{{ $vehicle->title }}</p>
                    </div>
                    <a href="{{ route('seller.vehicles') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                        Back to Vehicles
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Upload New Images -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-4">Add New Images</h2>
                    <form action="{{ route('seller.vehicles.images.store', $vehicle) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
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
                                <p class="text-xs text-gray-500">
                                    PNG, JPG, GIF up to 10MB (Max {{ 10 - $vehicle->images->count() }} more images)
                                </p>
                                @error('images')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- New Images Preview -->
                        <div id="newImagePreview" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4"></div>

                        @if($vehicle->images->count() < 10)
                            <div class="mt-4">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                                    Upload Images
                                </button>
                            </div>
                        @endif
                    </form>
                </div>

                <!-- Current Images -->
                <div>
                    <h2 class="text-xl font-semibold mb-4">Current Images ({{ $vehicle->images->count() }}/10)</h2>

                    @if($vehicle->images->count() > 0)
                        <div id="sortableImages" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($vehicle->images as $image)
                                <div class="image-item bg-white border rounded-lg overflow-hidden" data-image-id="{{ $image->id }}">
                                    <div class="relative group">
                                        <img src="{{ $image->image_path }}" alt="{{ $vehicle->title }}" class="w-full h-48 object-cover">

                                        @if($image->is_primary)
                                            <span class="absolute top-2 left-2 bg-blue-600 text-white px-2 py-1 rounded text-xs font-semibold">
                                                Primary
                                            </span>
                                        @endif

                                        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity space-x-2">
                                            @if(!$image->is_primary)
                                                <form action="{{ route('seller.vehicles.images.primary', [$vehicle, $image]) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white p-2 rounded" title="Set as Primary">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <button type="button" class="bg-red-600 hover:bg-red-700 text-white p-2 rounded" title="Delete" onclick="deleteImage({{ $image->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs cursor-move">
                                            Drag to reorder
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <button onclick="saveImageOrder()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                Save Order
                            </button>
                        </div>
                    @else
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <img src="{{ asset('storage/default_car_icon.png') }}" alt="No images" class="w-24 h-24 mx-auto mb-4 object-contain">
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No images</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by uploading some images for your vehicle.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        var newImages = [];
        var currentImageCount = {{ $vehicle->images->count() }};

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

        function deleteImage(imageId) {
            if (confirm('Are you sure you want to delete this image?')) {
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
                        const imageElement = document.querySelector(`.image-item[data-image-id="${imageId}"]`);
                        if (imageElement) {
                            imageElement.remove();
                        }
                        showSuccessMessage(data.message);
                        // Update the count
                        currentImageCount--;
                        // Reload page after a short delay to update the UI
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting image');
                });
            }
        }

        function previewNewImages(event) {
            var preview = document.getElementById('newImagePreview');
            var files = event.target.files;
            var maxNewImages = 10 - currentImageCount;

            if (files.length > maxNewImages) {
                alert('You can only upload ' + maxNewImages + ' more images.');
                event.target.value = '';
                return;
            }

            preview.innerHTML = '';
            newImages = [];

            for (var i = 0; i < files.length; i++) {
                var file = files[i];

                if (file.size > 10 * 1024 * 1024) {
                    alert('Image ' + file.name + ' is larger than 10MB.');
                    continue;
                }

                newImages.push(file);

                var reader = new FileReader();

                reader.onload = function(e) {
                    var div = document.createElement('div');
                    div.className = 'relative group';

                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-32 object-cover rounded-lg';

                    var removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity';
                    removeBtn.innerHTML = '×';
                    removeBtn.onclick = function() {
                        div.remove();
                        var index = newImages.indexOf(file);
                        if (index > -1) {
                            newImages.splice(index, 1);
                        }
                    };

                    div.appendChild(img);
                    div.appendChild(removeBtn);
                    preview.appendChild(div);
                }

                reader.readAsDataURL(file);
            }
        }

        // Initialize sortable
        document.addEventListener('DOMContentLoaded', function() {
            var sortableImages = document.getElementById('sortableImages');
            if (sortableImages) {
                new Sortable(sortableImages, {
                    animation: 150,
                    ghostClass: 'opacity-50'
                });
            }
        });

        function saveImageOrder() {
            var items = document.querySelectorAll('#sortableImages .image-item');
            var formData = new FormData();

            for (var i = 0; i < items.length; i++) {
                var imageId = items[i].getAttribute('data-image-id');
                formData.append('image_orders[' + i + ']', imageId);
            }

            var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('{{ route("vehicles.images.reorder", $vehicle) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                alert('Error saving image order');
            });
        }
    </script>
</x-app-layout>
