<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        /* Custom red color */
        .bg-custom-red {
            background-color: #fc0008;
        }
        .hover\:bg-custom-red-dark:hover {
            background-color: #d00007;
        }
        .text-custom-red {
            color: #fc0008;
        }
        .hover\:text-custom-red:hover {
            color: #fc0008;
        }
        .focus\:ring-custom-red:focus {
            --tw-ring-color: #fc0008;
        }
        .carousel-wrapper {
            position: relative;
        }
        .carousel-card > div {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .carousel-card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .carousel-card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .carousel-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(252, 0, 8, 0.9);
            color: white;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s;
            border: none;
        }
        .carousel-button:hover {
            background: rgba(252, 0, 8, 1);
            transform: translateY(-50%) scale(1.1);
        }
        .carousel-button.prev {
            left: -24px;
        }
        .carousel-button.next {
            right: -24px;
        }
        .carousel-container {
            overflow: hidden;
            padding: 0;
            margin: 0 48px;
        }

        .carousel-track {
            display: flex;
            gap: 1.5rem;
            transition: transform 0.5s ease-in-out;
        }

        .carousel-card {
            flex: 0 0 auto;
            width: 18rem;
            height: 26rem;
        }

    </style>
</head>
<body class="bg-gray-900 m-0 p-0 font-sans antialiased">
<!-- Top Navigation Bar - FULL WIDTH -->
<nav class="bg-gray-800 border-b border-gray-700 w-full">
    <div class="max-w-full px-6">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="flex items-center">
                    <img src="{{ asset('storage/logo.png') }}"
                         alt="Carzaar"
                         class="max-h-14 w-auto object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span class="text-xl font-bold text-custom-red hidden">Carzaar</span>
                </a>
            </div>

            <!-- Right side: Navigation items -->
                        <div class="flex items-center space-x-6">
                            <a href="/" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                Home
                            </a>
                            <a href="{{ route('vehicles.index') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                Browse
                            </a>
                            <a href="/contact" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                Contact
                            </a>

                            @guest
                                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200">
                                    Register
                                </a>
                            @endguest
                            @auth
                                @if(Auth::user()->isBuyer())
                                    <a href="{{ route('wishlist.index') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200">
                                        Saved
                                    </a>
                                @endif
                                <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200">
                                    {{ Auth::user()->name }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-300 hover:text-custom-red text-sm font-medium transition duration-200">
                                        Logout
                                    </button>
                                </form>
                            @endauth
                        </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="w-full">
    <!-- Hero/Search Section - FULL WIDTH -->
    <div class="bg-gradient-to-b from-gray-800 to-gray-900 text-white py-16 w-full">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-8">
                <h1 class="text-5xl font-bold mb-2">Find Your Next Car With One Search. </h1>
            </div>

            <!-- Main Search Input with Button -->
            <form action="{{ route('vehicles.index') }}" method="GET">
                <div class="flex gap-3 mb-6">
                    <div class="relative flex-1">
                        <input type="text"
                               name="search"
                               placeholder="ex. Alfa Romeo 147"
                               value="{{ request('search') }}"
                               class="w-full px-4 py-4 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-custom-red focus:outline-none text-base">
                        <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <button type="submit" class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-4 rounded-lg transition duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>
                </div>

                <!-- Info Notice -->
                <div class="flex items-center gap-2 mb-6 text-sm text-gray-400">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <span>Cars only. More options coming soon.</span>
                </div>

                <!-- Filter Grid -->
                <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-4">
                        <!-- Brand -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Brand</label>
                            <select name="brand" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none">
                                <option value="">Any</option>
                                <option value="toyota">Toyota</option>
                                <option value="honda">Honda</option>
                                <option value="ford">Ford</option>
                                <option value="bmw">BMW</option>
                                <option value="mercedes">Mercedes-Benz</option>
                                <option value="audi">Audi</option>
                                <option value="volkswagen">Volkswagen</option>
                                <option value="hyundai">Hyundai</option>
                                <option value="alfa romeo">Alfa Romeo</option>
                            </select>
                        </div>

                        <!-- Model -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Model</label>
                            <input type="text" name="model" placeholder="Any" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none placeholder-gray-500">
                        </div>

                        <!-- First Registration From -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">First Registration From</label>
                            <select name="min_year" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none">
                                <option value="">Any</option>
                                <option value="2007">2007</option>
                                <option value="2010">2010</option>
                                <option value="2015">2015</option>
                                <option value="2020">2020</option>
                                <option value="2023">2023</option>
                            </select>
                        </div>

                        <!-- Kilometers Up To -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Kilometers Up To</label>
                            <select name="max_mileage" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none">
                                <option value="">Any</option>
                                <option value="50000">50,000 km</option>
                                <option value="100000">100,000 km</option>
                                <option value="150000">150,000 km</option>
                                <option value="200000">200,000 km</option>
                            </select>
                        </div>

                        <!-- Price Up To -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Price Up To</label>
                            <select name="max_price" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none">
                                <option value="">Any</option>
                                <option value="10000">10,000 €</option>
                                <option value="20000">20,000 €</option>
                                <option value="30000">30,000 €</option>
                                <option value="40000">40,000 €</option>
                                <option value="50000">50,000 €</option>
                                <option value="75000">75,000 €</option>
                                <option value="100000">100,000 €</option>
                            </select>
                        </div>
                    </div>

                    <!-- Location and Electric -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">Location or ZIP</label>
                            <input type="text" name="location" placeholder="Any" onchange="updateVehicleCount()" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:ring-2 focus:ring-custom-red focus:outline-none placeholder-gray-500">
                        </div>
                        <div class="flex items-end">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="electric_only" onchange="updateVehicleCount()" class="w-5 h-5 bg-gray-700 border-gray-600 rounded focus:ring-custom-red" style="accent-color: #fc0008;">
                                <span class="ml-3 text-white">Electric Cars Only</span>
                                <svg class="ml-2 w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 2v11h3v9l7-12h-4l4-8z"/>
                                </svg>
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="button" onclick="resetFilters()" class="text-gray-400 hover:text-white flex items-center gap-2 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset
                        </button>
                        <button type="submit" class="ml-auto bg-custom-red hover:bg-custom-red-dark text-white px-8 py-2 rounded-lg font-medium transition duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span id="vehicleCount">{{ $totalVehicles }} Offers</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Featured Vehicles Carousel -->
    <div class="bg-gray-900 py-12 w-full">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Featured Vehicles</h2>
                <a href="{{ route('vehicles.index') }}" class="text-custom-red hover:text-custom-red font-medium">
                    View All →
                </a>
            </div>

            <!-- Carousel -->
            <div class="carousel-wrapper">
                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        @foreach($featuredVehicles as $vehicle)
                            <div class="carousel-card">
                                <div class="bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden border border-gray-700 h-full flex flex-col">
                                    <div class="relative h-48 bg-gray-700 flex-shrink-0">
                                        @if($vehicle->primaryImage)
                                            <img src="{{ $vehicle->primaryImage->image_path }}"
                                                 alt="{{ $vehicle->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        @if($vehicle->is_featured)
                                            <div class="absolute top-2 left-2 bg-custom-red text-white text-xs font-bold px-2 py-1 rounded">
                                                Featured
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4 flex flex-col flex-1">
                                        <h3 class="font-bold text-lg text-white mb-2 truncate">{{ $vehicle->title }}</h3>
                                        <div class="flex items-center justify-between mb-2 text-sm text-gray-400">
                                            <span>{{ $vehicle->year }} • {{ number_format($vehicle->mileage) }} mi</span>
                                            <span class="{{ $vehicle->fuel_type === 'electric' ? 'text-green-400' : 'text-gray-400' }}">
                                                {{ ucfirst($vehicle->fuel_type) }}
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="text-2xl font-bold text-custom-red">
                                                ${{ number_format($vehicle->price) }}
                                            </div>
                                            <div class="text-sm text-gray-400">
                                                {{ $vehicle->location }}
                                            </div>
                                        </div>
                                        <a href="{{ route('vehicles.show', $vehicle) }}"
                                           class="mt-auto block w-full bg-custom-red hover:bg-custom-red-dark text-white text-center font-medium py-2.5 rounded-lg transition duration-200">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <button class="carousel-button prev" onclick="scrollCarousel(-1)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button class="carousel-button next" onclick="scrollCarousel(1)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 border-t border-gray-700 w-full">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-lg font-semibold mb-4">Carzaar</h4>
                    <p class="text-gray-400">Your trusted car marketplace</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white">Home</a></li>
                        <li><a href="{{ route('vehicles.index') }}" class="text-gray-400 hover:text-white">Browse</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-white">About</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="/contact" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white text-2xl">📘</a>
                        <a href="#" class="text-gray-400 hover:text-white text-2xl">🐦</a>
                        <a href="#" class="text-gray-400 hover:text-white text-2xl">📸</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Carzaar. All rights reserved.</p>
            </div>
        </div>
    </footer>
</div>

<script>
    let currentIndex = 0;
    const track = document.getElementById('carouselTrack');
    const container = document.querySelector('.carousel-container');
    const cards = document.querySelectorAll('.carousel-card');
    const totalCards = cards.length;
    const gap = 24;
    const cardWidth = 288;

    // Call on page load
    updateVehicleCount();

    function getVisibleCards() {
        const containerWidth = container.offsetWidth;
        const cardsPerView = Math.floor(containerWidth / (cardWidth + gap));
        return Math.max(1, cardsPerView);
    }

    function updateCarousel() {
        const cardsPerView = getVisibleCards();
        const maxIndex = Math.max(0, totalCards - cardsPerView);

        if (currentIndex < 0) currentIndex = 0;
        if (currentIndex > maxIndex) currentIndex = maxIndex;

        const scrollAmount = currentIndex * (cardWidth + gap);
        track.style.transform = `translateX(-${scrollAmount}px)`;
    }

    function scrollCarousel(direction) {
        const cardsPerView = getVisibleCards();
        currentIndex += (direction * cardsPerView);
        updateCarousel();
    }

    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(updateCarousel, 100);
    });

    window.addEventListener('load', () => {
        setTimeout(updateCarousel, 100);
    });

    // Dynamic vehicle count functions
    function updateVehicleCount() {
        var form = document.querySelector('form[action="{{ route('vehicles.index') }}"]');
        var params = new URLSearchParams();

        var searchInput = form.querySelector('input[name="search"]');
        if (searchInput && searchInput.value) {
            params.append('search', searchInput.value);
        }

        var brandSelect = form.querySelector('select[name="brand"]');
        if (brandSelect && brandSelect.value) {
            params.append('brand', brandSelect.value);
        }

        var modelInput = form.querySelector('input[name="model"]');
        if (modelInput && modelInput.value) {
            params.append('model', modelInput.value);
        }

        var yearSelect = form.querySelector('select[name="min_year"]');
        if (yearSelect && yearSelect.value) {
            params.append('min_year', yearSelect.value);
        }

        var mileageSelect = form.querySelector('select[name="max_mileage"]');
        if (mileageSelect && mileageSelect.value) {
            params.append('max_mileage', mileageSelect.value);
        }

        var priceSelect = form.querySelector('select[name="max_price"]');
        if (priceSelect && priceSelect.value) {
            params.append('max_price', priceSelect.value);
        }

        var locationInput = form.querySelector('input[name="location"]');
        if (locationInput && locationInput.value) {
            params.append('location', locationInput.value);
        }

        var electricCheckbox = form.querySelector('input[name="electric_only"]');
        if (electricCheckbox && electricCheckbox.checked) {
            params.append('electric_only', '1');
        }

        console.log('Requesting count with params:', params.toString());

        fetch('{{ route('vehicles.count') }}?' + params.toString(), {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                console.log('Count response:', data);
                if (data && typeof data.count !== 'undefined') {
                    document.getElementById('vehicleCount').textContent = data.count + ' Offers';
                }
            })
            .catch(function(error) {
                console.error('Error updating vehicle count:', error);
                document.getElementById('vehicleCount').textContent = '{{ $totalVehicles }} Offers';
            });
    }

    function resetFilters() {
        var form = document.querySelector('form[action="{{ route('vehicles.index') }}"]');
        form.reset();
        document.getElementById('vehicleCount').textContent = '{{ $totalVehicles }} Offers';
    }

    var searchTimeout;
    document.querySelector('input[name="search"]').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(updateVehicleCount, 500);
    });

    // Detect browser back/forward button
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            console.log('Page loaded from cache - updating count');
            updateVehicleCount();
        }
    });

    // Also handle DOMContentLoaded to catch back navigation
    document.addEventListener('DOMContentLoaded', function() {
        // Small delay to ensure form values are restored
        setTimeout(updateVehicleCount, 100);
    });
</script>

</body>
</html>
