<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Student Profile')
                    ->description('Personal details and account information.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        ImageEntry::make('profile_photo')
                            ->label('Profile Picture')
                            ->circular()
                            ->imageSize(96)
                            ->defaultImageUrl(fn ($record): string => 'https://ui-avatars.com/api/?name='.urlencode($record->user->name ?? 'Student').'&background=E0E7FF&color=4338CA')
                            ->columnSpanFull(),

                        TextEntry::make('user.name')
                            ->label('Student Name')
                            ->size(TextSize::Large)
                            ->weight(FontWeight::Bold)
                            ->placeholder('Not provided'),

                        TextEntry::make('user.email')
                            ->label('Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->placeholder('Not provided'),

                        TextEntry::make('admission_no')
                            ->label('Admission Number')
                            ->badge()
                            ->color('gray')
                            ->placeholder('Not assigned'),

                        TextEntry::make('gender')
                            ->label('Gender')
                            ->badge()
                            ->color(fn (?string $state): string => match (strtolower((string) $state)) {
                                'male' => 'info',
                                'female' => 'pink',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? ucfirst($state) : 'Not provided')
                            ->placeholder('Not provided'),

                        TextEntry::make('date_of_birth')
                            ->label('Date of Birth')
                            ->date('M j, Y')
                            ->icon('heroicon-m-cake')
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

                Section::make('Enrollment Details')
                    ->description('Current school placement and enrollment status.')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        TextEntry::make('currentEnrollment.school.name')
                            ->label('School')
                            ->icon('heroicon-m-building-office-2')
                            ->placeholder('Not enrolled'),

                        TextEntry::make('currentEnrollment.grade.name')
                            ->label('Grade')
                            ->badge()
                            ->color('info')
                            ->placeholder('Not assigned'),

                        TextEntry::make('currentEnrollment.academic_year')
                            ->label('Academic Year')
                            ->placeholder('Not set'),

                        TextEntry::make('currentEnrollment.status')
                            ->label('Enrollment Status')
                            ->badge()
                            ->color(fn (?string $state): string => match (strtolower((string) $state)) {
                                'active' => 'success',
                                'inactive', 'withdrawn' => 'danger',
                                'pending' => 'warning',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? ucfirst($state) : 'Unknown')
                            ->placeholder('Unknown'),

                        TextEntry::make('introducedByTeacher.user.name')
                            ->label('Introduced By Teacher')
                            ->icon('heroicon-m-user-plus')
                            ->placeholder('Not recorded'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Parent / Guardian')
                    ->description('Primary contact details for the student’s guardian.')
                    ->icon('heroicon-o-users')
                    ->schema([
                        TextEntry::make('parent_name')
                            ->label('Parent Name')
                            ->placeholder('Not provided'),

                        TextEntry::make('parent_phone')
                            ->label('Parent Phone')
                            ->icon('heroicon-m-phone')
                            ->placeholder('Not provided'),

                        TextEntry::make('parent_email')
                            ->label('Parent Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->placeholder('Not provided'),
                    ])
                    ->columns(3)
                    ->collapsible()
                    ->columnSpanFull(),

            ]);
    }
}
