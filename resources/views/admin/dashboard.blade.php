<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 bg-gray-800 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
                <p class="mt-2 text-gray-400">Platform overview and management</p>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-5 gap-6">
                    <a href="{{ route('admin.users') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Total Users</h3>
                        <p class="text-3xl font-bold text-blue-400 mt-2">{{ \App\Models\User::count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">Manage users →</p>
                    </a>
                    <div class="bg-gray-700 p-4 rounded-lg border border-gray-600">
                        <h3 class="text-lg font-semibold text-white">Active Sellers</h3>
                        <p class="text-3xl font-bold text-green-400 mt-2">{{ \App\Models\User::where('account_type', 'seller')->count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">Seller accounts</p>
                    </div>
                    <a href="{{ route('admin.vehicles') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Total Listings</h3>
                        <p class="text-3xl font-bold text-blue-400 mt-2">{{ \App\Models\Vehicle::count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">Manage listings →</p>
                    </a>
                    <a href="{{ route('admin.contacts') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Contact Forms</h3>
                        <p class="text-3xl font-bold text-purple-400 mt-2">{{ $contacts->count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">View contacts →</p>
                    </a>
                    <a href="{{ route('admin.featured-requests.index') }}" class="block bg-gray-700 p-4 rounded-lg border border-gray-600 hover:bg-gray-600 transition-colors duration-200 cursor-pointer">
                        <h3 class="text-lg font-semibold text-white">Featured Requests</h3>
                        <p class="text-3xl font-bold text-yellow-400 mt-2">{{ \App\Models\FeaturedRequest::count() }}</p>
                        <p class="text-sm text-gray-400 mt-2">{{ \App\Models\FeaturedRequest::pending()->count() }} pending →</p>
                    </a>
                </div>

                <div class="mt-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-white">Recent Activity</h3>
                        <div class="bg-gray-700 p-4 rounded-lg border border-gray-600">
                            <div class="space-y-3">
                                <div>
                                    <h4 class="font-medium text-white">Recent Contact Submissions</h4>
                                    @if($contacts->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($contacts as $contact)
                                                <div class="bg-gray-600 p-3 rounded border border-gray-500">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <p class="text-sm font-medium text-white">{{ $contact->reason }}</p>
                                                            <p class="text-xs text-gray-400">{{ $contact->created_at->format('M j, Y g:i A') }}</p>
                                                        </div>
                                                        <div class="text-right">
                                                            @if($contact->user)
                                                                <p class="text-xs text-gray-300">{{ $contact->user->name }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($contact->message)
                                                        <p class="text-sm text-gray-200 mt-2">{{ Str::limit($contact->message, 100) }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-gray-400 text-sm">No contact submissions yet</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($pendingFeaturedRequests->count() > 0)
                        <div class="mt-6">
                            <div>
                                <h4 class="font-medium text-white">Pending Featured Requests</h4>
                                <div class="space-y-2 mt-3">
                                    @foreach($pendingFeaturedRequests as $request)
                                        <div class="bg-gray-600 p-3 rounded border border-gray-500">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="text-sm font-medium text-white">{{ $request->vehicle->make }} {{ $request->vehicle->model }} ({{ $request->vehicle->year }})</p>
                                                    <p class="text-xs text-gray-400">{{ $request->requested_at->format('M j, Y g:i A') }}</p>
                                                    <p class="text-xs text-gray-300 mt-1">Requested by: {{ $request->user->name }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <a href="{{ route('admin.featured-requests.index') }}" class="text-xs bg-yellow-600 hover:bg-yellow-700 text-white px-2 py-1 rounded transition-colors">
                                                        Review
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
