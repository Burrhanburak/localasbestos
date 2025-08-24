<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'lawyer_id',
        'plan_type',
        'monthly_price',
        'yearly_price',
        'allowed_cities',
        'lead_limit',
        'is_active',
        'starts_at',
        'ends_at',
        'stripe_subscription_id',
        'stripe_customer_id',
        'stripe_product_id',
        'billing_cycle',
        'features',
    ];

    protected $casts = [
        'allowed_cities' => 'array',
        'features' => 'array',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'monthly_price' => 'decimal:2',
        'yearly_price' => 'decimal:2',
    ];

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(Lawyer::class);
    }

    public function canAccessCity(string $cityName): bool
    {
        if ($this->plan_type === 'unlimited') {
            return true;
        }

        if ($this->plan_type === 'free') {
            return false;
        }

        return in_array($cityName, $this->allowed_cities ?? []);
    }

    public function hasActiveSubscription(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public static function getStripeProductMapping(): array
    {
        return [
            // Basic/Free Plan (no stripe product - free tier)
            'basic_free' => [
                'stripe_product_id' => null,
                'plan_type' => 'basic',
                'billing_cycle' => 'free',
                'price' => 0.00,
                'features' => ['public_profile', '5_lead_previews', 'email_support_72h'],
                'description' => 'New solo attorneys / Trial'
            ],
            
            // Main Subscription Plans
            'starter_monthly' => [
                'stripe_product_id' => 'prod_SogM1lrtxua6We',
                'stripe_price_id' => 'price_1Rt2zk4EYHk1BwVxr3RjZ9B0',
                'plan_type' => 'starter',
                'billing_cycle' => 'monthly',
                'price' => 500.00,
                'features' => ['featured_listing_1_city', 'basic_analytics', '20_lead_previews', 'email_support_48h', 'onboarding_session'],
                'description' => 'Solo lawyers / Small practices - Featured listing on one city page- Basic analytics dashboard (visits, clicks)- 20 qualified lead previews per month- Email support within 48 hours- First-month free onboarding session'
            ],
            'starter_yearly' => [
                'stripe_product_id' => 'prod_SogN9O1Rpu7NCN',
                'stripe_price_id' => 'price_1Rt3134EYHk1BwVx1FiMbUhf',
                'plan_type' => 'starter',
                'billing_cycle' => 'yearly',
                'price' => 5000.00,
                'features' => ['featured_listing_1_city', 'basic_analytics', '20_lead_previews', 'email_support_48h', 'onboarding_session'],
                'description' => 'Solo lawyers / Small practices - Featured listing on one city page- Basic analytics dashboard (visits, clicks)- 20 qualified lead previews per month- Email support within 48 hours- First-month free onboarding session'
            ],
            'professional_monthly' => [
                'stripe_product_id' => 'prod_SogOELPIve2gEJ',
                'stripe_price_id' => 'price_1Rt31U4EYHk1BwVxJaXFBbUP',
                'plan_type' => 'professional',
                'billing_cycle' => 'monthly',
                'price' => 1200.00,
                'features' => ['featured_listing_2_cities', 'advanced_analytics', '50_lead_previews', 'seo_report', 'social_media_kit', 'email_chat_support'],
                'description' => 'Small-to-mid firms expanding regionally - Featured listings in two cities- Advanced analytics (cookie tracking & source reporting)- 50 qualified lead previews per month- Monthly SEO report- Social Media Kit - Email & 24/7 chat support'
            ],
            'professional_yearly' => [
                'stripe_product_id' => 'prod_SogOemj5FztY0X',
                'stripe_price_id' => 'price_1Rt31s4EYHk1BwVx81kLt2Jd',
                'plan_type' => 'professional',
                'billing_cycle' => 'yearly',
                'price' => 12000.00,
                'features' => ['featured_listing_2_cities', 'advanced_analytics', '50_lead_previews', 'seo_report', 'social_media_kit', 'email_chat_support'],
                'description' => 'Small-to-mid firms expanding regionally - Featured listings in two cities- Advanced analytics (cookie tracking & source reporting)- 50 qualified lead previews per month- Monthly SEO report- Social Media Kit - Email & 24/7 chat support'
            ],
            'premium_monthly' => [
                'stripe_product_id' => 'prod_SogPne9tPyoppc',
                'stripe_price_id' => 'price_1Rt32H4EYHk1BwVxvhvRwwzB',
                'plan_type' => 'premium',
                'billing_cycle' => 'monthly',
                'price' => 2500.00,
                'features' => ['featured_3_cities_or_state', 'white_label_reporting', '100_lead_previews', 'ppc_management', 'reputation_manager', 'crm_integration', 'phone_chat_support'],
                'description' => 'Firms seeking regional leadership & scale Featured in three cities or entire state- White-label reporting- 100 qualified lead previews per month- Monthly PPC management- Reputation Manager (5 channels)- CRM & Email Automation integration- Phone & chat support (4-h SLA)'
            ],
            'premium_yearly' => [
                'stripe_product_id' => 'prod_SogPqrQlYZHin6',
                'stripe_price_id' => 'price_1Rt32g4EYHk1BwVxrw4w5ksq',
                'plan_type' => 'premium',
                'billing_cycle' => 'yearly',
                'price' => 25000.00,
                'features' => ['featured_3_cities_or_state', 'white_label_reporting', '100_lead_previews', 'ppc_management', 'reputation_manager', 'crm_integration', 'phone_chat_support'],
                'description' => 'Firms seeking regional leadership & scale Featured in three cities or entire state- White-label reporting- 100 qualified lead previews per month- Monthly PPC management- Reputation Manager (5 channels)- CRM & Email Automation integration- Phone & chat support (4-h SLA)'
            ],
            'enterprise_monthly' => [
                'stripe_product_id' => 'prod_SogPgjFLcEcavM',
                'stripe_price_id' => 'price_1Rt33A4EYHk1BwVx92KtUoTS',
                'plan_type' => 'enterprise',
                'billing_cycle' => 'monthly',
                'price' => 5000.00,
                'features' => ['unlimited_cities', 'radius_search', 'ai_lead_matching', 'custom_api_integrations', '24_7_priority_support'],
                'description' => 'Custom solution for multi-location firms. Includes unlimited cities, radius-based search, AI-powered lead matching & segmentation, custom API/CRM integrations, and 24/7 priority support.'
            ],
            'enterprise_yearly' => [
                'stripe_product_id' => 'prod_SogSyvA4nucYuu',
                'stripe_price_id' => 'price_1Rt35i4EYHk1BwVxMzwyhvSW',
                'plan_type' => 'enterprise',
                'billing_cycle' => 'yearly',
                'price' => 50000.00,
                'features' => ['unlimited_cities', 'radius_search', 'ai_lead_matching', 'custom_api_integrations', '24_7_priority_support'],
                'description' => 'Custom solution for multi-location firms. Includes unlimited cities, radius-based search, AI-powered lead matching & segmentation, custom API/CRM integrations, and 24/7 priority support.'
            ],
            
            // Firm Plans
            'small_firm_monthly' => [
                'stripe_product_id' => 'prod_SohXHDFpBSSl1z',
                'stripe_price_id' => 'price_1Rt48S4EYHk1BwVxGsYN5Z7h',
                'plan_type' => 'small_firm',
                'billing_cycle' => 'monthly',
                'price' => 3200.00,
                'features' => ['5_qualified_leads'],
                'description' => '5 Qualified Leads'
            ],
            'mid_size_firm_monthly' => [
                'stripe_product_id' => 'prod_SohYaetlJn7Q61',
                'stripe_price_id' => 'price_1Rt48z4EYHk1BwVxOPYkl3y6',
                'plan_type' => 'mid_size_firm',
                'billing_cycle' => 'monthly',
                'price' => 8500.00,
                'features' => ['5_exclusive_leads', 'addon_services'],
                'description' => '5 Exclusive + add-ons (≈)'
            ],
            'large_firm_monthly' => [
                'stripe_product_id' => 'prod_SohYZa5SDjcTk0',
                'stripe_price_id' => 'price_1Rt49T4EYHk1BwVxxgGRtaMT',
                'plan_type' => 'large_firm',
                'billing_cycle' => 'monthly',
                'price' => 25000.00,
                'features' => ['10_premium_exclusive_leads'],
                'description' => '10 Premium Exclusive'
            ],
            
            // Marketing Add-ons
            'market_dominator_monthly' => [
                'stripe_product_id' => 'prod_SohW4XWvJiuMVA',
                'plan_type' => 'market_dominator',
                'billing_cycle' => 'monthly',
                'price' => 8500.00,
                'features' => ['market_domination_tools'],
                'description' => 'Market Dominator tools and features'
            ],
            'revenue_maximizer_monthly' => [
                'stripe_product_id' => 'prod_SohX4XrNiYXnxZ',
                'plan_type' => 'revenue_maximizer',
                'billing_cycle' => 'monthly',
                'price' => 15000.00,
                'features' => ['premium_exclusive_leads'],
                'description' => 'Premium Exclusive Leads'
            ],
            
            // Add-on Services
            'featured_listing' => [
                'stripe_product_id' => 'prod_SogVO71EXHHHzu',
                'stripe_price_id' => 'price_1Rt38t4EYHk1BwVxx2PXjF7p',
                'plan_type' => 'addon',
                'billing_cycle' => 'monthly',
                'price' => 250.00,
                'features' => ['homepage_highlight', 'city_page_highlight'],
                'description' => 'Highlight your profile on the homepage and selected city pages.'
            ],
            'subdomain_branding' => [
                'stripe_product_id' => 'prod_SogX72RYlyBqKR',
                'stripe_price_id' => 'price_1Rt3Ae4EYHk1BwVxz34lAg3m',
                'plan_type' => 'addon',
                'billing_cycle' => 'monthly',
                'price' => 250.00,
                'features' => ['custom_subdomain', 'logo_theming', 'branded_profile'],
                'description' => 'Custom subdomain, logo, and color theming for a branded profile experience and custom page.'
            ],
            'seo_power_pack' => [
                'stripe_product_id' => 'prod_Sogbhvdhtexuw4',
                'stripe_price_id' => 'price_1Rt3Ee4EYHk1BwVxz17ul1kN',
                'plan_type' => 'addon',
                'billing_cycle' => 'monthly',
                'price' => 400.00,
                'features' => ['seo_optimization', 'brand_growth'],
                'description' => 'SEO Power Pack about grown you brand.'
            ],
        ];
    }

    public static function getLeadProductMapping(): array
    {
        return [
            'basic_lead' => [
                'stripe_product_id' => 'prod_SohTFZIV4tnY89',
                'price' => 1200.00,
                'badge_type' => 'basic',
                'description' => 'Form submitted, basic info'
            ],
            'qualified_lead' => [
                'stripe_product_id' => 'prod_SohT2XrZPvCdhj',
                'price' => 2400.00,
                'badge_type' => 'pre_qualified',
                'description' => 'Full form, in-state, contact-ready'
            ],
            'high_intent_lead' => [
                'stripe_product_id' => 'prod_SohUXZRxAdJtk1',
                'price' => 3800.00,
                'badge_type' => 'high_intent',
                'description' => 'Pre-screened, attorney consult ready'
            ],
            'exclusive_lead' => [
                'stripe_product_id' => 'prod_SohUSHjaWzibrr',
                'price' => 6500.00,
                'badge_type' => 'exclusive',
                'description' => 'Sold to only one attorney'
            ],
            'premium_exclusive' => [
                'stripe_product_id' => 'prod_SohVZOink6nKK8',
                'price' => 12000.00,
                'badge_type' => 'exclusive',
                'description' => 'High-settlement potential, urgent'
            ]
        ];
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? []);
    }

    public function canBookAppointments(): bool
    {
        return $this->hasFeature('appointment_booking');
    }

    public function getPlanDisplayName(): string
    {
        return match($this->plan_type) {
            'basic' => 'Basic (Free)',
            'starter' => 'Starter Plan',
            'professional' => 'Professional Plan', 
            'premium' => 'Premium Plan',
            'enterprise' => 'Enterprise Plan',
            'market_dominator' => 'Market Dominator',
            'revenue_maximizer' => 'Revenue Maximizer',
            'small_firm' => 'Small Firm',
            'mid_size_firm' => 'Mid-Size Firm',
            'large_firm' => 'Large Firm',
            'addon' => 'Add-on Service',
            default => 'Basic (Free)'
        };
    }
}