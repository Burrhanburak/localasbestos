<?php

namespace App\Filament\Resources\LawyerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'subscriptions';

    protected static ?string $title = 'Active Subscription Plans';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('type')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('type')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Plan Type')
                    ->badge()
                    ->colors([
                        'primary' => 'main_plan',
                        'warning' => 'firm_addon',
                        'info' => 'service_addon',
                    ])
                    ->formatStateUsing(fn (string $state) => match($state) {
                        'main_plan' => 'Main Plan',
                        'firm_addon' => 'Firm Add-on',
                        'service_addon' => 'Service Add-on',
                        default => $state
                    }),
                Tables\Columns\TextColumn::make('stripe_status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'warning' => 'incomplete',
                        'danger' => 'canceled',
                    ]),
                Tables\Columns\TextColumn::make('stripe_price')
                    ->label('Price ID')
                    ->limit(20)
                    ->tooltip(fn ($record) => $record->stripe_price),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Quantity'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Started')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ends_at')
                    ->label('Ends')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Active'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stripe_status')
                    ->options([
                        'active' => 'Active',
                        'incomplete' => 'Incomplete',
                        'canceled' => 'Canceled',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'main_plan' => 'Main Plan',
                        'firm_addon' => 'Firm Add-on',
                        'service_addon' => 'Service Add-on',
                    ]),
            ])
            ->headerActions([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}