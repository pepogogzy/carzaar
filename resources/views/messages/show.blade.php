<x-app-layout>
    <style>
        /* Dark scrollbar for the chat container (Chrome/Edge/Safari) */
        .scrollbar-dark::-webkit-scrollbar { width: 10px; }
        .scrollbar-dark::-webkit-scrollbar-track { background: #111827; } /* gray-900-ish */
        .scrollbar-dark::-webkit-scrollbar-thumb {
            background-color: #374151; /* gray-700 */
            border-radius: 9999px;
            border: 2px solid #111827; /* makes it look inset */
        }
        .scrollbar-dark::-webkit-scrollbar-thumb:hover { background-color: #4B5563; } /* gray-600 */

        /* Firefox */
        .scrollbar-dark {
            scrollbar-width: thin;
            scrollbar-color: #374151 #111827; /* thumb track */
        }
    </style>

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 py-8">
        <!-- Make the whole chat card fill most of viewport height -->
        <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden flex flex-col"
             style="height: calc(100vh - 10rem);">

            <!-- Vehicle Header (fixed height, does not scroll) -->
            <div class="p-4 bg-gray-900 border-b border-gray-700 shrink-0">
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
                            {{ auth()->user()->id === $message->seller_id ? $message->buyer->name : $message->seller->name }}
                        </span>
                        {{-- Show review button when messaging a seller (but not reviewing yourself) --}}
                        @if($message->seller->isSeller() && auth()->user()->id === $message->buyer_id)
                            <button onclick="openReviewModal()"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm transition duration-200">
                                Review Seller
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Messages Area (takes remaining height, scrolls) -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-dark"
                 id="messages-container">
                <!-- Initial Message -->
                <div class="flex items-start space-x-3 {{ $message->buyer_id === auth()->user()->id ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <div class="flex-shrink-0">
                        @if($message->buyer->isCompanySeller() && $message->buyer->companyProfile?->logo)
                            <img src="{{ asset('storage/logos/' . $message->buyer->companyProfile->logo) }}"
                                 alt="{{ $message->buyer->name }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 {{ $message->buyer_id === auth()->user()->id ? 'bg-green-600' : 'bg-blue-600' }} rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">
                                    {{ substr($message->buyer->name, 0, 1) }}
                                </span>
                            </div>
                        @endif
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
                            @if($reply->user->isCompanySeller() && $reply->user->companyProfile?->logo)
                                <img src="{{ asset('storage/logos/' . $reply->user->companyProfile->logo) }}"
                                     alt="{{ $reply->user->name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 {{ $reply->user_id === auth()->user()->id ? 'bg-green-600' : 'bg-blue-600' }} rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">
                                        {{ substr($reply->user->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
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

            <!-- Message Input (fixed at bottom) -->
            <div class="p-4 bg-gray-900 border-t border-gray-700 shrink-0">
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
                <div class="p-4 bg-gray-900 border-t border-gray-700 shrink-0">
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

    <!-- Review Modal (unchanged) -->
    <div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-gray-800 rounded-lg border border-gray-700 max-w-md w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-white">Review Seller</h3>
                    <button onclick="closeReviewModal()" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="reviewForm" onsubmit="submitReview(event)">
                    @csrf
                    <input type="hidden" name="seller_id" value="{{ $message->seller->id }}">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Rating</label>
                        <div class="flex space-x-1" id="starRating">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        class="star-button text-3xl text-gray-400 hover:text-yellow-400 transition-colors"
                                        data-rating="{{ $i }}"
                                        onclick="setRating({{ $i }})">
                                    ☆
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="0" required>
                        @error('rating')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="comment" class="block text-sm font-medium text-gray-300 mb-2">Comment</label>
                        <textarea name="comment"
                                  id="comment"
                                  rows="4"
                                  class="w-full bg-gray-700 text-white px-3 py-2 rounded-lg border border-gray-600 focus:border-custom-red focus:ring-1 focus:ring-custom-red focus:outline-none"
                                  placeholder="Share your experience with this seller..."
                                  required></textarea>
                        @error('comment')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button"
                                onclick="closeReviewModal()"
                                class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition duration-200">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-custom-red hover:bg-custom-red-dark text-white rounded-lg transition duration-200">
                            Submit Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentUserId = {{ auth()->user()->id }};
        let messageId = {{ $message->id }};
        let lastReplyCount = {{ $message->replies->count() }};

        const container = () => document.getElementById('messages-container');

        // Only autoscroll if the user is already near the bottom (prevents annoying jump). [web:7]
        function isNearBottom(el, threshold = 120) {
            return (el.scrollHeight - el.scrollTop - el.clientHeight) < threshold;
        }

        function scrollToBottom(el, behavior = 'auto') {
            el.scrollTo({ top: el.scrollHeight, behavior });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const el = container();
            scrollToBottom(el, 'auto');
            initializeRealtimeConnection();
        });

        function initializeRealtimeConnection() {
            try {
                const ws = window.ChatSocket.connect(messageId, {
                    onMessage: (data) => {
                        const el = container();
                        const shouldStick = isNearBottom(el);

                        if (data.reply.user_id !== currentUserId) {
                            addMessageToChat(data.reply, shouldStick);
                            updateUnreadCount();
                        }
                    }
                });

                setTimeout(() => {
                    if (ws.readyState !== 1) {
                        window.ChatSocket.disconnect(messageId);
                        startPolling();
                    }
                }, 5000);

            } catch (error) {
                startPolling();
            }
        }

        function startPolling() {
            window.ChatPolling.start(messageId, (newReplies) => {
                if (newReplies.length > lastReplyCount) {
                    const newReply = newReplies[newReplies.length - 1];
                    const el = container();
                    const shouldStick = isNearBottom(el);

                    if (newReply.user_id !== currentUserId) {
                        addMessageToChat(newReply, shouldStick);
                        updateUnreadCount();
                    }
                    lastReplyCount = newReplies.length;
                }
            });
        }

        document.getElementById('reply-form').addEventListener('submit', function() {
            setTimeout(() => {
                const el = container();
                scrollToBottom(el, 'smooth');
                if (window.updateUnreadCount) window.updateUnreadCount();
            }, 100);
        });

        document.getElementById('reply-input').focus();

        function addMessageToChat(reply, shouldStick = true) {
            const el = container();
            const isOwnMessage = reply.user_id === currentUserId;

            const messageHtml = `
                <div class="flex items-start space-x-3 ${isOwnMessage ? 'flex-row-reverse space-x-reverse' : ''}">
                    <div class="flex-shrink-0">
                        ${reply.user && reply.user.is_company_seller && reply.user.company_logo ?
                            `<img src="${reply.user.company_logo}" alt="${reply.user.name}" class="w-10 h-10 rounded-full object-cover">` :
                            `<div class="w-10 h-10 ${isOwnMessage ? 'bg-green-600' : 'bg-blue-600'} rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">
                                    ${reply.user ? reply.user.name.charAt(0) : '?'}
                                </span>
                            </div>`
                        }
                    </div>
                    <div class="flex-1 max-w-xs lg:max-w-md">
                        <div class="bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-400 mb-1">${reply.user ? reply.user.name : 'Unknown'} • Just now</p>
                            <p class="text-white">${reply.reply}</p>
                        </div>
                    </div>
                </div>
            `;

            el.insertAdjacentHTML('beforeend', messageHtml);
            if (shouldStick) scrollToBottom(el, 'smooth');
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

        // Review Modal Functions (unchanged)
        let selectedRating = 0;

        function openReviewModal() {
            document.getElementById('reviewModal').classList.remove('hidden');
            document.getElementById('reviewModal').classList.add('flex');
            resetRating();
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
            document.getElementById('reviewModal').classList.remove('flex');
            resetRating();
            document.getElementById('reviewForm').reset();
        }

        function setRating(rating) {
            selectedRating = rating;
            document.getElementById('ratingInput').value = rating;

            const starButtons = document.querySelectorAll('.star-button');
            starButtons.forEach((button, index) => {
                if (index < rating) {
                    button.innerHTML = '★';
                    button.classList.add('text-yellow-400');
                    button.classList.remove('text-gray-400');
                } else {
                    button.innerHTML = '☆';
                    button.classList.add('text-gray-400');
                    button.classList.remove('text-yellow-400');
                }
            });
        }

        function resetRating() {
            selectedRating = 0;
            document.getElementById('ratingInput').value = 0;

            const starButtons = document.querySelectorAll('.star-button');
            starButtons.forEach(button => {
                button.innerHTML = '☆';
                button.classList.add('text-gray-400');
                button.classList.remove('text-yellow-400');
            });
        }

        function submitReview(event) {
            event.preventDefault();

            const form = document.getElementById('reviewForm');
            const formData = new FormData(form);

            if (selectedRating === 0) {
                alert('Please select a rating');
                return;
            }

            const comment = formData.get('comment');
            if (comment.trim().length < 10) {
                alert('Comment must be at least 10 characters long');
                return;
            }

            console.log("seller: ", formData.get('seller_id'));

            fetch('{{ route("reviews.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    seller_id: formData.get('seller_id'),
                    rating: formData.get('rating'),
                    comment: formData.get('comment'),
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeReviewModal();
                        showNotification('Review submitted successfully!');
                    } else {
                        if (data.errors) {
                            let errorMessage = 'Please fix the following errors:\n';
                            for (const [field, messages] of Object.entries(data.errors)) {
                                errorMessage += `${field}: ${messages.join(', ')}\n`;
                            }
                            alert(errorMessage);
                        } else {
                            alert(data.message || 'Failed to submit review');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error submitting review:', error);
                    alert('Failed to submit review. Please try again.');
                });
        }

        window.addEventListener('beforeunload', () => {
            window.ChatSocket.disconnect(messageId);
            window.ChatPolling.stop(messageId);
        });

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
