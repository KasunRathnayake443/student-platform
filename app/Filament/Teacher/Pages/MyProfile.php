<?php

namespace App\Filament\Teacher\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * @property-read Schema $form
 */
class MyProfile extends Page
{
    protected string $view = 'filament.teacher.pages.my-profile';

    protected static ?string $title = 'My Profile';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function getLayout(): string
    {
        return 'filament.teacher.layouts.app';
    }

    public function mount(): void
    {
        $this->form->fill($this->profileData());
    }

    /**
     * @return array<string, mixed>
     */
    protected function profileData(): array
    {
        $user = auth()->user();
        $teacher = $user?->teacher;

        return [
            'profile_photo' => $teacher?->profile_photo,
            'name' => $user?->name,
            'email' => $user?->email,
            'phone' => $teacher?->phone,
            'address' => $teacher?->address,
        ];
    }

    public function form(Schema $schema): Schema
    {
        /*
        |--------------------------------------------------------------------------
        | Editable Profile (mirrors super-admin Edit Teacher)
        | School, grade and class assignments are managed by administrators.
        |--------------------------------------------------------------------------
        */

        return $schema
            ->components([
                FileUpload::make('profile_photo')
                    ->label('Profile Picture')
                    ->image()
                    ->avatar()
                    ->directory('teachers/profile')
                    ->imageEditor(),

                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required()
                    ->unique(table: 'users', column: 'email', ignorable: fn () => auth()->user()),

                TextInput::make('phone')
                    ->label('Phone')
                    ->tel()
                    ->maxLength(50),

                Textarea::make('address')
                    ->label('Address')
                    ->maxLength(500)
                    ->columnSpanFull(),

                Section::make('Change Password')
                    ->description('Leave these fields empty to keep your current password.')
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Current Password')
                            ->password()
                            ->revealable()
                            ->autocomplete('current-password')
                            ->requiredWith('new_password')
                            ->currentPassword()
                            ->dehydrated(false),

                        TextInput::make('new_password')
                            ->label('New Password')
                            ->password()
                            ->revealable()
                            ->autocomplete('new-password')
                            ->nullable()
                            ->confirmed()
                            ->rule(Password::defaults())
                            ->live(debounce: 300)
                            ->dehydrated(fn ($state): bool => filled($state)),

                        TextInput::make('new_password_confirmation')
                            ->label('Confirm New Password')
                            ->password()
                            ->revealable()
                            ->autocomplete('new-password')
                            ->requiredWith('new_password')
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    $this->getSaveFormAction(),
                ]),
            ]);
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label('Save Changes')
            ->submit('save');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $user = auth()->user();
        $teacher = $user?->teacher;

        if (! $user || ! $teacher) {
            return;
        }

        $userUpdates = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if ($user->email !== $data['email']) {
            $userUpdates['email_verified_at'] = null;
        }

        $user->forceFill($userUpdates)->save();

        $teacher->update([
            'profile_photo' => $data['profile_photo'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        $newPassword = $this->data['new_password'] ?? null;

        if (filled($newPassword)) {
            $user->forceFill([
                'password' => Hash::make($newPassword),
                'must_change_password' => false,
            ])->save();

            $this->data['current_password'] = null;
            $this->data['new_password'] = null;
            $this->data['new_password_confirmation'] = null;
        }

        Notification::make()
            ->title('Profile updated successfully.')
            ->success()
            ->send();
    }
}
