<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Profile extends EditProfile
{
    protected string $view = 'filament.pages.profile';

    protected static ?string $title = 'My Profile';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal information')
                    ->description('Update the name and email address used to sign in to the super admin portal.')
                    ->icon('heroicon-o-identification')
                    ->columns(2)
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                    ]),

                Section::make('Password')
                    ->description('Leave the password fields empty to keep your current password.')
                    ->icon('heroicon-o-key')
                    ->columns(2)
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent()->columnSpanFull(),
                    ]),
            ]);
    }

    public function getSubheading(): ?string
    {
        return 'Manage your account details, password and two-factor authentication.';
    }
}
