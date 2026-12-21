<?php

namespace App\Filament\Resources\AcademicSubjects\Schemas;

use App\Models\AcademicGrade;
use App\Models\AcademicSubject;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class AcademicSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_grade_id')
                    ->label('Grade')
                    ->options(
                        AcademicGrade::query()
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->default(fn () => request()->get('academic_grade_id'))
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Subject Name')
                    ->placeholder('e.g. Mathematics')
                    ->required()
                    ->maxLength(255)
                    ->rules(function (Get $get, ?AcademicSubject $record): array {
                        $rule = Rule::unique('academic_subjects', 'name')
                            ->where(
                                fn ($query) => $query->where(
                                    'academic_grade_id',
                                    $get('academic_grade_id')
                                )
                            );

                        if ($record) {
                            $rule->ignore($record->getKey(), $record->getKeyName());
                        }

                        return [$rule];
                    }),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
