<?php

namespace App\Filament\Resources\PastPapers\Schemas;

use App\Models\AcademicGrade;
use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PastPaperForm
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
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('academic_subject_id', null)),

                Select::make('academic_subject_id')
                    ->label('Subject')
                    ->options(function (Get $get): array {
                        return AcademicSubject::query()
                            ->when(
                                $get('academic_grade_id'),
                                fn ($query, $gradeId) => $query->where('academic_grade_id', $gradeId)
                            )
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all();
                    })
                    ->default(fn () => request()->get('academic_subject_id'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('academic_language_id', null))
                    ->disabled(fn (Get $get): bool => blank($get('academic_grade_id'))),

                Select::make('academic_language_id')
                    ->label('Language / Medium')
                    ->options(function (Get $get): array {
                        return AcademicLanguage::query()
                            ->when(
                                $get('academic_subject_id'),
                                fn ($query, $subjectId) => $query->where('academic_subject_id', $subjectId)
                            )
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all();
                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(fn (Get $get): bool => blank($get('academic_subject_id'))),

                TextInput::make('title')
                    ->label('Paper Title')
                    ->placeholder('e.g. 2024 Final Examination Paper')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('year')
                    ->label('Year')
                    ->numeric()
                    ->integer()
                    ->minValue(1900)
                    ->maxValue(2100),

                TextInput::make('exam_type')
                    ->label('Exam Type')
                    ->placeholder('e.g. Final, Trial, Midterm')
                    ->maxLength(100),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(2)
                    ->maxLength(1000)
                    ->columnSpanFull(),

                FileUpload::make('file_path')
                    ->label('Paper File (PDF or Word)')
                    ->disk('public')
                    ->directory('past-papers')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(51200)
                    ->storeFileNamesIn('original_name')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
            ])
            ->columns(2);
    }
}
