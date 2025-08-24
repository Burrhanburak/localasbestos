<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadPurchaseResource\Pages;
use App\Filament\Resources\LeadPurchaseResource\RelationManagers;
use App\Models\LeadPurchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeadPurchaseResource extends Resource
{
    protected static ?string $model = LeadPurchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    
    protected static ?string $navigationLabel = 'Lead Purchases';
    
    protected static ?string $navigationGroup = 'Sales';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('lawyer_id')
                    ->relationship('lawyer', 'name')
                    ->required(),
                Forms\Components\Select::make('lead_id')
                    ->relationship('lead', 'name')
                    ->required(),
                Forms\Components\TextInput::make('purchase_price')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('stripe_payment_intent_id')
                    ->maxLength(255),
                Forms\Components\TextInput::make('payment_status')
                    ->required()
                    ->maxLength(255)
                    ->default('pending'),
                Forms\Components\DateTimePicker::make('purchased_at')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Purchase ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('lawyer.name')
                    ->label('Lawyer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lawyer.email')
                    ->label('Lawyer Email')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('lead.name')
                    ->label('Lead Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lead.city')
                    ->label('Lead City')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'failed',
                    ])
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Purchase Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeadPurchases::route('/'),
            'create' => Pages\CreateLeadPurchase::route('/create'),
            'edit' => Pages\EditLeadPurchase::route('/{record}/edit'),
        ];
    }
}
