<?php

namespace App\Filament\Lawyer\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use App\Models\City;

class ProfilePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static string $view = 'filament.lawyer.pages.profile';
    
    protected static ?string $navigationLabel = 'My Profile';
    
    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public function mount(): void
    {
        $lawyer = Auth::guard('lawyer')->user();
        
        $this->data = [
            'name' => $lawyer->name,
            'email' => $lawyer->email,
            'phone' => $lawyer->phone,
            'address' => $lawyer->address,
            'state_id' => $lawyer->state_id,
            'city_id' => $lawyer->city_id,
            'category' => $lawyer->category,
            'bar_number' => $lawyer->bar_number,
            'specialization' => $lawyer->specialization,
            'zip' => $lawyer->zip,
            'country' => $lawyer->country,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Profile')
                ->icon('heroicon-m-check')
                ->color('success')
                ->action(function () {
                    $lawyer = Auth::guard('lawyer')->user();
                    $lawyer->update($this->data);
                    
                    Notification::make()
                        ->title('Profile Updated')
                        ->body('Your profile has been updated successfully.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Full Name')
                                    ->required()
                                    ->maxLength(255),
                                    
                                Forms\Components\TextInput::make('email')
                                    ->label('Email Address')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),
                            ]),
                            
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('bar_number')
                            ->label('Bar Number')
                            ->maxLength(255),
                    ]),
                    
                Forms\Components\Section::make('Location & Practice')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('state_id')
                                    ->label('State')
                                    ->options(State::pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn (callable $set) => $set('city_id', null)),
                                    
                                Forms\Components\Select::make('city_id')
                                    ->label('City')
                                    ->options(function (callable $get) {
                                        $stateId = $get('state_id');
                                        if ($stateId) {
                                            return City::where('state_id', $stateId)->pluck('name', 'id');
                                        }
                                        return [];
                                    })
                                    ->searchable(),
                                    
                                Forms\Components\TextInput::make('zip')
                                    ->label('ZIP Code')
                                    ->maxLength(10),
                            ]),
                            
                        Forms\Components\Textarea::make('address')
                            ->label('Office Address')
                            ->rows(2)
                            ->columnSpanFull(),
                            
                        Forms\Components\Select::make('category')
                            ->label('Practice Category')
                            ->options([
                                'personal_injury' => 'Personal Injury',
                                'asbestos_litigation' => 'Asbestos Litigation',
                                'mesothelioma' => 'Mesothelioma',
                                'workers_compensation' => 'Workers Compensation',
                                'environmental_law' => 'Environmental Law',
                                'toxic_tort' => 'Toxic Tort',
                                'other' => 'Other',
                            ]),
                            
                        Forms\Components\Textarea::make('specialization')
                            ->label('Areas of Specialization')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }
}