<?php

namespace App\Filament\Lawyer\Resources\LeadResource\Pages;

use App\Filament\Lawyer\Resources\LeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Auth;

class ViewLead extends ViewRecord
{
    protected static string $resource = LeadResource::class;

    public function mount(int | string $record): void
    {
        parent::mount($record);
        
        $lawyer = Auth::guard('lawyer')->user();
        $lead = $this->getRecord();
        
        // Check if lawyer has purchased this lead
        if (!$lawyer->hasPurchasedLead($lead)) {
            // Redirect to leads list with upgrade modal
            session()->flash('show_upgrade_modal', true);
            session()->flash('blocked_lead_id', $lead->id);
            redirect()->route('filament.lawyer.resources.leads.index');
            return;
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('contact')
                ->label('Contact Lead')
                ->icon('heroicon-m-phone')
                ->color('success')
                ->url(fn () => 'tel:' . $this->record->phone),
                
            Actions\Action::make('email')
                ->label('Send Email')
                ->icon('heroicon-m-envelope')
                ->color('primary')
                ->url(fn () => 'mailto:' . $this->record->email),
        ];
    }
}