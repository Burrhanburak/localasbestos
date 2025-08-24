<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @php
        $groupedPlans = collect($plans)->groupBy('plan_type');
    @endphp

    {{-- Basic/Free Plan - Only show if current plan is basic --}}
    @if($currentPlan === 'basic')
    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-2 border-gray-300 dark:border-gray-600 shadow-sm">
        <div class="text-center">
            <div class="w-16 h-16 bg-gray-200 dark:bg-gray-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                <span class="text-2xl">🆓</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                Basic (Free)
            </h3>
            <div class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                $0<span class="text-lg font-normal">/month</span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                New solo attorneys / Trial
            </p>
            
            <div class="space-y-3 mb-8 text-left">
                <div class="flex items-start text-sm">
                    <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300">
                        👤 Public profile & city directory listing
                    </span>
                </div>
                <div class="flex items-start text-sm">
                    <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300">
                        👀 5 lead previews per month
                    </span>
                </div>
                <div class="flex items-start text-sm">
                    <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300">
                        📧 Email support (72-hour response)
                    </span>
                </div>
            </div>
            
            <button class="w-full py-3 px-4 bg-gray-400 text-white rounded-lg cursor-not-allowed font-medium" disabled>
                ✓ {{ $currentPlan === 'basic' ? 'Current Plan' : 'Free Plan' }}
            </button>
        </div>
    </div>
    @endif

    {{-- Main Subscription Plans --}}
    @foreach(['starter', 'professional', 'premium', 'enterprise'] as $planType)
        @if(isset($groupedPlans[$planType]))
            @php
                $monthlyPlan = collect($groupedPlans[$planType])->where('billing_cycle', 'monthly')->first();
                $yearlyPlan = collect($groupedPlans[$planType])->where('billing_cycle', 'yearly')->first();
                $isPopular = $planType === 'premium';
            @endphp
            
            <div class="relative bg-gradient-to-br from-{{ $isPopular ? 'green-50 to-green-100 dark:from-green-800 dark:to-green-700 border-green-300 dark:border-green-600' : 'blue-50 to-blue-100 dark:from-blue-800 dark:to-blue-700 border-blue-300 dark:border-blue-600' }} rounded-xl p-6 border-2  {{ $isPopular ? 'ring-4 ring-green-500/20 transform scale-105' : '' }}">
                @if($isPopular)
                    <div class="-top-7 left-1/2 transform ">
                        <span class="bg-gradient-to-r from-green-500 to-emerald-600  px-6 py-2 rounded-full text-sm font-bold shadow-lg">
                            ⭐ Most Popular
                        </span>
                    </div>
                @endif
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-{{ $isPopular ? 'green-200 dark:bg-green-600' : 'blue-200 dark:bg-blue-600' }} rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">
                            @switch($planType)
                                @case('starter')
                                    🚀
                                    @break
                                @case('professional')
                                    💼
                                    @break
                                @case('premium')
                                    ⭐
                                    @break
                                @case('enterprise')
                                    🏢
                                    @break
                            @endswitch
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        {{ ucfirst($planType) }} Plan
                    </h3>
                    
                    @if($monthlyPlan && $yearlyPlan)
                        <div class="flex justify-center mb-4">
                            <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-1 flex">
                                <button class="px-3 py-1 rounded text-sm plan-toggle" data-plan="{{ $planType }}" data-cycle="monthly">
                                    Monthly
                                </button>
                                <button class="px-3 py-1 rounded text-sm plan-toggle" data-plan="{{ $planType }}" data-cycle="yearly">
                                    Yearly
                                </button>
                            </div>
                        </div>
                    @endif
                    
                    <div class="price-display" data-plan="{{ $planType }}">
                        @if($monthlyPlan)
                            <div class="monthly-price">
                                <div class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                    ${{ number_format($monthlyPlan['price'], 0) }}
                                    <span class="text-lg font-normal">/month</span>
                                </div>
                            </div>
                        @endif
                        
                        @if($yearlyPlan)
                            <div class="yearly-price hidden">
                                <div class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                    ${{ number_format($yearlyPlan['price'], 0) }}
                                    <span class="text-lg font-normal">/year</span>
                                </div>
                                @if($monthlyPlan)
                                    @php
                                        $monthlySaving = ($monthlyPlan['price'] * 12) - $yearlyPlan['price'];
                                        $percentSaving = round(($monthlySaving / ($monthlyPlan['price'] * 12)) * 100);
                                    @endphp
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                        Save {{ $percentSaving }}% (${number_format($monthlySaving, 0)}/year)
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                    
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                        @switch($planType)
                            @case('starter')
                                Solo lawyers / Small practices
                                @break
                            @case('professional')
                                Small-to-mid firms expanding regionally
                                @break
                            @case('premium')
                                Firms seeking regional leadership & scale
                                @break
                            @case('enterprise')
                                Custom solution for multi-location firms
                                @break
                        @endswitch
                    </p>
                    
                    <div class="space-y-3 mb-8 text-left">
                        @foreach($monthlyPlan['features'] ?? [] as $feature)
                            <div class="flex items-start text-sm">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300 ">
                                    @switch($feature)
                                        @case('featured_listing_1_city')
                                            ⭐ Featured listing on one city page
                                            @break
                                        @case('basic_analytics')
                                            📊 Basic analytics dashboard (visits, clicks)
                                            @break
                                        @case('20_lead_previews')
                                            👀 20 qualified lead previews per month
                                            @break
                                        @case('email_support_48h')
                                            📧 Email support within 48 hours
                                            @break
                                        @case('onboarding_session')
                                            🎯 First-month free onboarding session
                                            @break
                                        @case('featured_listing_2_cities')
                                            ⭐ Featured listings in two cities
                                            @break
                                        @case('advanced_analytics')
                                            📈 Advanced analytics (cookie tracking & source reporting)
                                            @break
                                        @case('50_lead_previews')
                                            👀 50 qualified lead previews per month
                                            @break
                                        @case('seo_report')
                                            📊 Monthly SEO report
                                            @break
                                        @case('social_media_kit')
                                            📱 Social Media Kit
                                            @break
                                        @case('email_chat_support')
                                            💬 Email & 24/7 chat support
                                            @break
                                        @case('featured_3_cities_or_state')
                                            ⭐ Featured in three cities or entire state
                                            @break
                                        @case('white_label_reporting')
                                            📋 White-label reporting
                                            @break
                                        @case('5_lead_previews')
                                            👀 5 lead previews per month
                                            @break
                                        @case('100_lead_previews')
                                            👀 100 qualified lead previews per month
                                            @break
                                        @case('ppc_management')
                                            💰 Monthly PPC management
                                            @break
                                        @case('reputation_manager')
                                            ⭐ Reputation Manager (5 channels)
                                            @break
                                        @case('crm_integration')
                                            🔄 CRM & Email Automation integration
                                            @break
                                        @case('phone_chat_support')
                                            📞 Phone & chat support (4-h SLA)
                                            @break
                                        @case('unlimited_cities')
                                            🌍 Unlimited cities
                                            @break
                                        @case('radius_search')
                                            📍 Radius-based search
                                            @break
                                        @case('ai_lead_matching')
                                            🤖 AI-powered lead matching & segmentation
                                            @break
                                        @case('custom_api_integrations')
                                            🔧 Custom API/CRM integrations
                                            @break
                                        @case('24_7_priority_support')
                                            🚀 24/7 priority support
                                            @break
                                        @default
                                            {{ ucwords(str_replace('_', ' ', $feature)) }}
                                    @endswitch
                                </span>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="space-y-2 mt-4">
                        @if($monthlyPlan)
                            @if($currentPlan === $planType)
                                <button class="w-full py-4 px-6 bg-gray-400 text-white rounded-lg cursor-not-allowed font-medium" disabled>
                                    ✓ Current Plan
                                </button>
                            @else
                                <button 
                                    class="w-full py-4 px-6 {{ $isPopular ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700' }} text-black border border-gray-300 rounded-lg font-medium transition-colors upgrade-btn monthly-btn"
                                    data-stripe-id="{{ $monthlyPlan['stripe_price_id'] }}"
                                    data-plan="{{ $planType }}"
                                    data-cycle="monthly"
                                    data-price="{{ $monthlyPlan['price'] }}"
                                >
                                    Choose {{ ucfirst($planType) }}
                                </button>
                            @endif
                        @endif
                        
                        @if($yearlyPlan)
                            <button 
                                class="w-full py-3 px-4 {{ $isPopular ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700' }} text-black border rounded-lg font-medium transition-colors upgrade-btn yearly-btn hidden"
                                data-stripe-id="{{ $yearlyPlan['stripe_price_id'] }}"
                                data-plan="{{ $planType }}"
                                data-cycle="yearly" 
                                data-price="{{ $yearlyPlan['price'] }}"
                            >
                                Choose {{ ucfirst($planType) }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>

{{-- Firm & Marketing Plans Section --}}
<div class="mt-12 mb-12 py-12">
    <h2 class="text-2xl my-6 p-2 font-bold text-gray-900 dark:text-gray-100 text-center mb-8">
        🏢 Firm Plans
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-6">
        {{-- Firm Plans --}}
        @foreach(['small_firm', 'mid_size_firm', 'large_firm'] as $planType)
            @if(isset($groupedPlans[$planType]))
                @php 
                    $planData = collect($groupedPlans[$planType])->first(); 
                    $planTitles = [
                        'small_firm' => 'Small Firm Plan',
                        'mid_size_firm' => 'Mid-Size Firm Plan',
                        'large_firm' => 'Large Firm Plan'
                    ];
                    $planIcons = [
                        'small_firm' => '🏪',
                        'mid_size_firm' => '🏬',
                        'large_firm' => '🏢'
                    ];
                @endphp
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-800 dark:to-purple-700 rounded-xl p-6 border-2 border-purple-300 dark:border-purple-600 ">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-200 dark:bg-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl">{{ $planIcons[$planType] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                            {{ $planTitles[$planType] }}
                        </h3>
                        <div class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">
                            ${{ number_format($planData['price'], 0) }}
                            <span class="text-lg font-normal">/month</span>
                        </div>
                        <p class="text-sm text-purple-600 p-2 dark:text-purple-400 mb-6">
                            {{ $planData['description'] }}
                        </p>
                        
                       
                        
                        <button 
                            class="w-full py-3 px-4  bg-purple-600 hover:bg-purple-700 text-black rounded-lg border font-medium transition-colors upgrade-btn"
                            data-stripe-id="{{ $planData['stripe_price_id'] }}"
                            data-plan="{{ $planType }}"
                            data-price="{{ $planData['price'] }}"
                        >
                            Contact Sales
                        </button>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>


{{-- Add-on Services --}}
<div class="mt-12">
    <h2 class="text-2xl p-2 font-bold text-gray-900 dark:text-gray-100 text-center mb-8">
        ⚡ Add-on Services
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach(['featured_listing', 'subdomain_branding', 'seo_power_pack'] as $addonKey)
            @php
                $planData = $plans[$addonKey] ?? null;
                
                if (!$planData) continue;
                
                $addonTitles = [
                    'featured_listing' => '⭐ Featured Listing',
                    'subdomain_branding' => '🌐 Subdomain & Branding', 
                    'seo_power_pack' => '🔍 SEO Power Pack'
                ];
      
                $addonIcons = [
                    'featured_listing' => '⭐',
                    'subdomain_branding' => '🌐',
                    'seo_power_pack' => '🔍'
                ];
            @endphp
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-800 dark:to-indigo-700 rounded-xl p-6 border-2 border-indigo-300 dark:border-indigo-600 shadow-lg">
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-200 dark:bg-indigo-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">{{ $addonIcons[$addonKey] }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        {{ $addonTitles[$addonKey] }}
                    </h3>
                    <div class="text-4xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">
                        ${{ number_format($planData['price'], 0) }}
                        <span class="text-lg font-normal">/month</span>
                    </div>
                   
                    
                    <div class="space-y-3 mb-8 text-left">
                        @foreach($planData['features'] as $feature)
                            <div class="flex items-start text-sm">
                                <svg class="w-5 h-5 text-indigo-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-gray-700  dark:text-gray-300">
                                    @switch($feature)
                                        @case('homepage_highlight')
                                            🏠 Homepage Profile Highlight
                                            @break
                                        @case('city_page_highlight')
                                            🏙️ City Page Profile Highlight
                                            @break
                                        @case('custom_subdomain')
                                            🌐 Custom Subdomain (yourname.asbestos-app.com)
                                            @break
                                        @case('logo_theming')
                                            🎨 Logo & Color Theming
                                            @break
                                        @case('branded_profile')
                                            🏷️ Fully Branded Profile Experience
                                            @break
                                        @case('seo_optimization')
                                            🔍 Advanced SEO Optimization
                                            @break
                                        @case('brand_growth')
                                            📈 Brand Growth & Marketing Tools
                                            @break
                                        @default
                                            {{ ucwords(str_replace('_', ' ', $feature)) }}
                                    @endswitch
                                </span>
                            </div>
                        @endforeach
                    </div>
                    
                    <button 
                        class="w-full mt-2 py-3 px-4 bg-indigo-600 text-black hover:bg-indigo-700 border rounded-lg font-medium transition-colors upgrade-btn"
                        data-stripe-id="{{ $planData['stripe_price_id'] }}"
                        data-plan="{{ $addonKey }}"
                        data-price="{{ $planData['price'] }}"
                    >
                        Add to Plan
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Plan toggle functionality
    document.querySelectorAll('.plan-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const planType = this.getAttribute('data-plan');
            const cycle = this.getAttribute('data-cycle');
            
            // Update toggle buttons
            const toggleGroup = this.parentElement;
            toggleGroup.querySelectorAll('.plan-toggle').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-black');
                btn.classList.add('text-gray-600');
            });
            this.classList.add('bg-blue-600', 'text-black');
            this.classList.remove('text-gray-600');
            
            // Update price display
            const priceDisplay = document.querySelector(`.price-display[data-plan="${planType}"]`);
            priceDisplay.querySelectorAll('.monthly-price, .yearly-price').forEach(el => {
                el.classList.add('hidden');
            });
            priceDisplay.querySelector(`.${cycle}-price`).classList.remove('hidden');
            
            // Update buttons
            const card = priceDisplay.closest('.relative');
            card.querySelectorAll('.upgrade-btn').forEach(btn => {
                btn.classList.add('hidden');
            });
            card.querySelector(`.${cycle}-btn`).classList.remove('hidden');
        });
    });
    
    // Initialize with monthly selected
    document.querySelectorAll('.plan-toggle[data-cycle="monthly"]').forEach(btn => {
        btn.click();
    });
    
    // Helper function for authenticated API requests
    function makeAuthenticatedRequest(url, data, method = 'POST') {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        return fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify(data)
        });
    }
    
    // Show loading state
    function setButtonLoading(button, loading = true) {
        if (loading) {
            button.disabled = true;
            button.innerHTML = '⏳ Processing...';
        } else {
            button.disabled = false;
            button.innerHTML = button.getAttribute('data-original-text');
        }
    }
    
    // Upgrade button functionality
    document.querySelectorAll('.upgrade-btn').forEach(button => {
        // Store original button text
        button.setAttribute('data-original-text', button.innerHTML);
        
        button.addEventListener('click', async function() {
            const stripeId = this.getAttribute('data-stripe-id');
            const planType = this.getAttribute('data-plan');
            const price = this.getAttribute('data-price');
            const cycle = this.getAttribute('data-cycle') || 'monthly';
            
            
            // Set loading state
            setButtonLoading(this, true);
            
            try {
                const response = await makeAuthenticatedRequest('/api/subscription/checkout', {
                    stripe_price_id: stripeId,
                    plan_type: planType
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    // Redirect to Stripe checkout
                    console.log('Redirecting to Stripe checkout:', result.checkout_url);
                    window.location.href = result.checkout_url;
                } else {
                    // Handle error
                    console.error('Checkout failed:', result);
                    alert('Error: ' + (result.message || result.error || 'Checkout failed'));
                    setButtonLoading(this, false);
                }
            } catch (error) {
                console.error('Network error:', error);
                alert('Network error occurred. Please try again.');
                setButtonLoading(this, false);
            }
        });
    });
});
</script>