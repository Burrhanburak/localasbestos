<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideoResource\Pages;
use App\Filament\Resources\VideoResource\RelationManagers;
use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Video Information')
                    ->description('Basic video details and metadata')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $context, $state, Forms\Set $set) => 
                                        $context === 'edit' ? null : $set('slug', Str::slug($state))
                                    )
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Video::class, 'slug', ignoreRecord: true)
                                    ->columnSpan(2),
                            ]),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(500)
                            ->rows(3)
                            ->columnSpanFull()
                            ->hint('Brief description of the video content'),
                        Forms\Components\RichEditor::make('content')
                            ->columnSpanFull()
                            ->hint('Detailed content or transcript'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Video Sources')
                    ->description('Video platform IDs and media settings')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('youtube_id')
                                    ->label('YouTube Video ID')
                                    ->maxLength(255)
                                    ->hint('e.g., dQw4w9WgXcQ')
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('vimeo_id')
                                    ->label('Vimeo Video ID')
                                    ->maxLength(255)
                                    ->hint('e.g., 123456789')
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('duration')
                                    ->label('Duration (minutes)')
                                    ->numeric()
                                    ->hint('Video length in minutes')
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\TextInput::make('thumbnail_url')
                            ->label('Thumbnail URL')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Forms\Components\Section::make('Categorization')
                    ->description('Video organization and location')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('category')
                                    ->options([
                                        'testimonial' => 'Testimonial',
                                        'educational' => 'Educational',
                                        'legal-advice' => 'Legal Advice',
                                        'health-information' => 'Health Information',
                                        'company-spotlight' => 'Company Spotlight',
                                        'news-update' => 'News Update',
                                        'documentary' => 'Documentary',
                                        'interview' => 'Interview',
                                    ])
                                    ->searchable()
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('location')
                                    ->maxLength(255)
                                    ->hint('Geographic relevance or filming location')
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\TagsInput::make('target_keywords')
                            ->label('Target Keywords')
                            ->placeholder('Add keywords for SEO...')
                            ->columnSpanFull()
                            ->hint('Keywords to improve search engine visibility'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('SEO & Publishing')
                    ->description('SEO settings and publication options')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(60)
                            ->hint('Recommended: 50-60 characters')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->maxLength(160)
                            ->rows(3)
                            ->hint('Recommended: 150-160 characters')
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_published')
                            ->label('Published')
                            ->default(false),
                    ])
                    ->columns(1)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_url')
                    ->label('Thumbnail')
                    ->size(60)
                    ->defaultImageUrl('/images/video-placeholder.png'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'testimonial' => 'success',
                        'educational' => 'info',
                        'legal-advice' => 'warning',
                        'health-information' => 'danger',
                        'company-spotlight' => 'primary',
                        'news-update' => 'gray',
                        'documentary' => 'purple',
                        'interview' => 'pink',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Duration')
                    ->formatStateUsing(fn ($state): string => $state ? $state . ' min' : 'N/A')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('youtube_id')
                    ->label('YouTube')
                    ->boolean()
                    ->trueIcon('heroicon-o-play')
                    ->falseIcon('heroicon-o-x-mark')
                    ->getStateUsing(fn ($record): bool => !empty($record->youtube_id))
                    ->toggleable(),
                Tables\Columns\IconColumn::make('vimeo_id')
                    ->label('Vimeo')
                    ->boolean()
                    ->trueIcon('heroicon-o-play')
                    ->falseIcon('heroicon-o-x-mark')
                    ->getStateUsing(fn ($record): bool => !empty($record->vimeo_id))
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
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'testimonial' => 'Testimonial',
                        'educational' => 'Educational',
                        'legal-advice' => 'Legal Advice',
                        'health-information' => 'Health Information',
                        'company-spotlight' => 'Company Spotlight',
                        'news-update' => 'News Update',
                        'documentary' => 'Documentary',
                        'interview' => 'Interview',
                    ]),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->trueLabel('Published videos')
                    ->falseLabel('Draft videos')
                    ->native(false),
                Tables\Filters\Filter::make('has_youtube')
                    ->label('Has YouTube ID')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('youtube_id'))
                    ->toggle(),
                Tables\Filters\Filter::make('has_vimeo')
                    ->label('Has Vimeo ID')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('vimeo_id'))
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
            'index' => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'),
            'edit' => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
