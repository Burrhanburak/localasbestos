<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupportTicketResource\Pages;
use App\Filament\Resources\SupportTicketResource\RelationManagers;
use App\Models\SupportTicket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    
    protected static ?string $navigationLabel = 'Support Tickets';
    
    protected static ?string $navigationGroup = 'CRM';
    
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('lawyer_id')
                    ->label('Lawyer')
                    ->relationship('lawyer', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(fn (?SupportTicket $record) => $record !== null),
                    
                TextInput::make('subject')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                    
                Select::make('category')
                    ->options([
                        'technical' => 'Technical Issue',
                        'billing' => 'Billing & Payments',
                        'leads' => 'Lead Management',
                        'account' => 'Account Settings',
                        'general' => 'General Support',
                    ])
                    ->required(),
                    
                Select::make('priority')
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'urgent' => 'Urgent',
                    ])
                    ->required(),
                    
                Select::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                    ])
                    ->required(),
                    
                Textarea::make('description')
                    ->label('Issue Description')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull()
                    ->disabled(fn (?SupportTicket $record) => $record !== null),
                    
                Textarea::make('admin_response')
                    ->label('Admin Response')
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('Enter your response to the ticket...')
                    ->helperText('This response will be visible to the lawyer'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->prefix('#')
                    ->sortable(),
                    
                TextColumn::make('lawyer.name')
                    ->label('Lawyer')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('subject')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn (TextColumn $column): ?string => $column->getState()),
                    
                TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'technical' => 'danger',
                        'billing' => 'warning',
                        'leads' => 'info',
                        'account' => 'success',
                        'general' => 'gray',
                        default => 'gray',
                    }),
                    
                TextColumn::make('priority')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'success',
                        'medium' => 'warning',
                        'high' => 'danger',
                        'urgent' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                    
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'warning',
                        'in_progress' => 'info',
                        'resolved' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => str_replace('_', ' ', ucfirst($state))),
                    
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
                    
                TextColumn::make('resolved_at')
                    ->label('Resolved')
                    ->dateTime()
                    ->placeholder('Not resolved')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                    ]),
                    
                SelectFilter::make('priority')
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'urgent' => 'Urgent',
                    ]),
                    
                SelectFilter::make('category')
                    ->options([
                        'technical' => 'Technical',
                        'billing' => 'Billing',
                        'leads' => 'Leads',
                        'account' => 'Account',
                        'general' => 'General',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                
                Action::make('resolve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SupportTicket $record): bool => !in_array($record->status, ['resolved', 'closed']))
                    ->action(function (SupportTicket $record) {
                        $record->markAsResolved();
                        
                        Notification::make()
                            ->title('Ticket Resolved')
                            ->body('The support ticket has been marked as resolved.')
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
            'index' => Pages\ListSupportTickets::route('/'),
            'create' => Pages\CreateSupportTicket::route('/create'),
            'edit' => Pages\EditSupportTicket::route('/{record}/edit'),
        ];
    }
}
