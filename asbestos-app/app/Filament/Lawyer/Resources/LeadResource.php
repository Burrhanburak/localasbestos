<?php

namespace App\Filament\Lawyer\Resources;

use App\Filament\Lawyer\Resources\LeadResource\Pages;
use App\Models\Lead;
use App\Models\LeadPurchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Available Leads';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        $lawyer = Auth::guard('lawyer')->user();
        $subscription = $lawyer?->subscription;
        $accessibleCities = $subscription ? $subscription->allowed_cities : [];

        return parent::getEloquentQuery()
            ->whereIn('city', $accessibleCities)
            ->latest();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->disabled(),
                Forms\Components\TextInput::make('email')
                    ->disabled(),
                Forms\Components\TextInput::make('phone')
                    ->disabled(),
                Forms\Components\TextInput::make('city')
                    ->disabled(),
                Forms\Components\TextInput::make('state')
                    ->disabled(),
                Forms\Components\Textarea::make('message')
                    ->disabled()
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        $lawyer = Auth::guard('lawyer')->user();

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->formatStateUsing(function ($state, Lead $record) use ($lawyer) {
                        if (!$lawyer->hasPurchasedLead($record)) {
                            return substr($state, 0, 1) . str_repeat('*', strlen($state) - 1);
                        }
                        return $state;
                    })
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('email')
                    ->formatStateUsing(function ($state, Lead $record) use ($lawyer) {
                        if (!$lawyer->hasPurchasedLead($record)) {
                            $parts = explode('@', $state);
                            return substr($parts[0], 0, 3) . '***@' . $parts[1];
                        }
                        return $state;
                    })
                    ->copyable(function (Lead $record) use ($lawyer) {
                        return $lawyer->hasPurchasedLead($record);
                    }),
                    
                Tables\Columns\TextColumn::make('phone')
                    ->formatStateUsing(function ($state, Lead $record) use ($lawyer) {
                        if (!$lawyer->hasPurchasedLead($record)) {
                            return '***-***-' . substr($state, -4);
                        }
                        return $state;
                    })
                    ->copyable(function (Lead $record) use ($lawyer) {
                        return $lawyer->hasPurchasedLead($record);
                    }),
                    
                Tables\Columns\TextColumn::make('state')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('city')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('badge_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'basic' => '⚪ Basic',
                        'pre_qualified' => '🟡 Pre-qualified',
                        'high_intent' => '🔴 High-Intent',
                        'exclusive' => '🟢 Exclusive',
                        default => '⚪ Basic',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pre_qualified' => 'warning',
                        'high_intent' => 'danger',
                        'exclusive' => 'success',
                        default => 'gray',
                    })
                    ->sortable()
                    ->description(fn (string $state): string => match ($state) {
                        'basic' => 'Standard lead',
                        'pre_qualified' => 'Pre-screened (+30%)',
                        'high_intent' => 'Urgent help requested (+50%)',
                        'exclusive' => 'Exclusive to one attorney (+100%)',
                        default => 'Standard lead',
                    }),
                    
                Tables\Columns\IconColumn::make('high_intent')
                    ->boolean()
                    ->label('High Intent'),
                    
                Tables\Columns\IconColumn::make('urgent_help_requested')
                    ->boolean()
                    ->label('🚨 Urgent Help')
                    ->tooltip('User checked "I need urgent help" option'),
                    
                Tables\Columns\TextColumn::make('guide_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'asbestos_exposure' => 'danger',
                        'mesothelioma' => 'warning',
                        'legal_guide' => 'info',
                        'compensation' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('purchased')
                    ->label('Purchased')
                    ->boolean()
                    ->getStateUsing(function (Lead $record) use ($lawyer) {
                        return $lawyer->hasPurchasedLead($record);
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('gray'),
                    
                Tables\Columns\TextColumn::make('calculated_price')
                    ->label('Price')
                    ->money('USD')
                    ->getStateUsing(function (Lead $record): float {
                        return $record->getCalculatedPrice();
                    })
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('city'),
                Tables\Filters\SelectFilter::make('badge_type')
                    ->options([
                        'basic' => '⚪ Basic - Standard lead',
                        'pre_qualified' => '🟡 Pre-qualified - Pre-screened (+30%)',
                        'high_intent' => '🔴 High-Intent - Urgent help requested (+50%)',
                        'exclusive' => '🟢 Exclusive - Exclusive to one attorney (+100%)',
                    ])
                    ->multiple()
                    ->searchable(),
                Tables\Filters\TernaryFilter::make('high_intent')
                    ->label('High Intent'),
                Tables\Filters\SelectFilter::make('guide_type')
                    ->options([
                        'asbestos_exposure' => 'Asbestos Exposure',
                        'mesothelioma' => 'Mesothelioma',
                        'legal_guide' => 'Legal Guide',
                        'compensation' => 'Compensation',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('source')
                    ->options([
                        'website' => 'Website',
                        'google' => 'Google Search',
                        'facebook' => 'Facebook',
                        'referral' => 'Referral',
                        'direct' => 'Direct',
                        'other' => 'Other',
                    ]),
                Tables\Filters\Filter::make('purchased')
                    ->query(function (Builder $query) use ($lawyer) {
                        $purchasedLeadIds = LeadPurchase::where('lawyer_id', $lawyer->id)
                            ->where('payment_status', 'completed')
                            ->pluck('lead_id');
                        return $query->whereIn('id', $purchasedLeadIds);
                    })
                    ->label('My Purchased Leads'),
            ])
            ->actions([
                Tables\Actions\Action::make('purchase')
                    ->label('Purchase')
                    ->icon('heroicon-m-shopping-cart')
                    ->color('success')
                    ->visible(function (Lead $record) use ($lawyer) {
                        return !$lawyer->hasPurchasedLead($record);
                    })
                    ->action(function (Lead $record) use ($lawyer) {
                        // Check if already purchased
                        $existingPurchase = LeadPurchase::where('lawyer_id', $lawyer->id)
                            ->where('lead_id', $record->id)
                            ->first();
                            
                        if ($existingPurchase) {
                            // Redirect to existing purchase
                            return redirect()->route('filament.lawyer.pages.payment-page', ['purchase' => $existingPurchase->id]);
                        }
                        
                        // TODO: Integrate with Stripe for real payment
                        // For now, create pending purchase
                        $purchase = LeadPurchase::create([
                            'lawyer_id' => $lawyer->id,
                            'lead_id' => $record->id,
                            'purchase_price' => $record->getCalculatedPrice(),
                            'payment_status' => 'pending', // Changed to pending
                            'purchased_at' => now(),
                        ]);
                        
                        // Simulate Stripe redirect
                        session()->flash('pending_purchase_id', $purchase->id);
                        session()->flash('stripe_payment_required', true);
                        
                        return redirect()->route('filament.lawyer.pages.payment-page', ['purchase' => $purchase->id]);
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Purchase Lead')
                    ->modalDescription(function (Lead $record) {
                        return "Purchase this lead for \$" . number_format($record->getCalculatedPrice(), 0) . "?";
                    }),
                    
                Tables\Actions\ViewAction::make()
                    ->visible(function (Lead $record) use ($lawyer) {
                        return $lawyer->hasPurchasedLead($record);
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'view' => Pages\ViewLead::route('/{record}'),
        ];
    }
}