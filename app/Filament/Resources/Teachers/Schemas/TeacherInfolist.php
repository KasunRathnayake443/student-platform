<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Models\Teacher;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class TeacherInfolist
{
    /**
     * @param  array<int, int>|null  $schoolIds
     */
    public static function configure(Schema $schema, ?array $schoolIds = null): Schema
    {

        return $schema
            ->components([
                Section::make('Teacher Profile')
                    ->description('Personal details and contact information.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        ImageEntry::make('profile_photo')
                            ->label('Profile Picture')
                            ->circular()
                            ->imageSize(96)
                            ->defaultImageUrl(fn (Teacher $record): string => 'https://ui-avatars.com/api/?name='.urlencode($record->user->name ?? 'Teacher').'&background=DBEAFE&color=1D4ED8')
                            ->columnSpanFull(),

                        TextEntry::make('user.name')
                            ->label('Teacher Name')
                            ->size(TextSize::Large)
                            ->weight(FontWeight::Bold)
                            ->placeholder('Not provided'),

                        TextEntry::make('user.email')
                            ->label('Email')
                            ->icon('heroicon-m-envelope')
                            ->copyable()
                            ->placeholder('Not provided'),

                        TextEntry::make('employee_no')
                            ->label('Employee Number')
                            ->badge()
                            ->color('gray')
                            ->placeholder('Not assigned'),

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
                    ->description('Schools and referral impact for this teacher.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        TextEntry::make('schools.name')
                            ->label('Assigned Schools')
                            ->badge()
                            ->color('info')
                            ->separator(', ')
                            ->placeholder('No schools assigned'),

                        TextEntry::make('introduced_students_count')
                            ->label('Students Introduced')
                            ->getStateUsing(fn (Teacher $record): int => $record->introducedStudentsCount($schoolIds))
                            ->badge()
                            ->color('success'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Introduced Students')
                    ->description('Students referred by this teacher.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        RepeatableEntry::make('introducedStudents')
                            ->hiddenLabel()
                            ->getStateUsing(fn (Teacher $record) => $record->introducedStudents()
                                ->with('user')
                                ->when($schoolIds !== null, fn ($query) => $query->whereHas(
                                    'enrollments',
                                    fn ($enrollment) => $enrollment->whereIn('school_id', $schoolIds),
                                ))
                                ->orderBy('id')
                                ->get())
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Student Name')
                                    ->icon('heroicon-m-user')
                                    ->placeholder('Unnamed student'),

                                TextEntry::make('user.email')
                                    ->label('Email')
                                    ->icon('heroicon-m-envelope')
                                    ->copyable()
                                    ->placeholder('No email'),
                            ])
                            ->columns(2)
                            ->placeholder('No students introduced yet.')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),
            ]);

    }
}
