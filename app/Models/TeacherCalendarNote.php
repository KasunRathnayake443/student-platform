<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherCalendarNote extends Model
{
    protected $fillable = [
        'teacher_id',
        'note_date',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'note_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Teacher, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
