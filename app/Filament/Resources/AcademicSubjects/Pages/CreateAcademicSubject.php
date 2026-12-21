<?php

namespace App\Filament\Resources\AcademicSubjects\Pages;

use App\Filament\Resources\AcademicGrades\AcademicGradeResource;
use App\Filament\Resources\AcademicSubjects\AcademicSubjectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAcademicSubject extends CreateRecord
{
    protected static string $resource = AcademicSubjectResource::class;

    protected function getRedirectUrl(): string
    {
        if (request()->filled('academic_grade_id')) {
            return AcademicGradeResource::getUrl('view', [
                'record' => request('academic_grade_id'),
            ]);
        }

        return parent::getRedirectUrl();
    }
}
