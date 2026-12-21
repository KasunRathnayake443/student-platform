<?php

namespace App\Filament\Resources\AcademicLanguages\Pages;

use App\Filament\Resources\AcademicLanguages\AcademicLanguageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicLanguages extends ListRecords
{
    protected static string $resource = AcademicLanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
