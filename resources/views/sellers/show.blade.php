<x-app-layout>
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 py-8">
        <!-- Seller Header -->
        <div class="bg-gray-800 rounded-lg border border-gray-700 p-6 mb-6">
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <!-- Seller Avatar -->
                    <div class="w-20 h-20 bg-custom-red rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-2xl">
                            {{ substr($seller->name, 0, 1) }}
                        </span>
                    </div>

                    <!-- Seller Info -->
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-white mb-2">{{ $seller->name }}</h1>

                        @if($seller->isCompanySeller() && $seller->companyProfile)
                            <p class="text-lg text-gray-300 mb-2">{{ $seller->companyProfile->company_name }}</p>
                        @endif

                        <div class="flex items-center space-x-4 text-sm text-gray-400">
                            <span>Seller ID: #{{ str_pad($seller->id, 6, '0', STR_PAD_LEFT) }}</span>
                            <span>Member since {{ $seller->created_at->format('M Y') }}</span>
                            @if($seller->phone)
                                <span>{{ $seller->phone }}</span>
                            @endif
                        </div>

                        @if($seller->companyProfile && $seller->companyProfile->total_reviews > 0)
                            <div class="flex items-center mt-3">
                                <div class="text-xl mr-3">
                                    {!! $seller->companyProfile->star_display !!}
                                </div>
                                <div>
                                    <div class="text-white font-semibold">
                                        {{ $seller->companyProfile->formatted_rating }}/5
                                    </div>
                                    <div class="text-sm text-gray-400">
                                        {{ $seller->companyProfile->total_reviews }} review{{ $seller->companyProfile->total_reviews != 1 ? 's' : '' }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Company Details -->
            @if($seller->isCompanySeller() && $seller->companyProfile)
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <h3 class="text-lg font-semibold text-white mb-3">Company Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        @if($seller->companyProfile->address)
                            <div>
                                <span class="text-gray-400">Address:</span>
                                <span class="text-white ml-2">
                                    {{ $seller->companyProfile->address }}, {{ $seller->companyProfile->city }} {{ $seller->companyProfile->postal_code }}
                                </span>
                            </div>
                        @endif
                        @if($seller->companyProfile->registration_number)
                            <div>
                                <span class="text-gray-400">Registration:</span>
                                <span class="text-white ml-2">{{ $seller->companyProfile->registration_number }}</span>
                            </div>
                        @endif
                        @if($seller->companyProfile->vat_number)
                            <div>
                                <span class="text-gray-400">VAT Number:</span>
                                <span class="text-white ml-2">{{ $seller->companyProfile->vat_number }}</span>
                            </div>
                        @endif
                        @if($seller->companyProfile->website)
                            <div>
                                <span class="text-gray-400">Website:</span>
                                <a href="{{ $seller->companyProfile->website }}"
                                   target="_blank"
                                   class="text-custom-red hover:text-custom-red-dark ml-2">
                                    {{ $seller->companyProfile->website }}
                                </a>
                            </div>
                        @endif
                    </div>
                    @if($seller->companyProfile->description)
                        <div class="mt-4">
                            <span class="text-gray-400">About:</span>
                            <p class="text-white mt-2">{{ $seller->companyProfile->description }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Reviews Section -->
        <div class="bg-gray-800 rounded-lg border border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-white mb-6">
                Reviews
                @if($seller->companyProfile && $seller->companyProfile->total_reviews > 0)
                    <span class="text-sm text-gray-400 font-normal">
                        ({{ $seller->companyProfile->total_reviews }} review{{ $seller->companyProfile->total_reviews != 1 ? 's' : '' }})
                    </span>
                @endif
            </h2>

            <div id="reviews-container" class="space-y-4">
                <!-- Reviews will be loaded here -->
                <div id="reviews-loading" class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Loading reviews...
                </div>
            </div>

            <div class="text-center mt-6">
                <button onclick="loadMoreReviews()"
                        id="loadMoreBtn"
                        class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-200 hidden">
                    Load More Reviews
                </button>
            </div>
        </div>

        <!-- Seller's Vehicles -->
        @if($vehicles->count() > 0)
            <div class="mt-6">
                <h2 class="text-xl font-semibold text-white mb-4">{{ $seller->name }}'s Vehicles</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vehicles as $vehicle)
                        <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden hover:border-custom-red transition-colors">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="block">
                                @if($vehicle->primaryImage)
                                    <img src="{{ $vehicle->primaryImage->image_path }}"
                                         alt="{{ $vehicle->title }}"
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-700 flex items-center justify-center">
                                        <img src="{{ asset('storage/default_car_icon.png') }}"
                                             alt="No image available"
                                             class="w-16 h-16 object-contain">
                                    </div>
                                @endif
                            </a>
                            <div class="p-4">
                                <h3 class="font-semibold text-white mb-2 line-clamp-2">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="hover:text-custom-red transition-colors">
                                        {{ $vehicle->title }}
                                    </a>
                                </h3>
                                <div class="text-xl font-bold text-custom-red mb-2">
                                    ${{ number_format($vehicle->price) }}
                                </div>
                                <div class="flex justify-between text-sm text-gray-400">
                                    <span>{{ $vehicle->year }}</span>
                                    <span>{{ number_format($vehicle->mileage) }} mi</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $vehicles->links() }}
                </div>
            </div>
        @endif
    </div>

    <script>
        let currentPage = 1;
        let isLoadingReviews = false;

        // Load reviews when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadReviews();
        });

        function removeReviewsLoader() {
            const loader = document.getElementById('reviews-loading');
            if (loader) loader.remove(); // Removes the element from the DOM. [web:16]
        }

        function loadReviews(page = 1) {
            if (isLoadingReviews) return;

            isLoadingReviews = true;
            const container = document.getElementById('reviews-container');
            const loadMoreBtn = document.getElementById('loadMoreBtn');

            if (page === 1) {
                container.innerHTML = `
                    <div id="reviews-loading" class="text-center py-8 text-gray-400">
                        Loading reviews...
                    </div>
                `;
            }

            const params = new URLSearchParams({
                seller_id: {{ $seller->id }},
                page: page
            });

            fetch(`{{ route('reviews.index') }}?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove "Loading reviews..." once we have a successful response
                        removeReviewsLoader();

                        // Append for load-more, replace for initial load
                        displayReviews(data.reviews.data, page !== 1);

                        // Handle load more button
                        if (data.reviews.next_page_url) {
                            if (loadMoreBtn) loadMoreBtn.classList.remove('hidden');
                            currentPage = page;
                        } else if (loadMoreBtn) {
                            loadMoreBtn.classList.add('hidden');
                        }

                        // Show no reviews message
                        if (page === 1 && data.reviews.data.length === 0) {
                            container.innerHTML = `
                                <div class="text-center py-8 text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <p>No reviews yet for this seller</p>
                                </div>
                            `;
                        }
                    } else {
                        container.innerHTML = '<div class="text-center py-8 text-red-400">Failed to load reviews</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading reviews:', error);
                    container.innerHTML = '<div class="text-center py-8 text-red-400">Failed to load reviews</div>';
                })
                .finally(() => {
                    isLoadingReviews = false;
                });
        }

        function loadMoreReviews() {
            loadReviews(currentPage + 1);
        }

        function displayReviews(reviews, append = false) {
            const container = document.getElementById('reviews-container');

            if (!append) {
                container.innerHTML = '';
            }

            reviews.forEach(review => {
                const reviewHtml = `
                    <div class="bg-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">
                                        ${review.reviewer ? review.reviewer.name.charAt(0) : '?'}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-semibold text-white">
                                        ${review.reviewer ? review.reviewer.name : 'Anonymous'}
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="text-yellow-400">
                                            ${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}
                                        </div>
                                        <span class="text-sm text-gray-400">${review.rating}/5</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-sm text-gray-400">
                                ${new Date(review.created_at).toLocaleDateString()}
                            </div>
                        </div>
                        <p class="text-gray-300 leading-relaxed">${review.comment}</p>
                    </div>
                `;

                container.insertAdjacentHTML('beforeend', reviewHtml); // Inserts at "beforeend" without reparsing existing nodes. [web:15]
            });
        }
    </script>
</x-app-layout>
