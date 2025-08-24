<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlanResource\Pages;
use App\Filament\Resources\PlanResource\RelationManagers;
use App\Models\Plan;
use App\Models\Subscription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Notifications\Notification;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    
    protected static ?string $navigationLabel = 'Plans & Pricing';
    
    protected static ?string $navigationGroup = 'CRM';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Plan Details')
                    ->description('Basic information about the plan')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                    
                                TextInput::make('stripe_product_id')
                                    ->label('Stripe Product ID')
                                    ->maxLength(255)
                                    ->placeholder('prod_xxxxxxxxxx')
                                    ->columnSpan(1),
                            ]),
                            
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Select::make('plan_type')
                                    ->options([
                                        'basic' => 'Basic (Free)',
                                        'starter' => 'Starter',
                                        'professional' => 'Professional',
                                        'premium' => 'Premium',
                                        'enterprise' => 'Enterprise',
                                        'small_firm' => 'Small Firm',
                                        'mid_size_firm' => 'Mid-Size Firm',
                                        'large_firm' => 'Large Firm',
                                        'market_dominator' => 'Market Dominator',
                                        'revenue_maximizer' => 'Revenue Maximizer',
                                        'addon' => 'Add-on Service',
                                    ])
                                    ->required(),
                                    
                                Select::make('billing_cycle')
                                    ->options([
                                        'free' => 'Free',
                                        'monthly' => 'Monthly',
                                        'yearly' => 'Yearly',
                                        'one_time' => 'One Time',
                                    ])
                                    ->required(),
                                    
                                TextInput::make('price')
                                    ->numeric()
                                    ->prefix('$')
                                    ->step(0.01)
                                    ->required(),
                            ]),
                            
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                    
                Forms\Components\Section::make('Plan Configuration')
                    ->description('Advanced settings and features')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                TextInput::make('max_leads_per_month')
                                    ->numeric()
                                    ->placeholder('Leave empty for unlimited')
                                    ->helperText('0 or empty = unlimited'),
                                    
                                TextInput::make('max_cities')
                                    ->numeric()
                                    ->placeholder('Leave empty for unlimited')
                                    ->helperText('0 or empty = unlimited'),
                                    
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first'),
                                    
                                TextInput::make('discount_percentage')
                                    ->numeric()
                                    ->suffix('%')
                                    ->step(0.01)
                                    ->min(0)
                                    ->max(100)
                                    ->default(0),
                            ]),
                            
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Toggle::make('is_active')
                                    ->default(true),
                                    
                                Toggle::make('is_featured')
                                    ->helperText('Show as featured plan'),
                                    
                                Select::make('currency')
                                    ->options([
                                        'USD' => 'USD',
                                        'EUR' => 'EUR',
                                        'GBP' => 'GBP',
                                    ])
                                    ->default('USD'),
                            ]),
                            
                        TagsInput::make('features')
                            ->placeholder('Add features')
                            ->helperText('Plan features (e.g., appointment_booking, analytics)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('plan_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basic' => 'gray',
                        'starter' => 'info',
                        'professional' => 'warning',
                        'premium' => 'success',
                        'enterprise' => 'danger',
                        'small_firm' => 'purple',
                        'mid_size_firm' => 'pink',
                        'large_firm' => 'indigo',
                        'market_dominator' => 'rose',
                        'revenue_maximizer' => 'teal',
                        'addon' => 'slate',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucwords(str_replace('_', ' ', $state))),
                    
                TextColumn::make('billing_cycle')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                    
                TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                    
                TextColumn::make('stripe_product_id')
                    ->label('Stripe ID')
                    ->limit(20)
                    ->placeholder('No Stripe ID')
                    ->toggleable(),
                    
                TextColumn::make('features')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (is_array($state)) {
                            return implode(', ', $state);
                        }
                        return null;
                    })
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            return count($state) . ' features';
                        }
                        return 'No features';
                    }),
                    
                BooleanColumn::make('is_active')
                    ->label('Active'),
                    
                BooleanColumn::make('is_featured')
                    ->label('Featured')
                    ->toggleable(),
                    
                TextColumn::make('sort_order')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('subscriptions_count')
                    ->label('Active Subscriptions')
                    ->counts('subscriptions')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                SelectFilter::make('plan_type')
                    ->options([
                        'basic' => 'Basic',
                        'starter' => 'Starter',
                        'professional' => 'Professional',
                        'premium' => 'Premium',
                        'enterprise' => 'Enterprise',
                        'small_firm' => 'Small Firm',
                        'mid_size_firm' => 'Mid-Size Firm',
                        'large_firm' => 'Large Firm',
                        'market_dominator' => 'Market Dominator',
                        'revenue_maximizer' => 'Revenue Maximizer',
                        'addon' => 'Add-on',
                    ]),
                    
                SelectFilter::make('billing_cycle')
                    ->options([
                        'free' => 'Free',
                        'monthly' => 'Monthly',
                        'yearly' => 'Yearly',
                        'one_time' => 'One Time',
                    ]),
                    
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
                    
                TernaryFilter::make('is_featured')
                    ->label('Featured Plans'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                
                Action::make('sync_stripe')
                    ->label('Sync from Stripe')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->action(function () {
                        Plan::seedFromStripeMapping();
                        
                        Notification::make()
                            ->title('Stripe Sync Complete')
                            ->body('Plans have been synchronized from Stripe product mapping.')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Sync Plans from Stripe')
                    ->modalDescription('This will create/update plans based on the Stripe product mapping in the system.')
                    ->visible(fn () => auth()->user()?->can('manage_plans')),
            ])
            ->headerActions([
                Action::make('sync_all_stripe')
                    ->label('Sync All from Stripe')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->action(function () {
                        Plan::seedFromStripeMapping();
                        
                        Notification::make()
                            ->title('Stripe Sync Complete')
                            ->body('All plans have been synchronized from Stripe.')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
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
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}
