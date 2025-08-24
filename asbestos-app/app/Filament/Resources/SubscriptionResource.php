<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Filament\Resources\SubscriptionResource\RelationManagers;
use App\Models\Subscription;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Tables\Filters\SelectFilter;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationGroup = 'CRM';
    
    protected static ?string $navigationLabel = 'Subscriptions';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('lawyer_id')
                    ->label('Lawyer')
                    ->relationship('lawyer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                    
                Select::make('plan_type')
                    ->options([
                        'starter' => 'Starter Plan',
                        'professional' => 'Professional Plan',
                        'premium' => 'Premium Plan',
                        'enterprise' => 'Enterprise Plan',
                    ])
                    ->required(),
                    
                Select::make('billing_cycle')
                    ->options([
                        'monthly' => 'Monthly',
                        'yearly' => 'Yearly',
                    ])
                    ->default('monthly')
                    ->required(),
                    
                TextInput::make('monthly_price')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01)
                    ->required(),
                    
                TextInput::make('yearly_price')
                    ->numeric()
                    ->prefix('$')
                    ->step(0.01),
                    
                TagsInput::make('allowed_cities')
                    ->placeholder('Add cities')
                    ->helperText('Cities this lawyer can access leads from'),
                    
                TextInput::make('lead_limit')
                    ->numeric()
                    ->label('Lead Limit (per month)')
                    ->helperText('0 for unlimited'),
                    
                Toggle::make('is_active')
                    ->default(true),
                    
                DateTimePicker::make('starts_at')
                    ->required(),
                    
                DateTimePicker::make('ends_at'),
                    
                TextInput::make('stripe_subscription_id')
                    ->label('Stripe Subscription ID')
                    ->disabled(),
                    
                TextInput::make('stripe_customer_id')
                    ->label('Stripe Customer ID')
                    ->disabled(),
                    
                TextInput::make('stripe_product_id')
                    ->label('Stripe Product ID')
                    ->disabled(),
                    
                TagsInput::make('features')
                    ->placeholder('Add features')
                    ->helperText('Plan features (e.g., appointment_booking, analytics)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('lawyer.name')
                    ->label('Lawyer')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('plan_type')
                    ->label('Plan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'starter' => 'gray',
                        'professional' => 'warning',
                        'premium' => 'success',
                        'enterprise' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                    
                TextColumn::make('billing_cycle')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                    
                TextColumn::make('monthly_price')
                    ->money('USD')
                    ->sortable(),
                    
                TextColumn::make('yearly_price')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
                    
                TextColumn::make('allowed_cities')
                    ->label('Cities')
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (is_array($state)) {
                            return implode(', ', $state);
                        }
                        return null;
                    })
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            return count($state) . ' cities';
                        }
                        return 'No cities';
                    }),
                    
                TextColumn::make('lead_limit')
                    ->formatStateUsing(fn (?int $state): string => $state ? $state . '/month' : 'Unlimited')
                    ->sortable(),
                    
                TextColumn::make('is_active')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive'),
                    
                TextColumn::make('starts_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                    
                TextColumn::make('ends_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                    
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('plan_type')
                    ->options([
                        'starter' => 'Starter',
                        'professional' => 'Professional',
                        'premium' => 'Premium',
                        'enterprise' => 'Enterprise',
                    ]),
                    
                SelectFilter::make('billing_cycle')
                    ->options([
                        'monthly' => 'Monthly',
                        'yearly' => 'Yearly',
                    ]),
                    
                SelectFilter::make('is_active')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptions::route('/'),
            'create' => Pages\CreateSubscription::route('/create'),
            'edit' => Pages\EditSubscription::route('/{record}/edit'),
        ];
    }
}
