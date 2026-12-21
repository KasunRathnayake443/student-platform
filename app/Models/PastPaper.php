<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PastPaper extends Model
{
    protected $fillable = [
        'academic_subject_id',
        'academic_language_id',
        'title',
        'year',
        'exam_type',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'year' => 'integer',
        'file_size' => 'integer',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Path of a replaced file, removed only after the update succeeds.
     */
    protected ?string $pendingFileDeletion = null;

    protected static function booted(): void
    {
        static::saving(function (PastPaper $paper): void {
            if ($paper->isDirty('file_path') && filled($paper->file_path)) {
                $disk = Storage::disk('public');

                if ($disk->exists($paper->file_path)) {
                    $paper->mime_type = $disk->mimeType($paper->file_path) ?: $paper->mime_type;
                    $paper->file_size = $disk->size($paper->file_path);
                }
            }

            if (blank($paper->original_name)) {
                $paper->original_name = basename((string) $paper->file_path);
            }

            if (blank($paper->title)) {
                $name = pathinfo((string) $paper->original_name, PATHINFO_FILENAME);
                $paper->title = $name !== '' ? $name : (string) $paper->original_name;
            }
        });

        static::updating(function (PastPaper $paper): void {
            $originalPath = $paper->getOriginal('file_path');

            if ($originalPath && $originalPath !== $paper->file_path) {
                $paper->pendingFileDeletion = $originalPath;
            }
        });

        static::updated(function (PastPaper $paper): void {
            if ($paper->pendingFileDeletion) {
                Storage::disk('public')->delete($paper->pendingFileDeletion);
                $paper->pendingFileDeletion = null;
            }
        });

        static::deleted(function (PastPaper $paper): void {
            if ($paper->file_path) {
                Storage::disk('public')->delete($paper->file_path);
            }
        });
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(AcademicSubject::class, 'academic_subject_id');
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(AcademicLanguage::class, 'academic_language_id');
    }

    public function getUrlAttribute(): string
    {
        return route('past-papers.file', ['pastPaper' => $this->id], false);
    }

    public function getFileSizeForDisplayAttribute(): string
    {
        if (! $this->file_size) {
            return '—';
        }

        return round($this->file_size / 1024, 1).' KB';
    }
}
