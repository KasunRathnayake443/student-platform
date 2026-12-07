<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArcadeSession extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_FINISHED = 'finished';

    public const STATUS_ABANDONED = 'abandoned';

    protected $fillable = [
        'student_id',
        'game_key',
        'status',
        'score',
        'rounds',
        'reserved_minutes',
        'used_minutes',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'rounds' => 'array',
        'reserved_minutes' => 'integer',
        'used_minutes' => 'integer',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function totalRounds(): int
    {
        return count($this->rounds ?? []);
    }
}
