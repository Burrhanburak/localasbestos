<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Filament\Resources\LeadResource\RelationManagers;
use App\Models\Lead;
use App\Models\State;
use App\Models\City;
use App\Models\Subscription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contact Information')
                    ->description('Basic contact details of the lead')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('message')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Location Details')
                    ->description('Geographic information of the lead')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('state')
                                    ->options(State::pluck('name', 'name'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('city', null)),
                                Forms\Components\Select::make('city')
                                    ->options(function (Get $get): array {
                                        $selectedState = $get('state');
                                        if (!$selectedState) {
                                            return [];
                                        }
                                        
                                        $state = State::where('name', $selectedState)->first();
                                        if (!$state) {
                                            return [];
                                        }
                                        
                                        return City::where('state_id', $state->id)->pluck('name', 'name')->toArray();
                                    })
                                    ->required()
                                    ->searchable()
                                    ->disabled(fn (Get $get): bool => blank($get('state'))),
                                Forms\Components\TextInput::make('zip_code')
                                    ->maxLength(10),
                            ]),
                        Forms\Components\Textarea::make('address')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('country')
                            ->default('USA')
                            ->maxLength(255),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Forms\Components\Section::make('Lead Source & Tracking')
                    ->description('Source and tracking information')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('guide_type')
                                    ->options([
                                        'asbestos_exposure' => 'Asbestos Exposure',
                                        'mesothelioma' => 'Mesothelioma',
                                        'legal_guide' => 'Legal Guide',
                                        'compensation' => 'Compensation',
                                        'other' => 'Other',
                                    ])
                                    ->searchable(),
                                Forms\Components\Select::make('source')
                                    ->options([
                                        'website' => 'Website',
                                        'google' => 'Google Search',
                                        'facebook' => 'Facebook',
                                        'referral' => 'Referral',
                                        'direct' => 'Direct',
                                        'other' => 'Other',
                                    ])
                                    ->searchable(),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('device')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('browser')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('ip_address')
                                    ->maxLength(45)
                                    ->disabled(),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Badge System & Pricing')
                    ->description('Lead quality and pricing information')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('badge_type')
                                    ->options([
                                        'basic' => '⚪ Basic - Standard lead',
                                        'pre_qualified' => '🟡 Pre-qualified - Pre-screened, verified info (+30%)',
                                        'high_intent' => '🔴 High-Intent - Urgent help requested (+50%)',
                                        'exclusive' => '🟢 Exclusive - Sold to only one attorney (+100%)',
                                    ])
                                    ->default('basic')
                                    ->required()
                                    ->live()
                                    ->searchable()
                                    ->helperText('Badge type determines lead quality and pricing strategy'),
                                Forms\Components\Toggle::make('high_intent')
                                    ->label('High Intent Lead')
                                    ->inline(false)
                                    ->helperText('Automatically or manually marked as high intent'),
                                Forms\Components\Toggle::make('urgent_help_requested')
                                    ->label('Urgent Help Requested')
                                    ->inline(false)
                                    ->helperText('User checked "I need urgent help" option in form'),
                            ]),
Forms\Components\Placeholder::make('calculated_price_display')
                            ->label('Final Lead Price (Stripe Products)')
                            ->content(function (Get $get): \Illuminate\Support\HtmlString {
                                $badgeType = $get('badge_type') ?? 'basic';
                                $leadProducts = Subscription::getLeadProductMapping();
                                
                                $price = match ($badgeType) {
                                    'basic' => $leadProducts['basic_lead']['price'] ?? 1200.00,
                                    'pre_qualified' => $leadProducts['qualified_lead']['price'] ?? 2400.00,
                                    'high_intent' => $leadProducts['high_intent_lead']['price'] ?? 3800.00,
                                    'exclusive' => $leadProducts['exclusive_lead']['price'] ?? 6500.00,
                                    default => $leadProducts['basic_lead']['price'] ?? 1200.00,
                                };
                                
                                $badgeInfo = [
                                    'basic' => ['emoji' => '⚪', 'label' => 'Basic Lead', 'desc' => 'Standard lead submission', 'color' => 'text-gray-600'],
                                    'pre_qualified' => ['emoji' => '🟡', 'label' => 'Pre-qualified Lead', 'desc' => 'Pre-screened, information verified (+30%)', 'color' => 'text-orange-600'],
                                    'high_intent' => ['emoji' => '🔴', 'label' => 'High-Intent Lead', 'desc' => 'Urgent help requested by client (+50%)', 'color' => 'text-red-600'],
                                    'exclusive' => ['emoji' => '🟢', 'label' => 'Exclusive Lead', 'desc' => 'Sold exclusively to one attorney (+100%)', 'color' => 'text-green-600'],
                                ];
                                
                                $info = $badgeInfo[$badgeType] ?? $badgeInfo['basic'];
                                $productId = $leadProducts[match ($badgeType) {
                                    'basic' => 'basic_lead',
                                    'pre_qualified' => 'qualified_lead', 
                                    'high_intent' => 'high_intent_lead',
                                    'exclusive' => 'exclusive_lead',
                                    default => 'basic_lead'
                                }]['stripe_product_id'] ?? 'N/A';
                                
                                return new \Illuminate\Support\HtmlString('
                                    <div class="space-y-3 p-4 bg-gray-50 rounded-lg border">
                                        <div class="flex items-center gap-2">
                                            <span class="text-2xl">' . $info['emoji'] . '</span>
                                            <span class="text-lg font-semibold ' . $info['color'] . '">' . $info['label'] . '</span>
                                        </div>
                                        <div class="text-3xl font-bold text-green-600">$' . number_format($price, 0) . '</div>
                                        <div class="text-sm text-gray-600">' . $info['desc'] . '</div>
                                        <div class="text-xs text-gray-500 bg-white px-2 py-1 rounded">Stripe Product: ' . $productId . '</div>
                                    </div>
                                ');
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->collapsible(),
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
                Tables\Columns\TextColumn::make('state')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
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
                    ->toggleable()
                    ->description(fn (string $state): string => match ($state) {
                        'basic' => 'Standard lead',
                        'pre_qualified' => 'Pre-screened (+30%)',
                        'high_intent' => 'Urgent help requested (+50%)',
                        'exclusive' => 'Exclusive to one attorney (+100%)',
                        default => 'Standard lead',
                    }),
                Tables\Columns\IconColumn::make('high_intent')
                    ->boolean()
                    ->label('High Intent')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('urgent_help_requested')
                    ->boolean()
                    ->label('🚨 Urgent Help')
                    ->toggleable()
                    ->tooltip('User checked "I need urgent help" option'),
                Tables\Columns\TextColumn::make('calculated_price')
                    ->label('Price')
                    ->money('USD')
                    ->getStateUsing(function (Lead $record): float {
                        return $record->getCalculatedPrice();
                    })
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('guide_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'asbestos_exposure' => 'danger',
                        'mesothelioma' => 'warning',
                        'legal_guide' => 'info',
                        'compensation' => 'success',
                        default => 'gray',
                    })
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('state')
                    ->options(State::pluck('name', 'name')),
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
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from'),
                        Forms\Components\DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ExportBulkAction::make(),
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
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
