<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FAQResource\Pages;
use App\Filament\Resources\FAQResource\RelationManagers;
use App\Models\FAQ;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FAQResource extends Resource
{
    protected static ?string $model = FAQ::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('FAQ Content')
                    ->description('Question and answer content')
                    ->schema([
                        Forms\Components\Textarea::make('question')
                            ->required()
                            ->maxLength(500)
                            ->rows(2)
                            ->columnSpanFull()
                            ->hint('Clear and concise question (max 500 characters)'),
                        Forms\Components\RichEditor::make('answer')
                            ->required()
                            ->columnSpanFull()
                            ->hint('Detailed answer with formatting support'),
                    ])
                    ->columns(1)
                    ->collapsible(),

                Forms\Components\Section::make('Organization')
                    ->description('Categorization and display options')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('category')
                                    ->required()
                                    ->options([
                                        'general' => 'General',
                                        'asbestos-exposure' => 'Asbestos Exposure',
                                        'mesothelioma' => 'Mesothelioma',
                                        'legal-process' => 'Legal Process',
                                        'compensation' => 'Compensation',
                                        'health-risks' => 'Health Risks',
                                        'prevention' => 'Prevention',
                                        'treatment' => 'Treatment',
                                        'support' => 'Support',
                                    ])
                                    ->searchable()
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Sort Order')
                                    ->numeric()
                                    ->default(0)
                                    ->hint('Lower numbers appear first')
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\TagsInput::make('keywords')
                            ->label('SEO Keywords')
                            ->placeholder('Add keywords for SEO...')
                            ->columnSpanFull()
                            ->hint('Keywords to help users find this FAQ'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Publishing')
                    ->description('Publication settings')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(true)
                                    ->columnSpan(1),
                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Featured FAQ')
                                    ->default(false)
                                    ->hint('Show prominently on FAQ page')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(80)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 80) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'gray',
                        'asbestos-exposure' => 'danger',
                        'mesothelioma' => 'warning',
                        'legal-process' => 'info',
                        'compensation' => 'success',
                        'health-risks' => 'danger',
                        'prevention' => 'primary',
                        'treatment' => 'purple',
                        'support' => 'pink',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('answer')
                    ->html()
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = strip_tags($column->getState());
                        if (strlen($state) <= 100) {
                            return null;
                        }
                        return $state;
                    })
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'general' => 'General',
                        'asbestos-exposure' => 'Asbestos Exposure',
                        'mesothelioma' => 'Mesothelioma',
                        'legal-process' => 'Legal Process',
                        'compensation' => 'Compensation',
                        'health-risks' => 'Health Risks',
                        'prevention' => 'Prevention',
                        'treatment' => 'Treatment',
                        'support' => 'Support',
                    ]),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->trueLabel('Published FAQs')
                    ->falseLabel('Draft FAQs')
                    ->native(false),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->trueLabel('Featured FAQs')
                    ->falseLabel('Regular FAQs')
                    ->native(false),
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
            ->defaultSort('sort_order', 'asc');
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
            'index' => Pages\ListFAQS::route('/'),
            'create' => Pages\CreateFAQ::route('/create'),
            'edit' => Pages\EditFAQ::route('/{record}/edit'),
        ];
    }
}
