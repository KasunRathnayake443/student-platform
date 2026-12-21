<?php

namespace App\Filament\Resources\AcademicLanguages\Schemas;

use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class AcademicLanguageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_subject_id')
                    ->label('Subject')
                    ->options(
                        AcademicSubject::query()
                            ->with('grade')
                            ->orderBy('academic_grade_id')
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (AcademicSubject $subject) => [
                                $subject->getKey() => ($subject->grade?->name
                                    ? $subject->grade->name.' — '
                                    : '').$subject->name,
                            ])
                    )
                    ->default(fn () => request()->get('academic_subject_id'))
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Language / Medium')
                    ->placeholder('e.g. English, Sinhala, Tamil')
                    ->required()
                    ->maxLength(255)
                    ->rules(function (Get $get, ?AcademicLanguage $record): array {
                        $subjectId = $get('academic_subject_id') ?: $record?->academic_subject_id;
                        $rule = Rule::unique('academic_languages', 'name')
                            ->where(fn ($query) => $query->where('academic_subject_id', $subjectId));

                        if ($record) {
                            $rule->ignore($record->getKey());
                        }

                        return [$rule];
                    }),

                TextInput::make('code')
                    ->label('Code')
                    ->placeholder('e.g. en')
                    ->maxLength(10)
                    ->nullable()
                    ->rules(function (Get $get, ?AcademicLanguage $record): array {
                        $subjectId = $get('academic_subject_id') ?: $record?->academic_subject_id;
                        $rule = Rule::unique('academic_languages', 'code')
                            ->where(fn ($query) => $query->where('academic_subject_id', $subjectId));

                        if ($record) {
                            $rule->ignore($record->getKey());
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
