<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">
                    {{ auth()->user()->isSeller() ? 'Received Inquiries' : 'My Inquiries' }}
                </h1>
                <p class="mt-2 text-gray-400">
                    {{ auth()->user()->isSeller() ? 'Manage inquiries from potential buyers' : 'Track your conversations with sellers' }}
                </p>
            </div>

            <div class="p-6">
                @if($inquiries->count() > 0)
                    <div class="space-y-4">
                        @foreach($inquiries as $inquiry)
                            <div class="bg-gray-700 rounded-lg border border-gray-600 hover:bg-gray-650 transition-colors duration-200">
                                <a href="{{ route('inquiries.show', $inquiry) }}" class="block p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <h3 class="text-lg font-semibold text-white">
                                                    {{ auth()->user()->isSeller() ? $inquiry->buyer->name : $inquiry->seller->name }}
                                                </h3>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $inquiry->status === 'new' ? 'bg-yellow-900 text-yellow-200' : '' }}
                                                    {{ $inquiry->status === 'replied' ? 'bg-blue-900 text-blue-200' : '' }}
                                                    {{ $inquiry->status === 'closed' ? 'bg-gray-900 text-gray-400' : '' }}">
                                                    {{ ucfirst($inquiry->status) }}
                                                </span>
                                                @if($inquiry->status === 'new' && auth()->user()->isSeller())
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-200">
                                                        New
                                                    </span>
                                                @endif
                                            </div>
                                            <h4 class="text-md text-gray-300 mb-1">{{ $inquiry->vehicle->title }}</h4>
                                            <p class="text-sm text-gray-400 line-clamp-2">{{ Str::limit($inquiry->message, 100) }}</p>
                                        </div>
                                        <div class="text-right ml-4">
                                            <div class="text-sm text-gray-400">{{ $inquiry->created_at->format('M j, Y') }}</div>
                                            <div class="text-sm text-gray-500">{{ $inquiry->created_at->format('g:i A') }}</div>
                                            <svg class="w-5 h-5 text-gray-400 mt-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-white mb-2">No inquiries yet</h3>
                        <p class="text-gray-400">
                            {{ auth()->user()->isSeller() ? 'You haven\'t received any inquiries yet' : 'You haven\'t sent any inquiries yet' }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>