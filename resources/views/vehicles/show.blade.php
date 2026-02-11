<x-app-layout>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        @if($vehicle)
            <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700">
                <!-- Image Gallery -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
                    <div>
                        @if($vehicle->images->count() > 0)
                            <div class="space-y-4">
                                <!-- Main image – clickable to open lightbox -->
                                <div class="aspect-w-16 aspect-h-9 bg-gray-900 rounded-lg overflow-hidden cursor-pointer"
                                     onclick="openLightbox(0)">
                                     <img id="mainImage"
                                         src="{{ $vehicle->images->first()->image_url }}"
                                         alt="{{ $vehicle->title }}"
                                         class="w-full h-full object-cover object-center transition-transform hover:scale-105">
                                </div>

                                <!-- Thumbnails – clickable to open lightbox at their index -->
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($vehicle->images->take(10) as $image)
                                        <div class="relative w-full aspect-[4/3] bg-gray-900 rounded overflow-hidden cursor-pointer hover:opacity-75 transition-opacity border-2 border-transparent hover:border-custom-red"
                                             onclick="openLightbox({{ $loop->iteration - 1 }})">
                                            <img src="{{ $image->image_url }}"
                                                 alt="{{ $vehicle->title }}"
                                                 class="absolute inset-0 w-full h-full object-cover object-center">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="aspect-w-16 aspect-h-9 bg-gray-900 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/default_car_icon.png') }}"
                                     alt="No image available"
                                     class="w-full h-full object-contain p-8">
                            </div>
                        @endif
                    </div>

                    <!-- Vehicle Details -->
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-4">{{ $vehicle->title }}</h1>

                        <div class="grid grid-cols-2">
                            <div class="text-3xl font-bold text-custom-red mb-6">${{ number_format($vehicle->price) }}</div>

                            <div class="flex items-center justify-end gap-2 mb-6 relative group">
                                <div id="vehicle-id-{{ $vehicle->id }}"
                                     class="text-2xl text-white cursor-pointer select-all transition-all"
                                     data-copy-text="#{{ str_pad($vehicle->id, 6, '0', STR_PAD_LEFT) }}">
                                    #{{ str_pad($vehicle->id, 6, '0', STR_PAD_LEFT) }}
                                </div>

                                <button class="p-1.5 bg-gray-700/50 hover:bg-gray-600 rounded-lg border border-gray-600 hover:border-gray-500 transition-all flex items-center justify-center text-white hover:text-gray-200 w-8 h-8 group-hover:opacity-100 opacity-70"
                                        onclick="copyVehicleId({{ $vehicle->id }})"
                                        title="Copy ID">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                </button>

                                {{-- Success tooltip --}}
                                <div id="copy-tooltip-{{ $vehicle->id }}"
                                     class="absolute -top-10 right-0 bg-blue-500 text-white text-xs px-3 py-1 rounded opacity-0 invisible transition-all whitespace-nowrap pointer-events-none z-20">
                                    Copied!
                                </div>
                            </div>
                        </div>

                        <!-- Key Specifications -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Brand</span>
                                <div class="font-semibold text-white">{{ ucfirst($vehicle->brand) }}</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Model</span>
                                <div class="font-semibold text-white">{{ ucfirst($vehicle->model) }}</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Year</span>
                                <div class="font-semibold text-white">{{ $vehicle->year }}</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Mileage</span>
                                <div class="font-semibold text-white">{{ number_format($vehicle->mileage) }} mi</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Fuel Type</span>
                                <div class="font-semibold text-white">{{ ucfirst($vehicle->fuel_type) }}</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Transmission</span>
                                <div class="font-semibold text-white">{{ ucfirst($vehicle->transmission) }}</div>
                            </div>
                            @if($vehicle->horse_power)
                                <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                    <span class="text-gray-400 text-sm">Horse Power</span>
                                    <div class="font-semibold text-white">{{ number_format($vehicle->horse_power) }} HP</div>
                                </div>
                            @endif
                            @if($vehicle->engine_displacement)
                                <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                    <span class="text-gray-400 text-sm">Engine Displacement</span>
                                    <div class="font-semibold text-white">{{ number_format($vehicle->engine_displacement) }} cc</div>
                                </div>
                            @endif
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Color</span>
                                <div class="font-semibold text-white">{{ ucfirst($vehicle->color) }}</div>
                            </div>
                            <div class="bg-gray-700 p-3 rounded border border-gray-600">
                                <span class="text-gray-400 text-sm">Location</span>
                                <div class="font-semibold text-white">{{ $vehicle->location }}</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <h3 class="text-xl font-semibold text-white mb-2">Description</h3>
                            <p class="text-gray-400">{{ $vehicle->description }}</p>
                        </div>

                        <!-- Seller Information -->
                        <div class="border-t border-gray-700 pt-6">
                            <h3 class="text-xl font-semibold text-white mb-4">Seller Information</h3>
                            <div class="flex items-center justify-between">
                                <div>
                                    <a href="{{ route('sellers.show', $vehicle->user) }}" class="font-semibold text-white hover:text-custom-red transition-colors">
                                        {{ $vehicle->user->name }}
                                    </a>
                                    <div class="text-sm text-gray-400">Seller ID: #{{ str_pad($vehicle->user->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    @if($vehicle->user->isCompanySeller() && $vehicle->user->companyProfile)
                                        <div class="text-sm text-gray-400">{{ $vehicle->user->companyProfile->company_name }}</div>
                                    @endif
                                    @if($vehicle->user->phone != NULL)
                                        <div class="text-sm text-gray-400">{{ $vehicle->user->phone }}</div>
                                    @endif
                                    <div class="text-sm text-gray-500">Member since {{ $vehicle->user->created_at->format('M Y') }}</div>
                                    @if($vehicle->user->companyProfile && $vehicle->user->companyProfile->total_reviews > 0)
                                        <div class="mt-1">
                                            {!! $vehicle->user->companyProfile->rounded_star_display !!}
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-400">{{ $vehicle->views }} views</div>
                                    @auth
                                        {{-- Admin user gets priority - show admin controls first --}}
                                        @if(auth()->user()->is_admin)
                                            {{-- Admin can directly feature/unfeature vehicles --}}
                                            <div class="flex gap-2 mt-2">
                                                @if($vehicle->is_featured)
                                                    <form action="{{ route('admin.vehicles.featured.toggle', $vehicle) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition duration-200 text-sm flex items-center gap-2 whitespace-nowrap">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" clip-rule="evenodd"/>
                                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                            </svg>
                                                            Remove Featured
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.vehicles.featured.toggle', $vehicle) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition duration-200 text-sm flex items-center gap-2 whitespace-nowrap">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                            </svg>
                                                            Feature Vehicle
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('messages.contact', $vehicle) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200 text-sm whitespace-nowrap">
                                                        Contact Seller
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif(auth()->user()->isSeller() && $vehicle->user_id == auth()->id())
                                            {{-- Seller viewing their own vehicle --}}
                                            <div class="mt-2">
                                                @if($hasFeatureRequest)
                                                    @if($hasFeatureRequest->status === 'pending')
                                                        <span class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm">
                                                            Featured Request Pending
                                                        </span>
                                                    @elseif($hasFeatureRequest->status === 'approved')
                                                        <span class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">
                                                            Featured Vehicle ✓
                                                        </span>
                                                    @endif
                                                @else
                                                    <form action="{{ route('seller.vehicles.featured-request.store', $vehicle) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200 text-sm flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                            </svg>
                                                            Request Featured
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @elseif(auth()->user()->id !== $vehicle->user_id)
                                            {{-- Regular buyers/sellers viewing others' vehicles --}}
                                            <div class="flex gap-2 mt-2">
                                                @if(auth()->user()->isBuyer())
                                                    <form action="{{ route('wishlist.toggle', $vehicle) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2 {{ $isSaved ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white">
                                                            @if($isSaved)
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                                                                </svg>
                                                                Saved
                                                            @else
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                                </svg>
                                                                Save
                                                            @endif
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('messages.contact', $vehicle) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200 whitespace-nowrap">
                                                        Contact Seller
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        @else
            <div class="text-center py-12">
                <h3 class="text-xl font-semibold text-white mb-2">Vehicle not found</h3>
                <p class="text-gray-400 mb-4">The vehicle you're looking for doesn't exist or has been removed.</p>
                <a href="{{ route('vehicles.index') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200">
                    Browse All Vehicles
                </a>
            </div>
        @endif
    </div>

    <!-- Contact Seller Modal -->
    @if(auth()->user() && auth()->user()->id !== $vehicle->user_id && session('showContactModal'))
        <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-gray-800 rounded-lg border border-gray-700 max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-white">Contact Seller</h3>
                    <button onclick="closeContactModal()" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('messages.store', $vehicle) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Message to {{ $vehicle->user->name }}</label>
                        <textarea name="message" rows="4" class="w-full bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red" placeholder="Hi, I'm interested in your {{ $vehicle->title }}. Is it still available?" required></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeContactModal()" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-custom-red text-white rounded-lg hover:bg-custom-red-dark transition duration-200">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Fullscreen Image Viewer (Lightbox) -->
    <div id="lightbox" onclick="handleLightboxClick(event)">
        <button id="close-btn" onclick="closeLightbox()">×</button>
        <button id="prev" class="nav-btn" onclick="changeImage(-1)">‹</button>
        <button id="next" class="nav-btn" onclick="changeImage(1)">›</button>

        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="">
            <div class="bottom-controls">
                <button class="zoom-btn" onclick="zoom(-0.5)">–</button>
                <span class="counter" id="counter">1 / 1</span>
                <button class="zoom-btn" onclick="zoom(0.5)">+</button>
            </div>
        </div>
    </div>

    <!-- Lightbox Styles -->
    <style>
        #lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.95);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            user-select: none;
        }
        #lightbox.active {
            display: flex;
        }
        .lightbox-content {
            position: relative;
            max-width: 95vw;
            max-height: 95vh;
        }
        #lightbox-img {
            max-width: 100%;
            max-height: 85vh;
            object-fit: contain;
            transition: transform 0.2s ease;
            cursor: zoom-in;
        }
        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            font-size: 3.5rem;
            padding: 0.5rem 1.2rem;
            cursor: pointer;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .nav-btn:hover {
            background: rgba(0,0,0,0.8);
        }
        #prev { left: 1.5rem; }
        #next { right: 1.5rem; }
        .bottom-controls {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.75);
            padding: 0.8rem 2rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 2rem;
            color: white;
            font-size: 1.2rem;
            backdrop-filter: blur(4px);
        }
        .zoom-btn {
            background: none;
            border: none;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            padding: 0.25rem;
            transition: transform 0.2s;
        }
        .zoom-btn:hover {
            transform: scale(1.15);
        }
        .counter {
            min-width: 6rem;
            text-align: center;
            font-weight: 500;
        }
        #close-btn {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: rgba(0,0,0,0.6);
            color: white;
            border: none;
            font-size: 2.2rem;
            width: 48px;
            height: 48px;
            line-height: 48px;
            text-align: center;
            cursor: pointer;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: background 0.2s, transform 0.15s;
        }

        #close-btn:hover {
            background: rgba(220, 38, 38, 0.9);
            transform: scale(1.1);
        }
    </style>

    <!-- Scripts -->
    <script>
        const images = @json($vehicle->images->map(fn($img) => $img->image_url)->toArray());
        let currentIndex = 0;
        let scale = 1;

        function openLightbox(index) {
            if (images.length === 0) return;
            currentIndex = Math.max(0, Math.min(images.length - 1, index));
            updateImage();
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
            scale = 1;
            applyScale();
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
            scale = 1;
            applyScale();
        }

        function updateImage() {
            const img = document.getElementById('lightbox-img');
            img.src = images[currentIndex];
            img.alt = "{{ addslashes($vehicle->title) }}";
            document.getElementById('counter').textContent = `${currentIndex + 1} / ${images.length}`;
            scale = 1;
            applyScale();
        }

        function changeImage(direction) {
            currentIndex = (currentIndex + direction + images.length) % images.length;
            updateImage();
        }

        function zoom(delta) {
            scale = Math.max(1, Math.min(6, scale + delta));
            applyScale();
        }

        function applyScale() {
            const img = document.getElementById('lightbox-img');
            img.style.transform = `scale(${scale})`;
            img.style.cursor = scale > 1 ? 'grab' : 'zoom-in';
        }

        function handleLightboxClick(e) {
            // Close when clicking outside the image
            if (e.target.id === 'lightbox') {
                closeLightbox();
            }
        }

        // Wheel zoom
        document.getElementById('lightbox')?.addEventListener('wheel', e => {
            e.preventDefault();
            zoom(e.deltaY < 0 ? 0.4 : -0.4);
        }, { passive: false });

        // Keyboard navigation
        document.addEventListener('keydown', e => {
            if (!document.getElementById('lightbox').classList.contains('active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') changeImage(-1);
            if (e.key === 'ArrowRight') changeImage(1);
        });

        // Optional: Double-click to toggle zoom
        document.getElementById('lightbox-img')?.addEventListener('dblclick', () => {
            scale = scale > 1.2 ? 1 : 2.8;
            applyScale();
        });

        // Contact modal functions
        function openContactModal() {
            document.getElementById('contactModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeContactModal() {
            document.getElementById('contactModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.getElementById('contactModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeContactModal();
        });

        // Auto-show contact modal if session variable is set
        @if(session('showContactModal'))
        document.addEventListener('DOMContentLoaded', function() {
            openContactModal();
        });
        @endif

        function copyVehicleId(vehicleId) {
            const idEl = document.getElementById('vehicle-id-' + vehicleId);
            const text = idEl.dataset.copyText;
            const tooltip = document.getElementById('copy-tooltip-' + vehicleId);
            const btn = event.target.closest('button');

            navigator.clipboard.writeText(text).then(() => {
                // Show tooltip
                tooltip.classList.remove('opacity-0', 'invisible');
                tooltip.classList.add('opacity-100', 'visible');

                // Flash button
                btn.style.backgroundColor = '#3b82f6';
                btn.querySelector('svg').style.transform = 'scale(1.1)';

                setTimeout(() => {
                    tooltip.classList.remove('opacity-100', 'visible');
                    tooltip.classList.add('opacity-0', 'invisible');
                    btn.style.backgroundColor = '';
                    btn.querySelector('svg').style.transform = '';
                }, 1500);
            });
        }

        // Show notification popup for featured request
        @if(session('success') && str_contains(session('success'), 'Featured request'))
        setTimeout(() => {
            showNotification('Request sent to admin!');
        }, 500);
        @endif

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2';
            notification.innerHTML = `
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>${message}</span>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(10px)';
                notification.style.transition = 'all 0.3s ease';

                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }



    </script>
</x-app-layout>
