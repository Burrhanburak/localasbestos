<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Asbestos Data';

    protected static ?int $navigationSort = 1;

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
                Forms\Components\Textarea::make('description')
                    ->required(),
                Forms\Components\RichEditor::make('content')
                    ->required(),
                Forms\Components\TagsInput::make('products_made')
                    ->label('Products Made'),
                Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'bankrupt' => 'Bankrupt',
                        'settled' => 'Settled',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('settlement_amount')
                    ->numeric()
                    ->prefix('$'),
                Forms\Components\KeyValue::make('lawsuit_history')
                    ->label('Lawsuit History'),
                Forms\Components\TextInput::make('founded_year')
                    ->maxLength(255),
                Forms\Components\TextInput::make('headquarters')
                    ->maxLength(255),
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
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'acquired' => 'info',
                        'bankrupt' => 'danger',
                        'dissolved' => 'danger',
                        'settled' => 'warning',
                    })
                    
                    ,
                Tables\Columns\TextColumn::make('settlement_amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('founded_year')
                    ->sortable(),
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
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
