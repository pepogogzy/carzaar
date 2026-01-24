<x-app-layout>
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-gray-800 rounded-lg shadow border border-gray-700">
            <div class="px-8 py-8">
                <h1 class="text-3xl font-bold text-white text-center mb-8">Contact Us</h1>

                <form method="post" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf

                    <!-- Success Modal -->
                    <div id="success-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
                        <div class="bg-gray-800 rounded-lg shadow-xl max-w-md mx-4 p-8">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-white mb-2">Contact Form Submitted Successfully!</h3>
                                <p class="text-sm text-gray-300 mb-6">Your message has been sent successfully! We will get back to you soon.</p>
                                <button onclick="hideSuccessModal()" class="bg-custom-red hover:bg-custom-red-dark text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                    OK
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Reason Dropdown -->
                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-300 mb-2">
                            What would you like to contact us about?
                        </label>
                        <select id="reason" name="reason"
                                class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                required>
                            <option value="">Please select a reason</option>
                            <option value="report_seller">Report a Seller</option>
                            <option value="report_listing">Report a Listing</option>
                            <option value="promote_listing">Promote a Listing</option>
                            <option value="marketing">Marketing & Partnerships</option>
                            <option value="other">Other</option>
                        </select>
                        @error('reason')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Conditional Fields Based on Reason -->
                    <div id="conditional-fields" class="space-y-6">
                        <!-- Report Seller Fields -->
                        <div id="report_seller-fields" class="hidden space-y-4">
                            <div>
                                <label for="seller_name" class="block text-sm font-medium text-gray-300 mb-2">
                                    Seller Name or ID
                                </label>
                                <input id="seller_id" name="seller_name" type="text"
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                       placeholder="Enter seller name or vehicle listing ID">
                            </div>
                        </div>

                        <!-- Report Listing Fields -->
                        <div id="report_listing-fields" class="hidden space-y-4">
                            <div>
                                <label for="listing_id" class="block text-sm font-medium text-gray-300 mb-2">
                                    Listing ID or URL
                                </label>
                                <input id="listing_id" name="listing_id" type="text"
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                       placeholder="Enter listing ID or paste listing URL">
                            </div>
                        </div>

                        <!-- Promote Listing Fields -->
                        <div id="promote_listing-fields" class="hidden space-y-4">
                            <div>
                                <label for="vehicle_make_model" class="block text-sm font-medium text-gray-300 mb-2">
                                    Listing ID or URL
                                </label>
                                <input id="promote_listing_id" name="vehicle_make_model" type="text"
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                       placeholder="Enter listing ID or paste listing URL">
                            </div>
                        </div>

                        <!-- Other Fields -->
                        <div id="other-fields" class="hidden space-y-4">
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-300 mb-2">
                                    Subject
                                </label>
                                <input id="subject" name="subject" type="text"
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                       placeholder="Please enter a subject">
                            </div>
                        </div>

                        <!-- Marketing Fields -->
                        <div id="marketing-fields" class="hidden space-y-4">
                            <div>
                                <label for="partnership_type" class="block text-sm font-medium text-gray-300 mb-2">
                                    Partnership Type
                                </label>
                                <select id="partnership_type" name="partnership_type"
                                        class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3">
                                    <option value="">Please select partnership type</option>
                                    <option value="advertising">Advertising</option>
                                    <option value="partnership">Business Partnership</option>
                                    <option value="affiliate">Affiliate Program</option>
                                    <option value="sponsorship">Sponsorship</option>
                                </select>
                            </div>

                            <div>
                                <label for="company_name" class="block text-sm font-medium text-gray-300 mb-2">
                                    Company Name
                                </label>
                                <input id="company_name" name="company_name" type="text"
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                       placeholder="Your company name">
                            </div>
                        </div>
                    </div>

                    <!-- Message Field -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-2">
                            Message
                        </label>

                        <!-- Info Box for Seller/Listing Information -->
                        <div id="info-box" class="hidden mb-4 p-4 bg-blue-900 border border-blue-700 rounded-lg">
                            <div id="info-content" class="text-sm">
                                <!-- Seller/Listing info will be displayed here -->
                            </div>
                            <button type="button" onclick="clearInfoBox()" class="mt-2 text-xs text-blue-300 hover:text-white">
                                Clear Info
                            </button>
                        </div>

                        <textarea id="message" name="message" rows="5"
                                  class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3"
                                  placeholder="Please provide any additional details or questions..." required></textarea>
                        @error('message')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- User Information Section -->
                    <div class="bg-gray-700 p-6 rounded-lg border border-gray-600">
                        <h3 class="text-lg font-medium text-white mb-4">Your Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="user_name" class="block text-sm font-medium text-gray-300 mb-2">
                                    Name
                                </label>
                                <input id="user_name" name="user_name" type="text"
                                       value="{{ old('user_name', auth()->check() ? auth()->user()->name : '') }}"
                                       {{ auth()->check() ? 'readonly' : '' }}
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3 {{ auth()->check() ? 'cursor-not-allowed opacity-75' : '' }}"
                                       placeholder="Enter your name" required>
                            </div>

                            <div>
                                <label for="user_email" class="block text-sm font-medium text-gray-300 mb-2">
                                    Email
                                </label>
                                <input id="user_email" name="user_email" type="email"
                                       value="{{ old('user_email', auth()->check() ? auth()->user()->email : '') }}"
                                       {{ auth()->check() ? 'readonly' : '' }}
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3 {{ auth()->check() ? 'cursor-not-allowed opacity-75' : '' }}"
                                       placeholder="Enter your email address" required>
                            </div>

                            <div>
                                <label for="user_phone" class="block text-sm font-medium text-gray-300 mb-2">
                                    Phone
                                </label>
                                <input id="user_phone" name="user_phone" type="tel"
                                       value="{{ old('user_phone', auth()->check() ? auth()->user()->phone : '') }}"
                                       {{ auth()->check() ? 'readonly' : '' }}
                                       class="mt-1 block w-full bg-gray-700 text-white border-gray-600 rounded-lg focus:border-custom-red focus:ring-custom-red px-4 py-3 {{ auth()->check() ? 'cursor-not-allowed opacity-75' : '' }}"
                                       placeholder="Enter your phone number (optional)">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="flex-1 bg-custom-red hover:bg-custom-red-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-red">
                            Send Message
                        </button>

                        <a href="{{ route('home') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Show/hide conditional fields based on reason selection
        function toggleConditionalFields() {
            const reason = document.getElementById('reason').value;

            // Hide all conditional field containers
            const containers = [
                'report_seller-fields',
                'report_listing-fields',
                'payment-fields',
                'promote_listing-fields',
                'other-fields',
                'marketing-fields'
            ];

            containers.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.style.display = 'none';
                }
            });

            // Show selected field container
            if (reason && reason !== '') {
                const selectedContainer = document.getElementById(reason + '-fields');
                if (selectedContainer) {
                    selectedContainer.style.display = 'block';
                }
            }
        }

        // Success modal functions
        function showSuccessModal() {
            const modal = document.getElementById('success-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function hideSuccessModal() {
            const modal = document.getElementById('success-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Info box functions for seller/listing information
        function getSellerInfo(input_string){
            var id = parseInt(input_string);

            if (isNaN(id)) {
                displayErrorBox('Invalid Seller ID', 'Please enter a valid numeric seller ID');
                return;
            }

            fetch(`/api/sellers/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Seller not found');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displaySellerInfo(data.seller);
                    } else {
                        displayErrorBox('Seller Not Found', `No seller found with ID: ${id}`);
                    }
                })
                .catch(error => {
                    console.error('Error fetching seller info:', error);
                    displayErrorBox('Seller Not Found', `No seller found with ID: ${id}`);
                });
        }

        function getListingInfo(input_string){
            var id = parseInt(input_string);

            if (isNaN(id)) {
                displayErrorBox('Invalid Listing ID', 'Please enter a valid numeric listing ID');
                return;
            }

            fetch(`/api/vehicles/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Vehicle not found');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displayListingInfo(data.vehicle);
                    } else {
                        displayErrorBox('Listing Not Found', `No listing found with ID: ${id}`);
                    }
                })
                .catch(error => {
                    console.error('Error fetching vehicle info:', error);
                    displayErrorBox('Listing Not Found', `No listing found with ID: ${id}`);
                });
        }

        function displaySellerInfo(seller) {
            const infoBox = document.getElementById('info-box');
            const infoContent = document.getElementById('info-content');

            // Reset to blue theme for success
            infoBox.className = 'mb-4 p-4 bg-blue-900 border border-blue-700 rounded-lg';

            infoContent.innerHTML = `
                <div class="space-y-2">
                    <h4 class="font-semibold text-white text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                        Seller Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-white">
                        <div>
                            <span class="text-blue-300 font-medium">Name:</span>
                            <span class="ml-2">${seller.name}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Email:</span>
                            <span class="ml-2">${seller.email}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Account Type:</span>
                            <span class="ml-2">${seller.account_type}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Member Since:</span>
                            <span class="ml-2">${new Date(seller.created_at).toLocaleDateString()}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Total Listings:</span>
                            <span class="ml-2">${seller.vehicles_count || 0}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Status:</span>
                            <span class="ml-2">${seller.email_verified_at ? 'Verified' : 'Not Verified'}</span>
                        </div>
                    </div>
                </div>
            `;

            infoBox.classList.remove('hidden');
        }

        function displayListingInfo(vehicle) {
            const infoBox = document.getElementById('info-box');
            const infoContent = document.getElementById('info-content');

            // Reset to blue theme for success
            infoBox.className = 'mb-4 p-4 bg-blue-900 border border-blue-700 rounded-lg';

            infoContent.innerHTML = `
                <div class="space-y-2">
                    <h4 class="font-semibold text-white text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                            <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
                        </svg>
                        Vehicle Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-white">
                        <div>
                            <span class="text-blue-300 font-medium">Make & Model:</span>
                            <span class="ml-2">${vehicle.make} ${vehicle.model}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Year:</span>
                            <span class="ml-2">${vehicle.year}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Price:</span>
                            <span class="ml-2">$${Number(vehicle.price).toLocaleString()}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Mileage:</span>
                            <span class="ml-2">${Number(vehicle.mileage).toLocaleString()} miles</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Status:</span>
                            <span class="ml-2">${vehicle.status}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Seller:</span>
                            <span class="ml-2">${vehicle.user ? vehicle.user.name : 'Unknown'}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Listed:</span>
                            <span class="ml-2">${new Date(vehicle.created_at).toLocaleDateString()}</span>
                        </div>
                        <div>
                            <span class="text-blue-300 font-medium">Views:</span>
                            <span class="ml-2">${Number(vehicle.views).toLocaleString()}</span>
                        </div>
                    </div>
                    ${vehicle.description ? `
                        <div class="mt-3">
                            <span class="text-blue-300 font-medium">Description:</span>
                            <p class="mt-1 text-gray-300 text-sm">${vehicle.description.substring(0, 200)}${vehicle.description.length > 200 ? '...' : ''}</p>
                        </div>
                    ` : ''}
                </div>
            `;

            infoBox.classList.remove('hidden');
        }

        function clearInfoBox() {
            const infoBox = document.getElementById('info-box');
            const infoContent = document.getElementById('info-content');
            infoBox.classList.add('hidden');
            infoContent.innerHTML = '';
        }

        function displayErrorBox(title, message) {
            const infoBox = document.getElementById('info-box');
            const infoContent = document.getElementById('info-content');

            // Set to red theme for error
            infoBox.className = 'mb-4 p-4 bg-red-900 border border-red-700 rounded-lg';

            infoContent.innerHTML = `
                <div class="space-y-2">
                    <h4 class="font-semibold text-white text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        ${title}
                    </h4>
                    <p class="text-red-300 text-sm">${message}</p>
                </div>
            `;

            infoBox.classList.remove('hidden');
        }

        function refreshCsrfToken() {
            fetch('/refresh-csrf')
                .then(response => response.json())
                .then(data => {
                    // Update CSRF token in meta tag
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (csrfMeta) {
                        csrfMeta.setAttribute('content', data.token);
                    }

                    // Update CSRF token in hidden input
                    const csrfInput = document.querySelector('input[name="_token"]');
                    if (csrfInput) {
                        csrfInput.value = data.token;
                    }
                })
                .catch(error => {
                    console.error('Failed to refresh CSRF token:', error);
                });
        }

        // Initialize everything when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            const reasonDropdown = document.getElementById('reason');
            const reportSellerId = document.getElementById('seller_id');
            const reportListingId = document.getElementById('listing_id');
            const promoteListingId = document.getElementById('promote_listing_id');

            // Event listeners for conditional fields
            reasonDropdown.addEventListener('change', () => {
                toggleConditionalFields();
                clearInfoBox(); // Clear info box when reason changes
            });

            reportSellerId.addEventListener('change', () => {
                getSellerInfo(reportSellerId.value);
            });

            reportListingId.addEventListener('change', () => {
                getListingInfo(reportListingId.value);
            });

            promoteListingId.addEventListener('change', () => {
                getListingInfo(promoteListingId.value);
            });

            // Initialize conditional fields
            toggleConditionalFields();

            // Check if we should show success modal (from redirect)
            @if(session('status') === 'contact-sent')
                showSuccessModal();
            @endif

            // Handle form submission
            const form = document.querySelector('form[method="post"]');
            if (form) {
                // Check if we just returned from logout and clear form fields
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('logged_out') === 'true') {
                    // Reset specific user fields, not entire form to preserve reason selection
                    document.getElementById('user_name').value = '';
                    document.getElementById('user_email').value = '';
                    document.getElementById('user_phone').value = '';

                    // Clear conditional field values
                    const conditionalInputs = form.querySelectorAll('#conditional-fields input, #conditional-fields textarea, #conditional-fields select');
                    conditionalInputs.forEach(input => {
                        if (input.type !== 'radio' && input.type !== 'checkbox') {
                            input.value = '';
                        } else {
                            input.checked = false;
                        }
                    });

                    clearInfoBox();
                    // Remove parameter from URL
                    window.history.replaceState({}, document.title, window.location.pathname);
                }

                // Prevent form submission on Enter key and move to next field
                form.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        const activeElement = document.activeElement;

                        // If Enter is pressed in an input, textarea, or select
                        if (activeElement && (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA' || activeElement.tagName === 'SELECT')) {
                            e.preventDefault();

                            // For textarea, allow Enter to create new line, but Ctrl+Enter to move to next field
                            if (activeElement.tagName === 'TEXTAREA' && !e.ctrlKey) {
                                return; // Allow normal Enter behavior in textarea
                            }

                            // Find next focusable element
                            const focusableElements = form.querySelectorAll('input:not([disabled]), textarea:not([disabled]), select:not([disabled]), button:not([disabled])');
                            const currentIndex = Array.from(focusableElements).indexOf(activeElement);

                            if (currentIndex < focusableElements.length - 1) {
                                // Move to next field
                                focusableElements[currentIndex + 1].focus();
                            } else {
                                // If at last field, focus submit button
                                const submitButton = form.querySelector('button[type="submit"]');
                                if (submitButton) {
                                    submitButton.focus();
                                }
                            }
                        }
                    }
                });

                // Handle form submission
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalText = submitButton.textContent;

                    // Disable button and show loading
                    submitButton.disabled = true;
                    submitButton.textContent = 'Sending...';

                    // Create FormData
                    const formData = new FormData(form);

                    // Debug: Log form data
                    for (let [key, value] of formData.entries()) {
                        console.log(`${key}: ${value}`);
                    }

                    // Submit with fetch
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                console.error('Validation errors:', err);
                                throw err;
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Reset form
                            form.reset();
                            toggleConditionalFields();
                            clearInfoBox();
                            // Show success modal
                            showSuccessModal();
                        } else {
                            // Handle validation errors or session expiration
                            console.error('Form submission failed:', data.errors || data);

                            if (data.message && data.message.includes('Session expired')) {
                                refreshCsrfToken();
                                alert('Session expired. The page will be refreshed to continue.');
                                setTimeout(() => window.location.reload(), 1000);
                            } else {
                                alert('There was an error submitting form. Please try again.');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // Check if it's a 419 Page Expired error
                        if (error.message && error.message.includes('Session expired')) {
                            refreshCsrfToken();
                            alert('Session expired. The page will be refreshed to continue.');
                            setTimeout(() => window.location.reload(), 1000);
                            return;
                        }

                        // Fallback to regular form submission
                        form.submit();
                    })
                    .finally(() => {
                        // Re-enable button and restore text
                        submitButton.disabled = false;
                        submitButton.textContent = originalText;
                    });
                });
            }
        });
    </script>
</x-app-layout>
