<x-filament-panels::page>
    @if($this->purchase)
        <div class="space-y-6">
            <!-- Purchase Details Card -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Purchase Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Lead Information</dt>
                        <dd class="mt-1">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <strong>Name:</strong> {{ substr($this->purchase->lead->name, 0, 1) . str_repeat('*', strlen($this->purchase->lead->name) - 1) }}<br>
                                <strong>City:</strong> {{ $this->purchase->lead->city }}<br>
                                <strong>Condition:</strong> {{ $this->purchase->lead->current_condition }}<br>
                                <strong>Exposure:</strong> {{ $this->purchase->lead->exposure_type }}
                            </div>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Details</dt>
                        <dd class="mt-1">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <strong>Amount:</strong> ${{ number_format($this->purchase->purchase_price, 2) }}<br>
                                <strong>Status:</strong> 
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($this->purchase->payment_status) }}
                                </span><br>
                                <strong>Created:</strong> {{ $this->purchase->created_at->format('M j, Y g:i A') }}
                            </div>
                        </dd>
                    </div>
                </div>
            </div>

            <!-- What You Get Card -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                <h4 class="text-lg font-medium text-blue-900 dark:text-blue-100 mb-3">What You'll Get</h4>
                <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-200">
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Full contact details (name, email, phone)
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Complete case details and medical history
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Work history and exposure details
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Direct contact buttons (call/email)
                    </li>
                </ul>
            </div>

            <!-- Secure Payment Notice -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        Your payment is processed securely through Stripe. We never store your credit card information.
                    </span>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">No pending purchase found.</p>
        </div>
    @endif
</x-filament-panels::page>