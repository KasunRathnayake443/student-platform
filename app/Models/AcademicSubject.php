<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AcademicSubject extends Model
{
    protected $fillable = [
        'academic_grade_id',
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
        // Database cascades remove paper rows without firing their model
        // events, so remove the physical files here.
        static::deleting(function (AcademicSubject $subject): void {
            foreach ($subject->pastPapers()->get() as $paper) {
                if ($paper->file_path) {
                    Storage::disk('public')->delete($paper->file_path);
                }
            }
        });
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(AcademicGrade::class, 'academic_grade_id');
    }

    public function languages(): HasMany
    {
        return $this->hasMany(AcademicLanguage::class)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function pastPapers(): HasMany
    {
        return $this->hasMany(PastPaper::class)
            ->orderBy('year', 'desc')
            ->orderBy('sort_order')
            ->orderBy('title');
    }

    /**
     * Learning classes that can access this subject's past papers.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<LearningClass, $this>
     */
    public function learningClasses(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            LearningClass::class,
            'academic_subject_learning_class',
            'academic_subject_id',
            'learning_class_id'
        )->withTimestamps();
    }
}
