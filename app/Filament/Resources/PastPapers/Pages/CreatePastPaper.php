<?php

namespace App\Filament\Resources\PastPapers\Pages;

use App\Filament\Resources\AcademicSubjects\AcademicSubjectResource;
use App\Filament\Resources\PastPapers\PastPaperResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePastPaper extends CreateRecord
{
    protected static string $resource = PastPaperResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Grade is only used to filter the Subject select; it is not stored
        // directly on the paper (it is reached through the subject).
        unset($data['academic_grade_id']);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        if (request()->filled('academic_subject_id')) {
            return AcademicSubjectResource::getUrl('view', [
                'record' => request('academic_subject_id'),
            ]);
        }

        return parent::getRedirectUrl();
    }
}
