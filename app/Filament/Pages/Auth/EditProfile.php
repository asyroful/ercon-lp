<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                TextInput::make('current_password')
                    ->label('Current Password')
                    ->password()
                    ->requiredWith('password')
                    ->currentPassword()
                    ->revealable()
                    ->dehydrated(false),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function getPasswordFormComponent(): \Filament\Schemas\Components\Component
    {
        return TextInput::make('password')
            ->label('New Password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->rule(\Illuminate\Validation\Rules\Password::default())
            ->autocomplete('new-password')
            ->dehydrated(fn ($state): bool => filled($state))
            ->dehydrateStateUsing(fn ($state): string => \Illuminate\Support\Facades\Hash::make($state))
            ->same('passwordConfirmation')
            ->validationAttribute('New Password');
    }

    protected function getPasswordConfirmationFormComponent(): \Filament\Schemas\Components\Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Confirm New Password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->dehydrated(false)
            ->validationAttribute('Confirm New Password');
    }

    protected function afterSave(): void
    {
        $this->data['current_password'] = null;
        $this->data['password'] = null;
        $this->data['passwordConfirmation'] = null;
    }
}
