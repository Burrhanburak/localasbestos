<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AsbestosProductResource\Pages;
use App\Filament\Resources\AsbestosProductResource\RelationManagers;
use App\Models\AsbestosProduct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AsbestosProductResource extends Resource
{
    protected static ?string $model = AsbestosProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Asbestos Data';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('category')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g., insulation, tiles, cement'),
                Forms\Components\Textarea::make('description')
                    ->required(),
                Forms\Components\RichEditor::make('content')
                    ->required(),
                Forms\Components\TagsInput::make('industries_used')
                    ->label('Industries Used'),
                Forms\Components\TagsInput::make('health_risks')
                    ->label('Health Risks'),
                Forms\Components\TextInput::make('banned_date')
                    ->maxLength(255),
                Forms\Components\TagsInput::make('alternatives')
                    ->label('Alternatives'),
                Forms\Components\FileUpload::make('featured_image')
                    ->image(),
                Forms\Components\Toggle::make('is_published')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('banned_date')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('featured_image'),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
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
            'index' => Pages\ListAsbestosProducts::route('/'),
            'create' => Pages\CreateAsbestosProduct::route('/create'),
            'edit' => Pages\EditAsbestosProduct::route('/{record}/edit'),
        ];
    }
}
