<?php

namespace App\Filament\Resources\SchoolAdmins\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class SchoolAdminInfolist
{
    public static function configure(Schema $schema): Schema
    {

        return $schema
            ->components([
                Section::make('School Admin Profile')
                    ->description('Account details and contact information.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        ImageEntry::make('profile_photo')
                            ->label('Profile Picture')
                            ->circular()
                            ->imageSize(96)
                            ->defaultImageUrl(fn ($record): string => 'https://ui-avatars.com/api/?name='.urlencode($record->user->name ?? 'School Admin').'&background=DCFCE7&color=166534')
                            ->columnSpanFull(),

                        TextEntry::make('user.name')
                            ->label('Name')
                            ->size(TextSize::Large)
                            ->weight(FontWeight::Bold)
                            ->placeholder('Not provided'),

                        TextEntry::make('user.email')
                            ->label('Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->placeholder('Not provided'),

                        TextEntry::make('phone')
                            ->label('Phone')
                            ->icon('heroicon-m-phone')
                            ->placeholder('Not provided'),

                        TextEntry::make('address')
                            ->label('Address')
                            ->icon('heroicon-m-map-pin')
                            ->columnSpanFull()
                            ->placeholder('Not provided'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('School Assignment')
                    ->description('Assigned schools and account security status.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        TextEntry::make('schools.name')
                            ->label('Assigned Schools')
                            ->badge()
                            ->color('info')
                            ->separator(', ')
                            ->placeholder('No schools assigned'),

                        IconEntry::make('user.must_change_password')
                            ->label('Password Change Required')
                            ->boolean(),

                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime('M j, Y g:i A')
                            ->icon('heroicon-m-calendar-days')
                            ->placeholder('Unknown'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);

    }
}
