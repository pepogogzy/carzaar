<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="px-8 py-8">
                <h1 class="text-3xl font-bold text-white mb-8">Featured Vehicle Requests</h1>

                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-white">All Featured Requests</h2>
                        <div class="flex items-center gap-6 ml-auto">
                            <div class="text-white text-sm mr-4">
                                {{ $featuredRequests->count() }}
                                @if(request('status'))
                                    {{ request('status') == 'approved' ? 'Featured' : (request('status') == 'denied' ? 'Denied' : (request('status') == 'revoked' ? 'Revoked' : 'Pending')) }}
                                @endif
                                Requests
                            </div>

                            <!-- Status Filter Dropdown -->
                            <div class="relative">
                                <select id="status-filter"
                                        class="bg-gray-700 text-white border border-gray-600 rounded-lg px-6 py-2.5 text-sm w-48 focus:border-custom-red focus:ring-1 focus:ring-custom-red min-w-0"
                                        onchange="filterByStatus(this.value)">
                                    <option value="">All</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Featured</option>
                                    <option value="denied" {{ request('status') === 'denied' ? 'selected' : '' }}>Denied</option>
                                    <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Revoked</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    @if($featuredRequests->count() > 0)
                        <div class="bg-gray-700 overflow-hidden shadow-lg rounded-lg">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-600">
                                    <thead class="bg-gray-600">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Vehicle
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Seller
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Actions
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">
                                            Details
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody class="bg-gray-700 divide-y divide-gray-600">
                                    @foreach($featuredRequests as $featuredRequest)
                                        <tr class="hover:bg-gray-600 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                                {{ $featuredRequest->requested_at->format('M j, Y g:i A') }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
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
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex items-center">
                                                    <a href="{{ route('vehicles.show', $featuredRequest->vehicle) }}" class="text-white font-medium hover:text-custom-red transition-colors">
                                                        {{ $featuredRequest->vehicle->brand }} {{ $featuredRequest->vehicle->model }} ({{ $featuredRequest->vehicle->year }})
                                                    </a>
                                                </div>
                                                <div class="text-gray-300 text-xs">
                                                    ${{ number_format($featuredRequest->vehicle->price, 0) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex items-center">
                                                    <span class="text-white font-medium">{{ $featuredRequest->user->name }}</span>
                                                </div>
                                                <div class="text-gray-300 text-xs">
                                                    {{ $featuredRequest->user->email }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                                <div class="flex items-center gap-2">
                                                    @if($featuredRequest->status === 'pending')
                                                        <form action="{{ route('admin.featured-requests.approve', $featuredRequest) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                    class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded transition duration-200">
                                                                Approve
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('admin.featured-requests.deny', $featuredRequest) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded transition duration-200">
                                                                Deny
                                                            </button>
                                                        </form>
                                                    @elseif($featuredRequest->status === 'approved')
                                                        <form action="{{ route('admin.featured-requests.revoke', $featuredRequest) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                    class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white text-xs rounded transition duration-200">
                                                                Revoke
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                                <a href="{{ route('vehicles.show', $featuredRequest->vehicle) }}"
                                                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-gray-600 hover:bg-gray-500 text-white text-sm font-medium transition-colors duration-200 shadow-sm hover:shadow-md border border-gray-500 hover:border-gray-400"
                                                   title="View Vehicle Page">
                                                    <span>View</span>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </a>
                                            </td>

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-700 rounded-lg p-12 text-center">
                            <div class="text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-white">No Featured Requests</h3>
                                <p class="mt-2 text-gray-300">When sellers request featured status for their vehicles, they will appear here.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div id="details-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col border border-gray-700">
            <div class="flex justify-between items-center p-6 border-b border-gray-700">
                <h3 class="text-xl font-semibold text-white">Featured Request Details</h3>
                <button id="close-modal-btn" onclick="hideDetailsModal()">×</button>
            </div>

            <div id="modal-content" class="p-6 overflow-y-auto flex-1">
                <!-- Content loaded here -->
            </div>
        </div>
    </div>

    <style>
        #close-modal-btn {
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

        #close-modal-btn:hover {
            background: rgba(220, 38, 38, 0.9);
            transform: scale(1.1);
        }
    </style>

    <script>
        function showDetailsModal(requestId) {
            fetch(`/admin/featured-requests/${requestId}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to load details');
                    }
                    return response.json();
                })
                .then(data => {
                    document.getElementById('modal-content').innerHTML = buildRequestDetails(data);
                    document.getElementById('details-modal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load details. Check console for more information.');
                });
        }

        function filterByStatus(status) {
            const url = new URL(window.location.href);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            window.location.href = url.toString();
        }

        function hideDetailsModal() {
            document.getElementById('details-modal').classList.add('hidden');
            document.getElementById('modal-content').innerHTML = '';
        }

        function buildRequestDetails(data) {
            let html = `
                <div class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <h4 class="font-semibold text-white text-lg">Request Information</h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-300 font-medium">Requested:</span> <span class="text-white ml-1">${data.requested_at}</span></p>
                                <p><span class="text-gray-300 font-medium">Status:</span> <span class="text-white ml-1">${data.status.charAt(0).toUpperCase() + data.status.slice(1)}</span></p>
                                ${data.processed_at ? `<p><span class="text-gray-300 font-medium">Processed:</span> <span class="text-white ml-1">${data.processed_at}</span></p>` : ''}
                            </div>
                        </div>

                        <div class="space-y-3">
                            <h4 class="font-semibold text-white text-lg">Vehicle Information</h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-300 font-medium">Vehicle:</span> <span class="text-white ml-1">${data.vehicle.brand} ${data.vehicle.model} (${data.vehicle.year})</span></p>
                                <p><span class="text-gray-300 font-medium">Price:</span> <span class="text-white ml-1">$${parseFloat(data.vehicle.price).toLocaleString()}</span></p>
                                <p><span class="text-gray-300 font-medium">Location:</span> <span class="text-white ml-1">${data.vehicle.location}</span></p>
                                <p><span class="text-gray-300 font-medium">Current Status:</span> <span class="text-white ml-1">${data.vehicle.is_featured ? 'Featured' : 'Regular'}</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h4 class="font-semibold text-white text-lg">Seller Information</h4>
                        <div class="space-y-2 text-sm">
                            <p><span class="text-gray-300 font-medium">Name:</span> <span class="text-white ml-1">${data.user.name}</span></p>
                            <p><span class="text-gray-300 font-medium">Email:</span> <span class="text-white ml-1">${data.user.email}</span></p>
                            <p><span class="text-gray-300 font-medium">Account Type:</span> <span class="text-white ml-1">${data.user.account_type}</span></p>
                            ${data.user.phone ? `<p><span class="text-gray-300 font-medium">Phone:</span> <span class="text-white ml-1">${data.user.phone}</span></p>` : ''}
                        </div>
                    </div>

                    ${data.admin_notes ? `
                    <div class="space-y-3">
                        <h4 class="font-semibold text-white text-lg">Admin Notes</h4>
                        <p class="text-gray-200 leading-relaxed text-sm">${data.admin_notes}</p>
                    </div>
                    ` : ''}

                    ${data.can_be_processed ? `
                    <div class="border-t border-gray-700 pt-6">
                        <h4 class="font-semibold text-white text-lg mb-4">Take Action</h4>
                        <form id="action-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Admin Notes (Optional)</label>
                                <textarea id="admin_notes" name="admin_notes" rows="3"
                                          class="w-full bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red"
                                          placeholder="Add any notes about this decision..."></textarea>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" onclick="submitAction('approve', ${data.id})"
                                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200">
                                    Approve Request
                                </button>
                                <button type="button" onclick="submitAction('deny', ${data.id})"
                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition duration-200">
                                    Deny Request
                                </button>
                            </div>
                        </form>
                    </div>
                    ` : ''}
                </div>
            `;

            return html;
        }

        function submitAction(action, requestId) {
            const form = document.getElementById('action-form');
            const formData = new FormData();
            formData.append('admin_notes', document.getElementById('admin_notes').value);

            const route = action === 'approve'
                ? `/admin/featured-requests/${requestId}/approve`
                : `/admin/featured-requests/${requestId}/deny`;

            fetch(route, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'text/html',
                },
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    window.location.reload();
                } else {
                    throw new Error('Failed to process request');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to process request. Please try again.');
            });
        }
    </script>
</x-app-layout>
