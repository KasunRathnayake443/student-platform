<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaytimeTransaction extends Model
{
    public const TYPE_QUIZ_REWARD = 'quiz_reward';

    public const TYPE_GAME_HOLD = 'game_hold';

    public const TYPE_GAME_REFUND = 'game_refund';

    protected $fillable = [
        'student_id',
        'minutes',
        'type',
        'description',
        'source_type',
        'source_id',
    ];

    protected $casts = [
        'minutes' => 'integer',
        'source_id' => 'integer',
    ];

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function isEarned(): bool
    {
        return $this->minutes > 0;
    }
}
