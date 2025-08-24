<?php

namespace App\Filament\Lawyer\Resources\LeadResource\Pages;

use App\Filament\Lawyer\Resources\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    public function mount(): void
    {
        parent::mount();
        
        // Check if we should show upgrade modal
        if (session()->has('show_upgrade_modal')) {
            $this->dispatch('open-upgrade-modal');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upgrade')
                ->label('Upgrade Subscription')
                ->icon('heroicon-m-arrow-up')
                ->color('success')
                ->url(route('filament.lawyer.pages.subscription-page')),
        ];
    }

    public function purchaseLeadAction(): Action
    {
        return Action::make('purchaseLead')
            ->label('Purchase This Lead')
            ->modalHeading('Purchase Lead Access')
            ->modalDescription(function () {
                $leadId = session('blocked_lead_id');
                if ($leadId) {
                    $lead = Lead::find($leadId);
                    return "Purchase access to this lead for \${$lead->lead_price}? You'll get full contact details and case information.";
                }
                return 'Purchase lead access to view full details.';
            })
            ->modalSubmitActionLabel('Purchase Now')
            ->action(function () {
                $lawyer = Auth::guard('lawyer')->user();
                $leadId = session('blocked_lead_id');
                
                if ($leadId && $lawyer) {
                    $lead = Lead::find($leadId);
                    
                    \App\Models\LeadPurchase::create([
                        'lawyer_id' => $lawyer->id,
                        'lead_id' => $lead->id,
                        'purchase_price' => $lead->lead_price,
                        'payment_status' => 'completed',
                        'purchased_at' => now(),
                    ]);
                    
                    $lead->increment('purchase_count');
                    
                    session()->forget(['show_upgrade_modal', 'blocked_lead_id']);
                    
                    return redirect()->route('filament.lawyer.resources.leads.view', $lead);
                }
            })
            ->color('success')
            ->icon('heroicon-m-shopping-cart');
    }
}