<?php

namespace App\Filament\Lawyer\Pages;

use App\Models\Subscription;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Support\Enums\FontWeight;

class SubscriptionPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static string $view = 'filament.lawyer.pages.subscription';
    
    protected static ?string $navigationLabel = 'Subscription & Billing';
    
    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    public function mount(): void
    {
        $lawyer = Auth::guard('lawyer')->user();
        // Get main plan subscription
        $mainSubscription = $lawyer?->subscriptions()->where('type', 'main_plan')->where('stripe_status', 'active')->first();
        
        // Get all addon subscriptions  
        $addonSubscriptions = $lawyer?->subscriptions()->whereIn('type', ['firm_addon', 'service_addon'])->where('stripe_status', 'active')->get() ?? collect();
        $customSubscription = $lawyer?->subscription;
        
        // Check if user has main plan subscription
        if ($mainSubscription && $mainSubscription->active()) {
            // Get plan info from main subscription
            $planInfo = $this->getPlanInfoFromPriceId($mainSubscription->stripe_price);
            
            // Combine features from main plan and addons
            $allFeatures = $planInfo['features'] ?? [];
            $addonInfo = [];
            
            foreach ($addonSubscriptions as $addon) {
                $addonPlanInfo = $this->getPlanInfoFromPriceId($addon->stripe_price);
                $allFeatures = array_merge($allFeatures, $addonPlanInfo['features'] ?? []);
                $addonInfo[] = [
                    'type' => $addonPlanInfo['plan_type'] ?? 'unknown',
                    'price' => $addonPlanInfo['price'] ?? 0,
                    'name' => $this->getPlanDisplayName($addonPlanInfo['plan_type'] ?? 'unknown')
                ];
            }
            
            $this->data = [
                'current_plan' => $planInfo['plan_type'] ?? 'starter',
                'monthly_price' => $planInfo['price'] ?? 0.00,
                'yearly_price' => 0.00,
                'allowed_cities' => $this->getAllowedCitiesFromPlan($planInfo['plan_type'] ?? 'starter'),
                'is_active' => true,
                'ends_at' => $mainSubscription->ends_at,
                'billing_cycle' => $planInfo['billing_cycle'] ?? 'monthly',
                'features' => $allFeatures,
                'addons' => $addonInfo,
                'stripe_product_id' => $planInfo['stripe_product_id'] ?? null,
                'starts_at' => $mainSubscription->created_at,
                'lead_limit' => $this->extractLeadLimit($allFeatures),
            ];
        } elseif (!$customSubscription || $customSubscription->plan_type === 'basic') {
            $this->data = [
                'current_plan' => 'basic',
                'monthly_price' => 0.00,
                'yearly_price' => 0.00,
                'allowed_cities' => [],
                'is_active' => true, // Basic plan is always "active"
                'ends_at' => null,
                'billing_cycle' => 'free',
                'features' => ['public_profile', '5_lead_previews', 'email_support_72h'],
                'stripe_product_id' => null,
                'starts_at' => $lawyer?->created_at,
                'lead_limit' => 5, // Only 5 lead previews per month for basic
            ];
        } else {
            $this->data = [
                'current_plan' => $customSubscription->plan_type ?? 'basic',
                'monthly_price' => $customSubscription->monthly_price ?? 0.00,
                'yearly_price' => $customSubscription->yearly_price ?? 0.00,
                'allowed_cities' => $customSubscription->allowed_cities ?? [],
                'is_active' => $customSubscription->is_active ?? false,
                'ends_at' => $customSubscription->ends_at,
                'billing_cycle' => $customSubscription->billing_cycle ?? 'monthly',
                'features' => $customSubscription->features ?? [],
                'stripe_product_id' => $customSubscription->stripe_product_id,
                'starts_at' => $customSubscription->starts_at,
                'lead_limit' => $customSubscription->lead_limit,
            ];
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upgrade')
                ->label('Change Plan')
                ->icon('heroicon-m-arrow-up')
                ->color('success')
                ->action(function () {
                    // Scroll to plans section
                    $this->js('document.querySelector("#available-plans")?.scrollIntoView({behavior: "smooth"});');
                }),
                
            Action::make('billing')
                ->label('Billing Portal')
                ->icon('heroicon-m-document-text')
                ->color('gray')
->action(function () {
                    $lawyer = Auth::guard('lawyer')->user();
                    try {
                        $billingPortal = $lawyer->billingPortalUrl(
                            route('filament.lawyer.pages.subscription-page')
                        );
                        
                        // Use JavaScript to redirect in new tab
                        $this->js("window.open('$billingPortal', '_blank');");
                        
                        Notification::make()
                            ->title('Billing Portal')
                            ->body('Opening Stripe billing portal in new tab...')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Billing Portal Error')  
                            ->body('Error: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Current Plan')
                    ->description('Your current subscription details')
                    ->schema([
                        Forms\Components\Placeholder::make('plan_type')
                            ->label('Plan Type')
                            ->content(function () {
                                $plan = $this->data['current_plan'] ?? 'basic';
                                return match($plan) {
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
                                    default => 'Basic (Free)'
                                };
                            }),
                            
                        Forms\Components\Placeholder::make('monthly_price')
                            ->label('Monthly Price')
                            ->content(fn () => '$' . number_format($this->data['monthly_price'] ?? 0, 2)),
                            
                        Forms\Components\Placeholder::make('status')
                            ->label('Status')
                            ->content(fn () => $this->data['is_active'] ? 'Active' : 'Inactive'),
                            
                        Forms\Components\Placeholder::make('allowed_cities')
                            ->label('Accessible Cities')
                            ->content(function () {
                                $cities = $this->data['allowed_cities'] ?? [];
                                return empty($cities) ? 'No cities accessible' : implode(', ', $cities);
                            }),
                    ])
                    ->columns(2),
                    
                Forms\Components\Section::make('Subscription Details')
                    ->description('Detailed information about your subscription')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Placeholder::make('billing_cycle')
                                    ->label('Billing Cycle')
                                    ->content(fn () => ucfirst($this->data['billing_cycle'] ?? 'Monthly')),
                                    
                                Forms\Components\Placeholder::make('yearly_price')
                                    ->label('Yearly Price')
                                    ->content(fn () => '$' . number_format($this->data['yearly_price'] ?? 0, 2))
                                    ->visible(fn () => ($this->data['yearly_price'] ?? 0) > 0),
                                    
                                Forms\Components\Placeholder::make('lead_limit')
                                    ->label('Lead Limit')
                                    ->content(function () {
                                        $limit = $this->data['lead_limit'] ?? 0;
                                        $plan = $this->data['current_plan'] ?? 'basic';
                                        
                                        if ($plan === 'basic') {
                                            return '5 lead previews/month';
                                        }
                                        
                                        return $limit > 0 ? $limit . ' leads/month' : 'Unlimited leads';
                                    }),
                                    
                                Forms\Components\Placeholder::make('starts_at')
                                    ->label('Started At')
                                    ->content(fn () => $this->data['starts_at'] ? $this->data['starts_at']->format('M d, Y') : 'N/A'),
                                    
                                Forms\Components\Placeholder::make('ends_at')
                                    ->label('Ends At')
                                    ->content(fn () => $this->data['ends_at'] ? $this->data['ends_at']->format('M d, Y') : 'No end date')
                                    ->visible(fn () => $this->data['ends_at'] !== null),
                                    
                                Forms\Components\Placeholder::make('stripe_product_id')
                                    ->label('Stripe Product ID')
                                    ->content(fn () => $this->data['stripe_product_id'] ?? 'N/A')
                                    ->visible(fn () => !empty($this->data['stripe_product_id'])),
                            ]),
                    ]),
                    
                Forms\Components\Section::make('Plan Features')
                    ->description('Features included in your current plan')
                    ->schema([
                        Forms\Components\Placeholder::make('features')
                            ->label('Available Features')
                            ->content(function () {
                                $features = $this->data['features'] ?? [];
                                if (empty($features)) {
                                    return 'No features available';
                                }
                                
                                $featureLabels = [
                                    // Basic Plan Features
                                    'public_profile' => '👤 Public Profile & City Directory Listing',
                                    '5_lead_previews' => '👀 5 Lead Previews per Month',
                                    'email_support_72h' => '📧 Email Support (72-hour response)',
                                    
                                    // Starter Plan Features
                                    'featured_listing_1_city' => '⭐ Featured Listing on One City Page',
                                    'basic_analytics' => '📊 Basic Analytics Dashboard (Visits, Clicks)',
                                    '20_lead_previews' => '👀 20 Qualified Lead Previews per Month',
                                    'email_support_48h' => '📧 Email Support within 48 Hours',
                                    'onboarding_session' => '🎯 First-Month Free Onboarding Session',
                                    
                                    // Professional Plan Features
                                    'featured_listing_2_cities' => '⭐ Featured Listings in Two Cities',
                                    'advanced_analytics' => '📈 Advanced Analytics (Cookie Tracking & Source Reporting)',
                                    '50_lead_previews' => '👀 50 Qualified Lead Previews per Month',
                                    'seo_report' => '📊 Monthly SEO Report',
                                    'social_media_kit' => '📱 Social Media Kit',
                                    'email_chat_support' => '💬 Email & 24/7 Chat Support',
                                    
                                    // Premium Plan Features
                                    'featured_3_cities_or_state' => '⭐ Featured in Three Cities or Entire State',
                                    'white_label_reporting' => '📋 White-Label Reporting',
                                    '100_lead_previews' => '👀 100 Qualified Lead Previews per Month',
                                    'ppc_management' => '💰 Monthly PPC Management',
                                    'reputation_manager' => '⭐ Reputation Manager (5 Channels)',
                                    'crm_integration' => '🔄 CRM & Email Automation Integration',
                                    'phone_chat_support' => '📞 Phone & Chat Support (4-h SLA)',
                                    
                                    // Enterprise Plan Features
                                    'unlimited_cities' => '🌍 Unlimited Cities',
                                    'radius_search' => '📍 Radius-Based Search',
                                    'ai_lead_matching' => '🤖 AI-Powered Lead Matching & Segmentation',
                                    'custom_api_integrations' => '🔧 Custom API/CRM Integrations',
                                    '24_7_priority_support' => '🚀 24/7 Priority Support',
                                    
                                    // Firm Plans
                                    '5_qualified_leads' => '📋 5 Qualified Leads',
                                    '5_exclusive_leads' => '⭐ 5 Exclusive Leads',
                                    'addon_services' => '➕ Add-on Services',
                                    '10_premium_exclusive_leads' => '💎 10 Premium Exclusive Leads',
                                    
                                    // Add-on Features
                                    'homepage_highlight' => '🏠 Homepage Profile Highlight',
                                    'city_page_highlight' => '🏙️ City Page Profile Highlight',
                                    'custom_subdomain' => '🌐 Custom Subdomain',
                                    'logo_theming' => '🎨 Logo & Color Theming',
                                    'branded_profile' => '🏷️ Branded Profile Experience',
                                    'seo_optimization' => '🔍 SEO Optimization',
                                    'brand_growth' => '📈 Brand Growth Tools',
                                ];
                                
                                $displayFeatures = array_map(function ($feature) use ($featureLabels) {
                                    return $featureLabels[$feature] ?? ucwords(str_replace('_', ' ', $feature));
                                }, $features);
                                
                                return implode("\n", $displayFeatures);
                            })
                            ->extraAttributes(['style' => 'white-space: pre-line;']),
                    ]),
                    
                Forms\Components\Section::make('Available Plans')
                    ->description('Real-time Stripe pricing for all subscription plans')
                    ->id('available-plans')
                    ->schema([
                        Forms\Components\ViewField::make('stripe_plans')
                            ->view('filament.lawyer.components.stripe-subscription-plans')
                            ->viewData([
                                'plans' => Subscription::getStripeProductMapping(),
                                'currentPlan' => $this->data['current_plan'] ?? 'basic'
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getPlanInfoFromPriceId(string $priceId): array
    {
        $plans = Subscription::getStripeProductMapping();
        
        foreach ($plans as $planKey => $planData) {
            if (isset($planData['stripe_price_id']) && $planData['stripe_price_id'] === $priceId) {
                return array_merge($planData, [
                    'monthly_price' => str_contains($planData['billing_cycle'], 'monthly') ? $planData['price'] : 0,
                    'yearly_price' => str_contains($planData['billing_cycle'], 'yearly') ? $planData['price'] : 0,
                    'lead_limit' => $this->extractLeadLimit($planData['features'] ?? [])
                ]);
            }
        }
        
        // Default fallback
        return [
            'plan_type' => 'unknown',
            'billing_cycle' => 'monthly',
            'monthly_price' => 0,
            'yearly_price' => 0,
            'features' => [],
            'lead_limit' => 20
        ];
    }

    protected function extractLeadLimit(array $features): int
    {
        foreach ($features as $feature) {
            if (str_contains($feature, '_lead_previews')) {
                return (int) str_replace(['_lead_previews'], '', $feature);
            }
        }
        return 20; // Default
    }

    protected function getAllowedCitiesFromPlan(string $planType): array
    {
        return match($planType) {
            'basic' => [],
            'starter' => ['1 city'],
            'professional' => ['2 cities'], 
            'premium' => ['3 cities or entire state'],
            'enterprise' => ['Unlimited cities'],
            'small_firm', 'mid_size_firm', 'large_firm' => ['Custom coverage'],
            default => []
        };
    }

    protected function getPlanDisplayName(string $planType): string
    {
        return match($planType) {
            'basic' => 'Basic (Free)',
            'starter' => 'Starter Plan',
            'professional' => 'Professional Plan',
            'premium' => 'Premium Plan',
            'enterprise' => 'Enterprise Plan',
            'small_firm' => 'Small Firm Plan',
            'mid_size_firm' => 'Mid-Size Firm Plan',
            'large_firm' => 'Large Firm Plan',
            'featured_listing' => 'Featured Listing',
            'subdomain_branding' => 'Subdomain & Branding',
            'seo_power_pack' => 'SEO Power Pack',
            default => ucfirst(str_replace('_', ' ', $planType))
        };
    }
}