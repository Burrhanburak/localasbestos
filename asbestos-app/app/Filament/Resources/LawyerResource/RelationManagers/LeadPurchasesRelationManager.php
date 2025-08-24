<?php

namespace App\Filament\Resources\LawyerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LeadPurchasesRelationManager extends RelationManager
{
    protected static string $relationship = 'leadPurchases';

    protected static ?string $title = 'Lead Purchases';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('lead.city')
                    ->label('Lead City')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('lead.first_name')
                    ->label('Lead Name')
                    ->formatStateUsing(fn ($record) => 
                        $record->lead ? 
                        $record->lead->first_name . ' ' . $record->lead->last_name : 
                        'N/A'
                    )
                    ->searchable(),
                Tables\Columns\TextColumn::make('lead.email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('lead.phone')
                    ->label('Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Price Paid')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Payment Status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'failed',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Purchase Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                    ]),
            ])
            ->headerActions([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('view_lead_details')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Lead Purchase Details')
                    ->modalContent(function ($record) {
                        $lead = $record->lead;
                        if (!$lead) {
                            return new \Illuminate\Support\HtmlString('<p>Lead data not available</p>');
                        }
                        
                        $statusColor = match($record->payment_status) {
                            'completed' => 'bg-green-100 text-green-800',
                            'pending' => 'bg-yellow-100 text-yellow-800', 
                            default => 'bg-red-100 text-red-800'
                        };
                        
                        return new \Illuminate\Support\HtmlString("
                            <div class='space-y-4'>
                                <div><strong>Name:</strong> {$lead->first_name} {$lead->last_name}</div>
                                <div><strong>Email:</strong> {$lead->email}</div>
                                <div><strong>Phone:</strong> {$lead->phone}</div>
                                <div><strong>City:</strong> {$lead->city}</div>
                                <div><strong>State:</strong> {$lead->state}</div>
                                <div><strong>Purchase Price:</strong> $" . number_format($record->purchase_price, 2) . "</div>
                                <div><strong>Payment Status:</strong> <span class='px-2 py-1 rounded text-sm {$statusColor}'>{$record->payment_status}</span></div>
                                <div><strong>Purchase Date:</strong> {$record->created_at->format('M d, Y H:i')}</div>
                            </div>
                        ");
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}