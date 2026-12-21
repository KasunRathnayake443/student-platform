<?php

namespace App\Filament\Resources\AcademicGrades\Pages;

use App\Filament\Resources\AcademicLanguages\AcademicLanguageResource;
use App\Filament\Resources\AcademicGrades\AcademicGradeResource;
use App\Filament\Resources\PastPapers\PastPaperResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicGrades extends ListRecords
{
    protected static string $resource = AcademicGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Grade')
                ->icon('heroicon-o-plus'),

            Action::make('allPapers')
                ->label('All Past Papers')
                ->icon('heroicon-o-document-text')
                ->url(PastPaperResource::getUrl('index'))
                ->color('gray'),

            Action::make('languages')
                ->label('Manage Languages')
                ->icon('heroicon-o-language')
                ->url(AcademicLanguageResource::getUrl('index'))
                ->color('gray'),
        ];
    }
}
