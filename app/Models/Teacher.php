<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    protected $fillable = [

        'user_id',
        'profile_photo',
        'employee_no',
        'phone',
        'address',

    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (blank($this->profile_photo)) {
            return null;
        }

        if ((string) config('filament.default_filesystem_disk', 'local') === 'public') {
            return Storage::disk('public')->url($this->profile_photo);
        }

        return route('teachers.profile-photo', ['teacher' => $this]);
    }

    /**
     * @return BelongsToMany<School, $this>
     */
    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(
            School::class,
            'school_teacher'
        )->withTimestamps();
    }

    /**
     * @return BelongsToMany<LearningClass, $this>
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningClass::class,
            'learning_class_teacher',
            'teacher_id',
            'learning_class_id'
        )
            ->withTimestamps();
    }

    /**
     * @return HasMany<Student, $this>
     */
    public function introducedStudents(): HasMany
    {
        return $this->hasMany(Student::class, 'introduced_by_teacher_id');
    }

    /**
     * @param  array<int, int>|null  $schoolIds
     */
    public function introducedStudentsCount(?array $schoolIds = null): int
    {
        return $this->introducedStudents()
            ->when($schoolIds !== null, fn ($query) => $query->whereHas(
                'enrollments',
                fn ($enrollment) => $enrollment->whereIn('school_id', $schoolIds),
            ))
            ->count();
    }

    /**
     * @return HasMany<Lesson, $this>
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(
            Lesson::class,
            'teacher_id'
        );
    }

    /**
     * @return HasMany<Quiz, $this>
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(
            Quiz::class,
            'teacher_id'
        );
    }

    /**
     * @return HasMany<TeacherCalendarNote, $this>
     */
    public function calendarNotes(): HasMany
    {
        return $this->hasMany(TeacherCalendarNote::class);
    }
}
