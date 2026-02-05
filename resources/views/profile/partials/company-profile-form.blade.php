@if(auth()->user()->isCompanySeller())
    <div class="bg-gray-800 rounded-lg shadow border border-gray-700">
        <div class="p-8">
            <h3 class="text-lg font-medium text-white mb-6">Company Profile Information</h3>
            
            <form method="post" action="{{ route('company.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('patch')

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-300 mb-2">
                        Address
                    </label>
                    <textarea id="address" name="address" rows="3"
                              class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                              required>{{ old('address', auth()->user()->companyProfile?->address) }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- City and Postal Code -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-300 mb-2">
                            City
                        </label>
                        <input id="city" name="city" type="text" 
                               class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                               value="{{ old('city', auth()->user()->companyProfile?->city) }}" required>
                        @error('city')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-gray-300 mb-2">
                            Postal Code
                        </label>
                        <input id="postal_code" name="postal_code" type="text" 
                               class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                               value="{{ old('postal_code', auth()->user()->companyProfile?->postal_code) }}" required>
                        @error('postal_code')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Website (Optional) -->
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-300 mb-2">
                        Website (Optional)
                    </label>
                    <input id="website" name="website" type="url" 
                           class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3" 
                           value="{{ old('website', auth()->user()->companyProfile?->website) }}" placeholder="https://example.com">
                    @error('website')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Logo Upload -->
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-300 mb-2">
                        Company Logo
                    </label>
                    
                    @if(auth()->user()->companyProfile?->logo)
                        <div class="mb-4">
                            <p class="text-sm text-gray-400 mb-2">Current Logo:</p>
                            <img src="{{ asset('storage/logos/' . auth()->user()->companyProfile->logo) }}" 
                                 alt="Company Logo" class="h-20 w-auto rounded border border-gray-600">
                        </div>
                    @endif
                    
                    <input id="logo" name="logo" type="file" 
                           class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-custom-red file:text-white hover:file:bg-custom-red-dark" 
                           accept="image/*">
                    <p class="mt-1 text-xs text-gray-500">Upload a new logo to replace the current one. Accepted formats: JPG, PNG, GIF. Max size: 2MB.</p>
                    @error('logo')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>



                <div class="flex items-center gap-4">
                    <button type="submit" class="flex-1 bg-custom-red hover:bg-custom-red-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-red">
                        Update Company Profile
                    </button>
                </div>

                @if (session('status') === 'company-profile-updated')
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                         class="mt-4 p-4 bg-green-900 border border-green-700 rounded-lg">
                        <p class="text-sm text-green-200">{{ __('Company profile updated successfully!') }}</p>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endif