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
            .file\:text-custom-red::file-selector-button {
                color: #fc0008 !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-900">
        <div class="min-h-screen bg-gray-900">
            <!-- Top Navigation -->
            <nav class="bg-gray-800 border-b border-gray-700 w-full">
                <div class="max-w-full px-6">
                    <div class="flex justify-between items-center h-16">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            <a href="/" class="flex items-center">
                                <img src="{{ asset('storage/logo.png') }}"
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
                            <a href="/about" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                About Us
                            </a>
                            <a href="/contact" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                Contact
                            </a>

                            @guest
                                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium transition duration-200 p-2">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="bg-custom-red hover:bg-custom-red-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200">
                                    Register
                                </a>
                            @endguest
                            @auth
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

            <!-- Auth Content -->
            <div class="min-h-screen flex flex-col items-center pt-20">
                <div class="w-full sm:max-w-3xl px-6 py-4 bg-gray-800 border border-gray-700 shadow-lg overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
