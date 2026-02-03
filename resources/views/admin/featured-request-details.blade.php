<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="px-8 py-8">
                <h1 class="text-3xl font-bold text-white mb-8">Featured Request Details</h1>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <h4 class="font-semibold text-white text-lg">Request Information</h4>
                        <div class="space-y-2 text-sm">
                            <p><span class="text-gray-300 font-medium">Requested:</span> <span class="text-white ml-1">{{ $featuredRequest->requested_at->format('M j, Y g:i A') }}</span></p>
                            <p><span class="text-gray-300 font-medium">Status:</span> 
                                <span class="text-white ml-1">
                                    @if($featuredRequest->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                            Pending
                                        </span>
                                    @elseif($featuredRequest->status === 'approved')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300 border border-green-500/30">
                                            Featured
                                        </span>
                                    @elseif($featuredRequest->status === 'denied')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-300 border border-red-500/30">
                                            Denied
                                        </span>
                                    @elseif($featuredRequest->status === 'revoked')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-500/20 text-purple-300 border border-purple-500/30">
                                            Revoked
                                        </span>
                                    @endif
                                </span>
                            </p>
                            @if($featuredRequest->processed_at)
                                <p><span class="text-gray-300 font-medium">Processed:</span> <span class="text-white ml-1">{{ $featuredRequest->processed_at->format('M j, Y g:i A') }}</span></p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <h4 class="font-semibold text-white text-lg">Vehicle Information</h4>
                        <div class="space-y-2 text-sm">
                            <p><span class="text-gray-300 font-medium">Vehicle:</span> <span class="text-white ml-1">{{ $featuredRequest->vehicle->brand }} {{ $featuredRequest->vehicle->model }} ({{ $featuredRequest->vehicle->year }})</span></p>
                            <p><span class="text-gray-300 font-medium">Price:</span> <span class="text-white ml-1">${{ number_format($featuredRequest->vehicle->price, 0) }}</span></p>
                            <p><span class="text-gray-300 font-medium">Location:</span> <span class="text-white ml-1">{{ $featuredRequest->vehicle->location }}</span></p>
                            <p><span class="text-gray-300 font-medium">Current Status:</span> <span class="text-white ml-1">{{ $featuredRequest->vehicle->is_featured ? 'Featured' : 'Regular' }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h4 class="font-semibold text-white text-lg">Seller Information</h4>
                    <div class="space-y-2 text-sm">
                        <p><span class="text-gray-300 font-medium">Name:</span> <span class="text-white ml-1">{{ $featuredRequest->user->name }}</span></p>
                        <p><span class="text-gray-300 font-medium">Email:</span> <span class="text-white ml-1">{{ $featuredRequest->user->email }}</span></p>
                        <p><span class="text-gray-300 font-medium">Account Type:</span> <span class="text-white ml-1">{{ $featuredRequest->user->account_type }}</span></p>
                        @if($featuredRequest->user->phone)
                            <p><span class="text-gray-300 font-medium">Phone:</span> <span class="text-white ml-1">{{ $featuredRequest->user->phone }}</span></p>
                        @endif
                    </div>
                </div>

                @if($featuredRequest->admin_notes)
                    <div class="space-y-3">
                        <h4 class="font-semibold text-white text-lg">Admin Notes</h4>
                        <p class="text-gray-200 leading-relaxed text-sm">{{ $featuredRequest->admin_notes }}</p>
                    </div>
                @endif

                @if($featuredRequest->canBeProcessed())
                    <div class="border-t border-gray-700 pt-6">
                        <h4 class="font-semibold text-white text-lg mb-4">Take Action</h4>
                        <form action="{{ $featuredRequest->status === 'approved' ? route('admin.featured-requests.revoke', $featuredRequest) : route('admin.featured-requests.deny', $featuredRequest) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Admin Notes (Optional)</label>
                                <textarea name="admin_notes" rows="3" 
                                          class="w-full bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red"
                                          placeholder="Add any notes about this decision...">{{ old('admin_notes') }}</textarea>
                            </div>
                            <div class="flex gap-3">
                                @if($featuredRequest->status === 'approved')
                                    <button type="submit" 
                                            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition duration-200">
                                        Revoke Request
                                    </button>
                                @else
                                    <button type="submit" 
                                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition duration-200">
                                        Deny Request
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                @endif

                <div class="mt-8">
                    <a href="{{ route('admin.featured-requests.index') }}" class="text-custom-red hover:text-red-400 transition-colors">
                        ← Back to Featured Requests
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>