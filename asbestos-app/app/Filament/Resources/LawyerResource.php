<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LawyerResource\Pages;
use App\Models\Lawyer;
use App\Models\State;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LawyerResource extends Resource
{
    protected static ?string $model = Lawyer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->maxLength(255)
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->placeholder(fn (string $operation): string => $operation === 'edit' ? 'Leave blank to keep current password' : 'Enter password'),
                    ]),
                Forms\Components\Section::make('Location Details')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('state_id')
                                    ->label('State')
                                    ->options(State::pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('city_id', null)),
                                Forms\Components\Select::make('city_id')
                                    ->label('City')
                                    ->options(function (Get $get): array {
                                        $selectedStateId = $get('state_id');
                                        if (!$selectedStateId) {
                                            return [];
                                        }
                                        return City::where('state_id', $selectedStateId)->pluck('name', 'id')->toArray();
                                    })
                                    ->searchable()
                                    ->disabled(fn (Get $get): bool => blank($get('state_id'))),
                                Forms\Components\TextInput::make('zip')
                                    ->maxLength(10),
                            ]),
                        Forms\Components\Textarea::make('address')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('country')
                            ->default('USA')
                            ->maxLength(255),
                    ]),
                Forms\Components\Section::make('Professional Details')
                    ->schema([
                        Forms\Components\TextInput::make('category')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\FileUpload::make('avatar')
                            ->image()
                            ->directory('lawyers/avatars'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-envelope'),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),
                Tables\Columns\TextColumn::make('state.name')
                    ->label('State')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city.name')
                    ->label('City')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('leadPurchases_count')
                    ->label('Leads Purchased')
                    ->counts('leadPurchases')
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('completed_purchases_count')
                    ->label('Paid Leads')
                    ->counts([
                        'leadPurchases' => fn ($query) => $query->where('payment_status', 'completed')
                    ])
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray')
                    ->default('0')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('pending_purchases_count')
                    ->label('Pending Payments')
                    ->counts([
                        'leadPurchases' => fn ($query) => $query->where('payment_status', 'pending')
                    ])
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'gray')
                    ->default('0')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Total Revenue')
                    ->getStateUsing(function ($record) {
                        return $record->leadPurchases()
                            ->where('payment_status', 'completed')
                            ->sum('purchase_price') ?: 0;
                    })
                    ->money('USD')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subscription.plan_type')
                    ->label('Subscription Plan')
                    ->badge()
                    ->colors([
                        'gray' => 'basic',
                        'primary' => 'starter', 
                        'info' => 'professional',
                        'warning' => 'premium',
                        'success' => 'enterprise',
                        'indigo' => ['small_firm', 'mid_size_firm', 'large_firm'],
                    ])
                    ->formatStateUsing(fn (string $state) => match($state) {
                        'basic' => 'Basic (Free)',
                        'starter' => 'Starter Plan',
                        'professional' => 'Professional Plan', 
                        'premium' => 'Premium Plan',
                        'enterprise' => 'Enterprise Plan',
                        'small_firm' => 'Small Firm',
                        'mid_size_firm' => 'Mid-Size Firm', 
                        'large_firm' => 'Large Firm',
                        default => 'No Subscription'
                    })
                    ->default('No Subscription')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subscription.monthly_price')
                    ->label('Plan Price')
                    ->money('USD')
                    ->default('$0')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subscriptions_count')
                    ->label('Active Plans')
                    ->counts([
                        'subscriptions' => fn ($query) => $query->where('stripe_status', 'active')
                    ])
                    ->badge()
                    ->color('info')
                    ->suffix(' plans')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subscription.lead_limit')
                    ->label('Lead Limit')
                    ->suffix(' leads/month')
                    ->default('0')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\LawyerResource\RelationManagers\SubscriptionsRelationManager::class,
            \App\Filament\Resources\LawyerResource\RelationManagers\LeadPurchasesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLawyers::route('/'),
            'create' => Pages\CreateLawyer::route('/create'),
            'view' => Pages\ViewLawyer::route('/{record}'),
            'edit' => Pages\EditLawyer::route('/{record}/edit'),
        ];
    }
}