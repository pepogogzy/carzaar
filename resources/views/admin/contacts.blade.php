<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="px-8 py-8">
                <h1 class="text-3xl font-bold text-white mb-8">Contact Form Submissions</h1>

                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-white">All Contact Submissions</h2>
                        <div class="text-white text-sm">
                            {{ \App\Models\Contact::count() }} total submissions
                        </div>
                    </div>

                    @if($contacts->count() > 0)
                        <div class="bg-gray-700 overflow-hidden shadow-lg rounded-lg">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-600">
                                    <thead class="bg-gray-600">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Reason
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            User
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Message Preview
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody class="bg-gray-700 divide-y divide-gray-600">
                                    @foreach($contacts as $contact)
                                        <tr class="hover:bg-gray-600 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                                {{ $contact->created_at->format('M j, Y g:i A') }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/20 text-white border border-red-500/30">
                                                        {{ ucfirst(str_replace('_', ' ', $contact->reason)) }}
                                                    </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                @if($contact->user)
                                                    <div class="flex items-center">
                                                        <span class="text-white font-medium">{{ $contact->user_name }}</span>
                                                        <span class="text-gray-300 ml-2">{{ $contact->user_email }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-gray-300">Guest User</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <p class="text-sm text-white max-w-xs truncate">
                                                    {{ Str::limit($contact->message, 100) }}
                                                </p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                                <button onclick="showDetailsModal({{ $contact->id }})"
                                                        class="text-custom-red hover:text-red-400 font-medium transition-colors">
                                                    View Details
                                                </button>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 01-2-2H7a2 2 0 01-2 2v6a2 2 0 01 2 2h8a2 2 0 01 2-2V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-white">No Contact Submissions</h3>
                                <p class="mt-2 text-gray-300">When users submit contact forms, they will appear here.</p>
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
                <h3 class="text-xl font-semibold text-white">Contact Details</h3>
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
        function showDetailsModal(contactId) {
            fetch(`/admin/contacts/${contactId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal-content').innerHTML = buildContactDetails(data);
                    document.getElementById('details-modal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load details');
                });
        }

        function hideDetailsModal() {
            document.getElementById('details-modal').classList.add('hidden');
            document.getElementById('modal-content').innerHTML = '';
        }

        function buildContactDetails(data) {
            let html = `
                <div class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <h4 class="font-semibold text-white text-lg">Contact Information</h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-300 font-medium">Date:</span> <span class="text-white ml-1">${data.created_at}</span></p>
                                <p><span class="text-gray-300 font-medium">Reason:</span> <span class="text-white ml-1">${data.reason.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span></p>
                            `;

            if (data.user_name) {
                html += `<p><span class="text-gray-300 font-medium">Name:</span> <span class="text-white ml-1">${data.user_name}</span></p>`;
                html += `<p><span class="text-gray-300 font-medium">Email:</span> <span class="text-white ml-1">${data.user_email}</span></p>`;
            } else {
                html += `<p><span class="text-gray-300 font-medium">User:</span> <span class="text-white ml-1">Guest</span></p>`;
            }

            if (data.user_phone) {
                html += `<p><span class="text-gray-300 font-medium">Phone:</span> <span class="text-white ml-1">${data.user_phone}</span></p>`;
            }
            html += `</div></div>`;

            html += `<div class="space-y-3"><h4 class="font-semibold text-white text-lg">Message</h4><p class="text-gray-200 leading-relaxed">${data.message}</p></div></div>`;

            // Add conditional fields (vehicle_id, seller_id, subject, company_name, partnership_type)
            if (data.vehicle_id || data.seller_id || data.subject || data.company_name || data.partnership_type) {
                html += '<div class="border-t border-gray-700 pt-6 space-y-2 text-sm">';
                html += '<h4 class="font-semibold text-white text-lg mb-3">Additional Information</h4>';
                if (data.vehicle_id) html += `<p><span class="text-gray-300 font-medium">Vehicle ID:</span> <span class="text-white ml-1">${data.vehicle_id}</span></p>`;
                if (data.seller_id) html += `<p><span class="text-gray-300 font-medium">Seller ID:</span> <span class="text-white ml-1">${data.seller_id}</span></p>`;
                if (data.subject) html += `<p><span class="text-gray-300 font-medium">Subject:</span> <span class="text-white ml-1">${data.subject}</span></p>`;
                if (data.company_name) html += `<p><span class="text-gray-300 font-medium">Company:</span> <span class="text-white ml-1">${data.company_name}</span></p>`;
                if (data.partnership_type) html += `<p><span class="text-gray-300 font-medium">Partnership:</span> <span class="text-white ml-1">${data.partnership_type}</span></p>`;
                html += '</div>';
            }

            html += '</div>';
            return html;
        }
    </script>
</x-app-layout>
