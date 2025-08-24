<?php

namespace App\Filament\Lawyer\Pages;

use App\Models\LeadPurchase;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class PaymentSuccessPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static string $view = 'filament.lawyer.pages.payment-success';
    
    protected static ?string $navigationLabel = 'Payment Success';
    
    protected static bool $shouldRegisterNavigation = false;

    public ?LeadPurchase $purchase = null;

    public function mount(): void
    {
        $purchaseId = request('purchase');
        
        if ($purchaseId) {
            $this->purchase = LeadPurchase::where('id', $purchaseId)
                ->where('lawyer_id', Auth::guard('lawyer')->id())
                ->first();
        }
        
        if (!$this->purchase) {
            redirect()->route('filament.lawyer.resources.leads.index');
            return;
        }
        
        // Payment completion will be handled by Stripe webhook
        // We only display this page if the user was redirected from Stripe success
    }

    public function getHeading(): string
    {
        return 'Payment Successful!';
    }
    
    public function getSubheading(): string
    {
        return 'Your payment has been processed and you now have access to the lead details.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewLead')
                ->label('View Lead Details')
                ->icon('heroicon-m-eye')
                ->color('success')
                ->url(route('filament.lawyer.resources.leads.view', $this->purchase->lead))
                ->visible(fn () => $this->purchase !== null),
                
            Action::make('backToLeads')
                ->label('Back to Leads')
                ->icon('heroicon-m-arrow-left')
                ->color('gray')
                ->url(route('filament.lawyer.resources.leads.index')),
        ];
    }
}