<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;

class Profile extends Page implements HasForms, HasActions
{
    use InteractsWithForms, InteractsWithActions;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    
    protected static ?string $navigationLabel = 'Profile & Security';

    // Hide from sidebar navigation - only accessible via profile dropdown
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static string $view = 'filament.pages.profile';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Profile Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ]),

                Section::make('Security Settings')
                    ->schema([
                        TextInput::make('new_pin')
                            ->label('Set New PIN (6 digits)')
                            ->password()
                            ->minLength(6)
                            ->maxLength(6)
                            ->numeric()
                            ->helperText('This PIN will be used to access sensitive wallet information'),

                        TextInput::make('confirm_pin')
                            ->label('Confirm PIN')
                            ->password()
                            ->minLength(6)
                            ->maxLength(6)
                            ->numeric()
                            ->same('new_pin'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $user = auth()->user();
        
        // Update profile
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        // Update PIN if provided
        if (!empty($data['new_pin'])) {
            if (method_exists($user, 'setPin')) {
                $user->setPin($data['new_pin']);
                
                Notification::make()
                    ->title('PIN Updated')
                    ->body('Your security PIN has been set successfully.')
                    ->success()
                    ->send();
            } else {
                // Fallback: manually set PIN using hash
                $user->pin = hash('sha256', $data['new_pin']);
                $user->save();
                
                Notification::make()
                    ->title('PIN Updated')
                    ->body('Your security PIN has been set successfully.')
                    ->success()
                    ->send();
            }
        } else {
            Notification::make()
                ->title('Profile Updated')
                ->body('Your profile information has been saved.')
                ->success()
                ->send();
        }

        // Clear PIN fields
        $this->data['new_pin'] = '';
        $this->data['confirm_pin'] = '';
    }
}
