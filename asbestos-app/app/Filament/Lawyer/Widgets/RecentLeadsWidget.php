<?php

namespace App\Filament\Lawyer\Widgets;

use App\Models\Lead;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class RecentLeadsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Recent Leads in Your Cities';

    public function table(Table $table): Table
    {
        $lawyer = Auth::guard('lawyer')->user();
        $subscription = $lawyer?->subscription;
        $accessibleCities = $subscription ? $subscription->allowed_cities : [];

        return $table
            ->query(
                Lead::whereIn('city', $accessibleCities)
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->formatStateUsing(function ($state, Lead $record) use ($lawyer) {
                        // Show blurred name if not purchased
                        if (!$lawyer->hasPurchasedLead($record)) {
                            return substr($state, 0, 1) . str_repeat('*', strlen($state) - 1);
                        }
                        return $state;
                    }),
                    
                Tables\Columns\TextColumn::make('email')
                    ->formatStateUsing(function ($state, Lead $record) use ($lawyer) {
                        if (!$lawyer->hasPurchasedLead($record)) {
                            $parts = explode('@', $state);
                            return substr($parts[0], 0, 3) . '***@' . $parts[1];
                        }
                        return $state;
                    }),
                    
                Tables\Columns\TextColumn::make('city')
                    ->badge()
                    ->color('primary'),
                    
                Tables\Columns\TextColumn::make('diagnosis_year')
                    ->label('Diagnosis Year'),
                    
                Tables\Columns\TextColumn::make('exposure_type')
                    ->label('Exposure Type')
                    ->limit(30),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('purchase')
                    ->label('Purchase Lead')
                    ->icon('heroicon-m-shopping-cart')
                    ->color('success')
                    ->visible(function (Lead $record) use ($lawyer) {
                        return !$lawyer->hasPurchasedLead($record);
                    })
                    ->action(function (Lead $record) use ($lawyer) {
                        // Create pending purchase - payment required
                        $purchase = \App\Models\LeadPurchase::create([
                            'lawyer_id' => $lawyer->id,
                            'lead_id' => $record->id,
                            'purchase_price' => $record->lead_price,
                            'payment_status' => 'pending',
                            'purchased_at' => now(),
                        ]);
                        
                        session()->flash('pending_purchase_id', $purchase->id);
                        session()->flash('stripe_payment_required', true);
                        
                        return redirect()->route('filament.lawyer.pages.payment-page', ['purchase' => $purchase->id]);
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Purchase Lead')
                    ->modalDescription(function (Lead $record) {
                        return "Purchase lead for \${$record->lead_price}?";
                    }),
                    
                Tables\Actions\Action::make('view')
                    ->label('View Details')
                    ->icon('heroicon-m-eye')
                    ->color('primary')
                    ->visible(function (Lead $record) use ($lawyer) {
                        return $lawyer->hasPurchasedLead($record);
                    })
                    ->url(function (Lead $record) {
                        return route('filament.lawyer.resources.leads.view', $record);
                    }),
            ])
            ->emptyStateHeading('No leads available')
            ->emptyStateDescription('There are no leads in your accessible cities yet.');
    }
}