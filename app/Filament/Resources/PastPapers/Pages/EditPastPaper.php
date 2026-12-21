<?php

namespace App\Filament\Resources\PastPapers\Pages;

use App\Filament\Resources\PastPapers\PastPaperResource;
use Filament\Resources\Pages\EditRecord;

class EditPastPaper extends EditRecord
{
    protected static string $resource = PastPaperResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['academic_grade_id'] = $this->getRecord()->subject?->academic_grade_id;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['academic_grade_id']);

        return $data;
    }
}
