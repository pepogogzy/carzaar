<x-app-layout>
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Inquiry Details</h1>
                        <p class="mt-1 text-gray-400">Vehicle: {{ $inquiry->vehicle->title }}</p>
                    </div>
                    @if(auth()->user()->isSeller() && $inquiry->seller_id === auth()->user()->id)
                        <form action="{{ route('inquiries.update', $inquiry) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="bg-gray-700 text-white px-4 py-2 rounded-lg border border-gray-600" onchange="this.form.submit()">
                                <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New</option>
                                <option value="replied" {{ $inquiry->status === 'replied' ? 'selected' : '' }}>Replied</option>
                                <option value="closed" {{ $inquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </form>
                    @endif
                </div>
            </div>

            <div class="p-6">
                <!-- Inquiry Message -->
                <div class="mb-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-custom-red rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-lg">
                                    {{ substr($inquiry->buyer->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1 bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold text-white">{{ $inquiry->buyer->name }}</h3>
                                <span class="text-sm text-gray-400">{{ $inquiry->created_at->format('M j, Y \a\t g:i A') }}</span>
                            </div>
                            <p class="text-gray-300">{{ $inquiry->message }}</p>
                        </div>
                    </div>
                </div>

                <!-- Vehicle Information -->
                <div class="border-t border-gray-700 pt-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Vehicle Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <a href="{{ route('vehicles.show', $inquiry->vehicle) }}" class="block hover:opacity-75 transition-opacity">
                                @if($inquiry->vehicle->primaryImage)
                                    <img src="{{ $inquiry->vehicle->primaryImage->image_path }}" alt="{{ $inquiry->vehicle->title }}" class="w-full h-48 object-cover rounded-lg">
                                @else
                                    <div class="w-full h-48 bg-gray-700 rounded-lg flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </a>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-2">{{ $inquiry->vehicle->title }}</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Price:</span>
                                    <span class="text-white font-semibold">${{ number_format($inquiry->vehicle->price) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Year:</span>
                                    <span class="text-white">{{ $inquiry->vehicle->year }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Mileage:</span>
                                    <span class="text-white">{{ number_format($inquiry->vehicle->mileage) }} mi</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Location:</span>
                                    <span class="text-white">{{ $inquiry->vehicle->location }}</span>
                                </div>
                            </div>
                            <a href="{{ route('vehicles.show', $inquiry->vehicle) }}" class="inline-block mt-4 text-blue-400 hover:text-blue-300">
                                View Full Details →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="border-t border-gray-700 pt-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Contact Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if(auth()->user()->isSeller())
                            <!-- Seller sees buyer info -->
                            <div class="bg-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-white mb-2">Buyer Information</h4>
                                <p class="text-gray-300">{{ $inquiry->buyer->name }}</p>
                                <p class="text-sm text-gray-400">Member since {{ $inquiry->buyer->created_at->format('M Y') }}</p>
                                <p class="text-sm text-gray-400">Email: {{ $inquiry->buyer->email }}</p>
                                @if($inquiry->buyer->phone)
                                    <p class="text-sm text-gray-400">Phone: {{ $inquiry->buyer->phone }}</p>
                                @endif
                            </div>
                        @else
                            <!-- Buyer sees seller info -->
                            <div class="bg-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-white mb-2">Seller Information</h4>
                                <p class="text-gray-300">{{ $inquiry->seller->name }}</p>
                                @if($inquiry->seller->isCompanySeller() && $inquiry->seller->companyProfile)
                                    <p class="text-sm text-gray-400">{{ $inquiry->seller->companyProfile->company_name }}</p>
                                @endif
                                <p class="text-sm text-gray-400">Member since {{ $inquiry->seller->created_at->format('M Y') }}</p>
                                <p class="text-sm text-gray-400">Email: {{ $inquiry->seller->email }}</p>
                                @if($inquiry->seller->phone)
                                    <p class="text-sm text-gray-400">Phone: {{ $inquiry->seller->phone }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>