<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Favicons -->
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icon_180.png') }}">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon_192.png') }}">
        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon_512.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom red color styles -->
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
        </style>
    </head>
    <body class="bg-gray-900 m-0 p-0 font-sans antialiased">
        <div class="min-h-screen bg-gray-900">
            <!-- Top Navigation Bar -->
            <nav class="bg-gray-800 border-b border-gray-700 w-full">
                <div class="max-w-full px-6">
                    <div class="flex justify-between items-center h-16">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            <a href="/" class="flex items-center">
                                <img src="{{ asset('logo.png') }}"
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
                            @if(!auth()->check() || !auth()->user()->isAdmin())
                                <a href="/contact" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                    Contact
                                </a>
                            @endif

                            @guest
                                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200">
                                    Register
                                </a>
                            @endguest
                            @auth
                                @if(auth()->user()->isBuyer() || auth()->user()->isSeller())
                                    <a href="{{ route('messages.index') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 relative">
                                        Messages
                                        @if(auth()->check() && auth()->user()->getUnreadMessagesCount() > 0)
                                            <span class="absolute -top-2 -right-3 bg-red-600 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center leading-none">
                                            {{ auth()->user()->getUnreadMessagesCount() }}
                                        </span>
                                        @endif
                                    </a>
                                @endif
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

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gray-800 border-b border-gray-700">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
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

                <div class="pt-4 text-center text-gray-400">
                    <p class="text-custom-red">DISCLAIMER: All data on this site, including images, listings, and seller information, is fictional and provided for demonstration purposes only.</p>
                </div>
            </div>
        </footer>

        @auth
            <script>
                // Update unread message count periodically
                window.updateUnreadCount = async function() {
                try {
                    const response = await fetch('{{ route("api.unread-count") }}');
                    const data = await response.json();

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
                } catch (error) {
                    console.error('Error updating unread count:', error);
                }
            }

            // Update count every 10 seconds (more frequent than before)
            setInterval(window.updateUnreadCount, 10000);

            // Initial update when page loads
            document.addEventListener('DOMContentLoaded', window.updateUnreadCount);
        </script>
    @endauth
</body>
</html>
