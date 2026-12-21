<?php

namespace App\Filament\Resources\AcademicSubjects\Pages;

use App\Filament\Resources\AcademicSubjects\AcademicSubjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicSubjects extends ListRecords
{
    protected static string $resource = AcademicSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
