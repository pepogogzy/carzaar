<x-app-layout>
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
            <!-- Vehicle Header -->
            <div class="p-4 bg-gray-900 border-b border-gray-700">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('vehicles.show', $message->vehicle) }}" class="block hover:opacity-75 transition-opacity">
                        @if($message->vehicle->primaryImage)
                            <img src="{{ $message->vehicle->primaryImage->image_path }}" alt="{{ $message->vehicle->title }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <img src="{{ asset('storage/default_car_icon.png') }}" alt="No image available" class="w-16 h-16 bg-gray-700 rounded-lg object-contain p-2">
                        @endif
                    </a>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-white">{{ $message->vehicle->title }}</h3>
                        <p class="text-sm text-gray-400">${{ number_format($message->vehicle->price) }} • {{ $message->vehicle->year }} • {{ number_format($message->vehicle->mileage) }} mi</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-400">Talking with:</span>
                        <span class="px-3 py-1 bg-custom-red text-white rounded-full text-sm font-medium">
                            {{ auth()->user()->isSeller() ? $message->buyer->name : $message->seller->name }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="h-96 overflow-y-auto p-4 space-y-4" id="messages-container">
                <!-- Initial Message -->
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">
                                {{ substr($message->buyer->name, 0, 1) }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1 max-w-xs lg:max-w-md">
                        <div class="bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-400 mb-1">{{ $message->buyer->name }} • {{ $message->created_at->format('M j, g:i A') }}</p>
                            <p class="text-white">{{ $message->message }}</p>
                        </div>
                    </div>
                </div>

                <!-- Replies -->
                @foreach($message->replies()->with('user')->orderBy('created_at')->get() as $reply)
                    <div class="flex items-start space-x-3 {{ $reply->user_id === auth()->user()->id ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 {{ $reply->user_id === auth()->user()->id ? 'bg-green-600' : 'bg-blue-600' }} rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">
                                    {{ substr($reply->user->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1 max-w-xs lg:max-w-md">
                            <div class="bg-gray-700 rounded-lg p-3">
                                <p class="text-sm text-gray-400 mb-1">{{ $reply->user->name }} • {{ $reply->created_at->format('M j, g:i A') }}</p>
                                <p class="text-white">{{ $reply->reply }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Message Input -->
            <div class="p-4 bg-gray-900 border-t border-gray-700">
                <form action="{{ route('messages.reply', $message) }}" method="POST" id="reply-form">
                    @csrf
                    <div class="flex space-x-3">
                        <input type="text" 
                               name="reply" 
                               id="reply-input"
                               class="flex-1 bg-gray-700 text-white px-4 py-2 rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red focus:outline-none" 
                               placeholder="Type your message..." 
                               required>
                        <button type="submit" 
                                class="bg-custom-red hover:bg-custom-red-dark text-white px-6 py-2 rounded-lg transition duration-200 flex items-center space-x-2">
                            <span>Send</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Status Actions (for seller) -->
            @if(auth()->user()->isSeller() && $message->seller_id === auth()->user()->id)
                <div class="p-4 bg-gray-900 border-t border-gray-700">
                    <form action="{{ route('messages.update', $message) }}" method="POST" class="flex items-center justify-between">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-400">Status:</span>
                            <select name="status" class="bg-gray-700 text-white px-3 py-1 rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red focus:outline-none">
                                <option value="new" {{ $message->status === 'new' ? 'selected' : '' }}>New</option>
                                <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Replied</option>
                                <option value="closed" {{ $message->status === 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        <button type="submit" class="text-sm bg-gray-700 hover:bg-gray-600 text-white px-4 py-1 rounded-lg transition duration-200">
                            Update Status
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Back to Messages -->
        <div class="mt-4">
            <a href="{{ route('messages.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Messages</span>
            </a>
        </div>
    </div>

<script>
        let currentUserId = {{ auth()->user()->id }};
        let messageId = {{ $message->id }};
        let lastReplyCount = {{ $message->replies->count() }};

        // Auto-scroll to bottom when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('messages-container');
            container.scrollTop = container.scrollHeight;

            // Try WebSocket first, fallback to polling
            initializeRealtimeConnection();
        });

        function initializeRealtimeConnection() {
            try {
                // Try WebSocket connection
                const ws = window.ChatSocket.connect(messageId, {
                    onMessage: (data) => {
                        if (data.reply && data.reply.user_id !== currentUserId) {
                            addMessageToChat(data.reply);
                            updateUnreadCount();
                        }
                    }
                });
                
                // Fallback to polling after 5 seconds if WebSocket doesn't connect
                setTimeout(() => {
                    if (ws.readyState !== 1) { // 1 means OPEN
                        console.log('WebSocket not connected, falling back to polling');
                        window.ChatSocket.disconnect(messageId);
                        startPolling();
                    }
                }, 5000);
                
            } catch (error) {
                console.log('WebSocket not available, using polling:', error);
                startPolling();
            }
        }

        function startPolling() {
            window.ChatPolling.start(messageId, (newReplies) => {
                if (newReplies.length > lastReplyCount) {
                    const newReply = newReplies[newReplies.length - 1];
                    if (newReply.user_id !== currentUserId) {
                        addMessageToChat(newReply);
                        updateUnreadCount();
                    }
                    lastReplyCount = newReplies.length;
                }
            });
        }

        // Auto-scroll to bottom after sending a message
        document.getElementById('reply-form').addEventListener('submit', function(e) {
            setTimeout(() => {
                const container = document.getElementById('messages-container');
                container.scrollTop = container.scrollHeight;
            }, 100);
        });

        // Focus on input field
        document.getElementById('reply-input').focus();

        function addMessageToChat(reply) {
            const container = document.getElementById('messages-container');
            const isOwnMessage = reply.user_id === currentUserId;
            
            const messageHtml = `
                <div class="flex items-start space-x-3 ${isOwnMessage ? 'flex-row-reverse space-x-reverse' : ''}">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 ${isOwnMessage ? 'bg-green-600' : 'bg-blue-600'} rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">
                                ${reply.user ? reply.user.name.charAt(0) : '?'}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1 max-w-xs lg:max-w-md">
                        <div class="bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-400 mb-1">${reply.user ? reply.user.name : 'Unknown'} • Just now</p>
                            <p class="text-white">${reply.reply}</p>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', messageHtml);
            container.scrollTop = container.scrollHeight;
        }

        function updateUnreadCount() {
            fetch('{{ route("api.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const messagesLink = document.querySelector('a[href="{{ route("messages.index") }}"]');
                    if (messagesLink) {
                        let badge = messagesLink.querySelector('.bg-red-600');
                        
                        if (data.count > 0) {
                            if (!badge) {
                                badge = document.createElement('span');
                                badge.className = 'absolute -top-1 -right-2 bg-red-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center';
                                messagesLink.classList.add('relative');
                                messagesLink.appendChild(badge);
                            }
                            badge.textContent = data.count;
                        } else if (badge) {
                            badge.remove();
                        }
                    }
                })
                .catch(error => console.error('Error updating unread count:', error));
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            window.ChatSocket.disconnect(messageId);
            window.ChatPolling.stop(messageId);
        });
    </script>
</x-app-layout>