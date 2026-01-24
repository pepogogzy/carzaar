<x-guest-layout>
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-gray-800 py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-700">
            <form class="space-y-6" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Account Type -->
                <div>
                    <label for="account_type" class="block text-sm font-medium text-gray-300">Account Type</label>
                    <div class="mt-1">
                        <select id="account_type" name="account_type"
                                class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white"
                                required onchange="toggleSellerType()">
                            <option value="">Select Account Type</option>
                            <option value="buyer" @if(old('account_type') == 'buyer') selected @endif>Buyer</option>
                            <option value="seller" @if(old('account_type') == 'seller') selected @endif>Seller</option>
                        </select>
                        @error('account_type')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Seller Type (shown only when seller is selected) -->
                <div id="seller_type_div" style="display: none;">
                    <label for="seller_type" class="block text-sm font-medium text-gray-300">Seller Type</label>
                    <div class="mt-1">
                        <select id="seller_type" name="seller_type"
                                class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white">
                            <option value="">Select Seller Type</option>
                            <option value="individual" @if(old('seller_type') == 'individual') selected @endif>Individual</option>
                            <option value="company" @if(old('seller_type') == 'company') selected @endif>Company</option>
                        </select>
                        @error('seller_type')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" :value="old('name')" required autofocus autocomplete="name"
                               class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white" />
                        @error('name')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" :value="old('email')" required autocomplete="username"
                               class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white" />
                        @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white" />
                        @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirm Password</label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white" />
                        @error('password_confirmation')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-300">Phone (Optional)</label>
                    <div class="mt-1">
                        <input id="phone" name="phone" type="tel" :value="old('phone')" autocomplete="tel"
                               class="block w-full appearance-none rounded-md border border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-custom-red sm:text-sm bg-gray-700 text-white" />
                        @error('phone')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Already Registered Link -->
                <div class="text-sm text-center">
                    <a href="{{ route('login') }}" class="font-medium text-custom-red hover:text-custom-red-dark">
                        {{ __('Already registered?') }}
                    </a>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="flex w-full justify-center bg-custom-red hover:bg-custom-red-dark py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-red transition duration-200">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSellerType() {
            const accountType = document.getElementById('account_type').value;
            const sellerTypeDiv = document.getElementById('seller_type_div');
            const sellerTypeSelect = document.getElementById('seller_type');

            const phoneLabel = document.querySelector('label[for="phone"]');
            const phoneInput = document.getElementById('phone');

            if (accountType === 'seller') {
                sellerTypeDiv.style.display = 'block';
                sellerTypeSelect.required = true;
                phoneLabel.textContent = 'Phone';
                phoneInput.required = true;
            } else {
                sellerTypeDiv.style.display = 'none';
                sellerTypeSelect.required = false;
                sellerTypeSelect.value = '';
                phoneLabel.textContent = 'Phone (Optional)';
                phoneInput.required = false;
            }
        }

        // Run on page load in case of form submission errors
        document.addEventListener('DOMContentLoaded', function() {
            toggleSellerType();
        });
    </script>
</x-guest-layout>
