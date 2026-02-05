<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Edit Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 rounded-lg shadow border border-gray-700">
                <form method="post" action="{{ route('profile.update') }}" class="p-8 space-y-6">
                    @csrf
                    @method('patch')

                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                            Full Name
                        </label>
                        <input id="name" name="name" type="text" 
                               class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                               value="{{ old('name', auth()->user()->name) }}" required autofocus>
                        @error('name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field (Disabled) -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            Email Address
                        </label>
                        <input id="email" name="email" type="email" 
                               class="mt-1 block w-full bg-gray-600 text-gray-400 border-gray-600 rounded-lg px-4 py-3 cursor-not-allowed opacity-50" 
                               value="{{ auth()->user()->email }}" disabled>
                        <p class="mt-1 text-xs text-gray-500">Email cannot be changed. Contact support if needed.</p>
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">
                            Phone Number (Optional)
                        </label>
                        <input id="phone" name="phone" type="tel" 
                               class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                               value="{{ old('phone', auth()->user()->phone) }}" placeholder="Enter your phone number">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Account Type (Hidden) -->
                    <input type="hidden" name="account_type" value="{{ auth()->user()->account_type }}">
                    @if(auth()->user()->isSeller())
                        <input type="hidden" name="seller_type" value="{{ auth()->user()->seller_type }}">
                    @endif

                    <div class="text-sm text-gray-400 bg-gray-700 p-4 rounded-lg border border-gray-600">
                        <p class="font-medium text-white mb-2">Account Information</p>
                        <p><strong>Account Type:</strong> {{ ucfirst(auth()->user()->account_type) }}</p>
                        @if(auth()->user()->isSeller())
                            <p><strong>Seller Type:</strong> {{ ucfirst(auth()->user()->seller_type) }}</p>
                        @endif
                        <p class="text-xs mt-2">Account type cannot be changed. Contact support if you need to switch account types.</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="flex-1 bg-custom-red hover:bg-custom-red-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-red">
                            Save Changes
                        </button>
                        
                        <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>

                    @if (session('status') === 'profile-updated')
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                             class="mt-4 p-4 bg-green-900 border border-green-700 rounded-lg">
                            <p class="text-sm text-green-200">{{ __('Profile updated successfully!') }}</p>
                        </div>
                    @endif
                </form>
            </div>

            <!-- Company Profile Section -->
            @include('profile.partials.company-profile-form')

            <!-- Password Change Section -->
            <div class="mt-8 bg-gray-800 rounded-lg shadow border border-gray-700">
                <div class="p-8">
                    <h3 class="text-lg font-medium text-white mb-6">Change Password</h3>
                    
                    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')
                        @csrf
                        @method('put')

                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">
                                Current Password
                            </label>
                            <input id="current_password" name="current_password" type="password" 
                                   class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                                   required autocomplete="current-password">
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                                New Password
                            </label>
                            <input id="password" name="password" type="password" 
                                   class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                                   required autocomplete="new-password">
                            @error('password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                                Confirm New Password
                            </label>
                            <input id="password_confirmation" name="password_confirmation" type="password" 
                                   class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                                   required autocomplete="new-password">
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4 mt-6">
                            <button type="submit" class="flex-1 bg-custom-red hover:bg-custom-red-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-red">
                                Update Password
                            </button>
                        </div>

                        @if (session('status') === 'password-updated')
                            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                                 class="mt-4 p-4 bg-green-900 border border-green-700 rounded-lg">
                                <p class="text-sm text-green-200">{{ __('Password updated successfully!') }}</p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>