<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StateResource\Pages;
use App\Filament\Resources\StateResource\RelationManagers;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->description('State identification and basic details')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $context, $state, Forms\Set $set) => 
                                        $context === 'edit' ? null : $set('slug', Str::slug($state))
                                    )
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('abbreviation')
                                    ->required()
                                    ->maxLength(2)
                                    ->placeholder('CA')
                                    ->hint('2-letter state code')
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(State::class, 'slug', ignoreRecord: true)
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Forms\Components\Section::make('Content')
                    ->description('State description and content')
                    ->schema([
                        Forms\Components\RichEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->hint('Detailed information about asbestos exposure in this state'),
                    ])
                    ->columns(1)
                    ->collapsible(),

                Forms\Components\Section::make('Exposure Sites')
                    ->description('Known asbestos exposure locations')
                    ->schema([
                        Forms\Components\KeyValue::make('exposure_sites')
                            ->label('Exposure Sites')
                            ->keyLabel('Site Name')
                            ->valueLabel('Description/Details')
                            ->columnSpanFull()
                            ->hint('Add known asbestos exposure sites in this state'),
                    ])
                    ->columns(1)
                    ->collapsible(),

                Forms\Components\Section::make('SEO & Publishing')
                    ->description('Search engine optimization and publication settings')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->maxLength(60)
                                    ->hint('Recommended: 50-60 characters')
                                    ->columnSpan(1),
                                Forms\Components\Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(true)
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\Textarea::make('meta_description')
                            ->maxLength(160)
                            ->rows(3)
                            ->hint('Recommended: 150-160 characters')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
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
                Tables\Columns\TextColumn::make('abbreviation')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('cities_count')
                    ->counts('cities')
                    ->label('Cities')
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('leads_count')
                    ->counts('leads')
                    ->label('Leads')
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('exposure_sites')
                    ->label('Exposure Sites')
                    ->formatStateUsing(fn ($state): string => 
                        is_array($state) ? count($state) . ' sites' : '0 sites'
                    )
                    ->badge()
                    ->color('warning')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->sortable(),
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
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->trueLabel('Published states')
                    ->falseLabel('Draft states')
                    ->native(false),
                Tables\Filters\Filter::make('has_exposure_sites')
                    ->label('Has Exposure Sites')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('exposure_sites'))
                    ->toggle(),
                Tables\Filters\Filter::make('has_cities')
                    ->label('Has Cities')
                    ->query(fn (Builder $query): Builder => $query->whereHas('cities'))
                    ->toggle(),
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
            ->defaultSort('name', 'asc');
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
            'index' => Pages\ListStates::route('/'),
            'create' => Pages\CreateState::route('/create'),
            'edit' => Pages\EditState::route('/{record}/edit'),
        ];
    }
}
