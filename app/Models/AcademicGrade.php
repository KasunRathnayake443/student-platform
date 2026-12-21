<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\Storage;

class AcademicGrade extends Model
{
    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Database cascades remove subjects and papers without firing their
        // model events, so remove the physical files here.
        static::deleting(function (AcademicGrade $grade): void {
            foreach ($grade->subjects()->get() as $subject) {
                foreach ($subject->pastPapers()->get() as $paper) {
                    if ($paper->file_path) {
                        Storage::disk('public')->delete($paper->file_path);
                    }
                }
            }
        });
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(AcademicSubject::class)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function pastPapers(): HasManyThrough
    {
        return $this->hasManyThrough(
            PastPaper::class,
            AcademicSubject::class,
            'academic_grade_id',
            'academic_subject_id'
        );
    }
}
