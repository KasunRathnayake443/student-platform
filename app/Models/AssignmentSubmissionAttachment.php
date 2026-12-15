<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmissionAttachment extends Model
{
    protected $fillable = [
        'assignment_submission_id',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'sort_order',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'sort_order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Submission
    |--------------------------------------------------------------------------
    */

    public function submission(): BelongsTo
    {
        return $this->belongsTo(
            AssignmentSubmission::class,
            'assignment_submission_id'
        );
    }

    public function getUrlAttribute(): string
    {
        $path = (string) $this->file_path;

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/storage/')) {
            // Normalize legacy absolute URLs to the current host's /storage path.
            $storagePath = parse_url($path, PHP_URL_PATH);
            if (is_string($storagePath) && str_starts_with($storagePath, '/storage/')) {
                return $storagePath;
            }

            return $path;
        }

        return '/storage/'.ltrim($path, '/');
    }
}
