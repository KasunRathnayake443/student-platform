<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AcademicLanguage extends Model
{
    protected $fillable = [
        'academic_subject_id',
        'name',
        'code',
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
        static::deleting(function (AcademicLanguage $language): void {
            foreach ($language->pastPapers()->get() as $paper) {
                if ($paper->file_path) {
                    Storage::disk('public')->delete($paper->file_path);
                }
            }
        });
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(AcademicSubject::class, 'academic_subject_id');
    }

    public function pastPapers(): HasMany
    {
        return $this->hasMany(PastPaper::class);
    }
}
