<x-filament-panels::page>
    @if($this->purchase)
        <div class="space-y-6">
            <!-- Success Message -->
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-green-900 dark:text-green-100">Payment Completed Successfully!</h3>
                        <p class="mt-2 text-sm text-green-800 dark:text-green-200">
                            Your payment of ${{ number_format($this->purchase->purchase_price, 2) }} has been processed. 
                            You now have full access to the lead details.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Lead Information -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Lead Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Contact Details</h4>
                        <div class="space-y-2 text-sm">
                            <div><strong>Name:</strong> {{ $this->purchase->lead->name }}</div>
                            <div><strong>Email:</strong> 
                                <a href="mailto:{{ $this->purchase->lead->email }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $this->purchase->lead->email }}
                                </a>
                            </div>
                            <div><strong>Phone:</strong> 
                                <a href="tel:{{ $this->purchase->lead->phone }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $this->purchase->lead->phone }}
                                </a>
                            </div>
                            <div><strong>City:</strong> {{ $this->purchase->lead->city }}, {{ $this->purchase->lead->state }}</div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Case Details</h4>
                        <div class="space-y-2 text-sm">
                            <div><strong>Diagnosis Year:</strong> {{ $this->purchase->lead->diagnosis_year ?? 'Not specified' }}</div>
                            <div><strong>Work City:</strong> {{ $this->purchase->lead->work_city ?? 'Not specified' }}</div>
                            <div><strong>Exposure Type:</strong> {{ $this->purchase->lead->exposure_type ?? 'Not specified' }}</div>
                            <div><strong>Current Condition:</strong> {{ $this->purchase->lead->current_condition ?? 'Not specified' }}</div>
                        </div>
                    </div>
                </div>
                
                @if($this->purchase->lead->message)
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Additional Information</h4>
                        <p class="text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 rounded p-3">
                            {{ $this->purchase->lead->message }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                <h4 class="text-lg font-medium text-blue-900 dark:text-blue-100 mb-3">Quick Actions</h4>
                <div class="flex flex-wrap gap-3">
                    <a href="tel:{{ $this->purchase->lead->phone }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-black  rounded-md hover:bg-green-700 text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        Call Now
                    </a>
                    
                    <a href="mailto:{{ $this->purchase->lead->email }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-black rounded-md hover:bg-blue-700 text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Send Email
                    </a>
                </div>
            </div>

            <!-- Purchase Receipt -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Purchase Receipt</h4>
                <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                    <div>Purchase ID: {{ $this->purchase->id }}</div>
                    <div>Date: {{ $this->purchase->created_at->format('M j, Y g:i A') }}</div>
                    <div>Amount: ${{ number_format($this->purchase->purchase_price, 2) }}</div>
                    <div>Status: <span class="text-green-600 font-medium">{{ ucfirst($this->purchase->payment_status) }}</span></div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Purchase not found.</p>
        </div>
    @endif
</x-filament-panels::page>