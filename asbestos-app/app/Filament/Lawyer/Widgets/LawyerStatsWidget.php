<?php

namespace App\Filament\Lawyer\Widgets;

use App\Models\Lead;
use App\Models\LeadPurchase;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class LawyerStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $lawyer = Auth::guard('lawyer')->user();
        
        if (!$lawyer) {
            return [];
        }

        // Get lawyer's accessible cities based on subscription
        $subscription = $lawyer->subscription;
        $accessibleCities = $subscription ? $subscription->allowed_cities : [];
        
        // Total leads in lawyer's cities
        $totalLeads = Lead::whereIn('city', $accessibleCities)->count();
        
        // Purchased leads by this lawyer
        $purchasedLeads = LeadPurchase::where('lawyer_id', $lawyer->id)
            ->where('payment_status', 'completed')
            ->count();
            
        // This month's new leads
        $monthlyLeads = Lead::whereIn('city', $accessibleCities)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            Stat::make('Available Leads', $totalLeads)
                ->description('Total leads in your accessible cities')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('Purchased Leads', $purchasedLeads)
                ->description('Leads you have purchased')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),
                
            Stat::make('This Month', $monthlyLeads)
                ->description('New leads this month')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),
                
            Stat::make('Subscription', $subscription ? ucfirst($subscription->plan_type) : 'Free')
                ->description($subscription && $subscription->hasActiveSubscription() ? 'Active' : 'Inactive')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color($subscription && $subscription->hasActiveSubscription() ? 'success' : 'danger'),
        ];
    }
}