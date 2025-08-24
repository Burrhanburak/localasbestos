<?php

namespace App\Filament\Lawyer\Pages\Auth;

use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Component;
use App\Models\City;
use App\Models\State;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use Illuminate\Contracts\Support\Htmlable;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\Tables\PhoneColumn;
use Ysfkaya\FilamentPhoneInput\Infolists\PhoneEntry;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use Ysfkaya\FilamentPhoneInput\PhoneInputType;
use Ysfkaya\FilamentPhoneInput\PhoneInputCountry;
use Ysfkaya\FilamentPhoneInput\PhoneInputCountryCode;
class Register extends BaseRegister
{

    protected static string $view = 'filament.pages.Lawyer.register';



    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getPhoneFormComponent(),
                        $this->getAddressFormComponent(),
                        $this->getStateFormComponent(),
                        $this->getCityFormComponent(),
                        $this->getZipFormComponent(),
                        $this->getCountryFormComponent(),
                        $this->getCategoryFormComponent(),
                        $this->getBarNumberFormComponent(),
                        $this->getSpecializationFormComponent(),
                        $this->getAvatarFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }
    public function getHeading(): string|Htmlable
    {
        return __('Lawyer Register');
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')
            ->label('Name')
            ->placeholder('Enter your name')
            ->required()
            ->maxLength(255)
            ->validationMessages([
                'required' => 'Name is required.',
                'max' => 'Name must be at most 255 characters.'
            ]);
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email')
            ->placeholder('Enter your email')
            ->required()
            ->email()
            ->unique(User::class, ignoreRecord: true)
            ->validationMessages([
                'required' => 'Email is required.',
                'email' => 'Please enter a valid email address.',
                'unique' => 'This email is already registered.'
            ]);
    }


     protected function getAddressFormComponent(): Component
    {
        return TextInput::make('address')
            ->label('Address')
            ->placeholder('Enter your address')
            ->nullable();
    }

    protected function getCityFormComponent(): Component
    {
        return Select::make('city_id')
            ->label('City')
            ->options(function (callable $get) {
                $stateId = $get('state_id');
                if ($stateId) {
                    return City::where('state_id', $stateId)->pluck('name', 'id');
                }
                return [];
            })
            ->searchable()
            ->nullable();
    }

    protected function getStateFormComponent(): Component
    {
        return Select::make('state_id')
            ->label('State')
            ->options(State::pluck('name', 'id'))
            ->searchable()
            ->nullable()
            ->reactive()
            ->afterStateUpdated(fn (callable $set) => $set('city_id', null));
    }




    protected function getPhoneFormComponent(): Component
    {
        return PhoneInput::make('phone')
            ->defaultCountry('us')
            ->initialCountry('us')
            ->locale('en')
            ->countrySearch(false)
            ->label('Phone Number')
            ->required()
            ->unique(User::class, ignoreRecord: true)
            ->rules(['phone:US'])
            ->validationMessages([
                'unique' => 'This phone number is already registered.',
                'phone' => 'Please enter a valid phone number.'
            ]);
    }


    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->placeholder('Enter your password')
            ->required()
            ->password()
            ->revealable()
            ->rule(Password::default())
            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
            
            ->minLength(8)
            // ->rules([
            //     'min:8',
            //     'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            // ])
            ->validationMessages([
                'min' => 'Password must be at least 8 characters long.',
                'regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).'
            ])
            ->helperText('For a strong password:')
            ->helperText('• At least 8 characters')
            ->helperText('• At least one uppercase letter')
            ->helperText('• At least one lowercase letter')
            ->helperText('• At least one number')
            ->helperText('• At least one special character (@$!%*?&)');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('password_confirmation')
            ->label('Confirm Password')
            ->placeholder('Confirm Password')
             ->required()
            ->password()
            ->revealable()
              ->dehydrated(false)
            ->same('password')
            ->validationMessages([
                'same' => 'Passwords do not match.'
            ]);
            
    }

  
    protected function getZipFormComponent(): Component
    {
        return TextInput::make('zip')
            ->label('ZIP Code')
            ->nullable();
    }

    protected function getCountryFormComponent(): Component
    {
        return TextInput::make('country')
            ->label('Country')
            ->default('USA')
            ->nullable();
    }

    protected function getCategoryFormComponent(): Component
    {
        return Select::make('category')
            ->label('Practice Category')
            ->options([
                'personal_injury' => 'Personal Injury',
                'asbestos_litigation' => 'Asbestos Litigation',
                'mesothelioma' => 'Mesothelioma',
                'workers_compensation' => 'Workers Compensation',
                'environmental_law' => 'Environmental Law',
                'toxic_tort' => 'Toxic Tort',
                'other' => 'Other',
            ])
            ->nullable();
    }

    protected function getBarNumberFormComponent(): Component
    {
        return TextInput::make('bar_number')
            ->label('Bar Number')
            ->nullable();
    }

    protected function getSpecializationFormComponent(): Component
    {
        return Textarea::make('specialization')
            ->label('Specialization & Experience')
            ->rows(3)
            ->nullable();
    }

    protected function getAvatarFormComponent(): Component
    {
        return FileUpload::make('avatar')
            ->label('Profile Photo')
            ->image()
            ->directory('lawyer-avatars')
            ->nullable();
    }

    protected function mutateFormDataBeforeRegister(array $data): array
    {
        // Generate slug from name
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(6);
        
        return $data;
    }

   public function getSubheading(): Htmlable
   {
    return __('filament-panels::pages/auth/register.actions.login.before');

   }
}