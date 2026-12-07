<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    protected $fillable = [

        'user_id',

        'parent_id',

        'introduced_by_teacher_id',

        'profile_photo',

        'admission_no',

        'date_of_birth',

        'gender',

        'phone',

        'address',

        'parent_name',

        'parent_phone',

        'parent_email',

    ];

    /*
    |--------------------------------------------------------------------------
    | User Account
    |--------------------------------------------------------------------------
    */

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {

        return $this->belongsTo(User::class);

    }

    /**
     * The parent account linked to this student, if one exists.
     *
     * @return BelongsTo<User, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * @return BelongsTo<Teacher, $this>
     */
    public function introducedByTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'introduced_by_teacher_id');
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (blank($this->profile_photo)) {
            return null;
        }

        if ((string) config('filament.default_filesystem_disk', 'local') === 'public') {
            return Storage::disk('public')->url($this->profile_photo);
        }

        return route('students.profile-photo', ['student' => $this]);
    }

    /*
    |--------------------------------------------------------------------------
    | School / Grade Enrollments
    |--------------------------------------------------------------------------
    */

    public function enrollments(): HasMany
    {

        return $this->hasMany(StudentEnrollment::class);

    }

    /*
    |--------------------------------------------------------------------------
    | Latest Enrollment
    |--------------------------------------------------------------------------
    |
    | Kept for compatibility with existing Filament pages.
    |
    */

    public function currentEnrollment(): HasOne
    {

        return $this->hasOne(StudentEnrollment::class)

            ->latestOfMany();

    }

    /*
    |--------------------------------------------------------------------------
    | All Schools
    |--------------------------------------------------------------------------
    |
    | A student can belong to multiple schools.
    |
    */

    public function schools(): BelongsToMany
    {

        return $this->belongsToMany(

            School::class,

            'student_enrollments',

            'student_id',

            'school_id'

        )
            ->withPivot([

                'grade_id',

                'academic_year',

                'status',

            ])
            ->withTimestamps();

    }

    /*
    |--------------------------------------------------------------------------
    | All Grades
    |--------------------------------------------------------------------------
    |
    | A student can belong to multiple grades.
    |
    */

    public function grades(): BelongsToMany
    {

        return $this->belongsToMany(

            Grade::class,

            'student_enrollments',

            'student_id',

            'grade_id'

        )
            ->withPivot([

                'school_id',

                'academic_year',

                'status',

            ])
            ->withTimestamps();

    }

    /*
    |--------------------------------------------------------------------------
    | Learning Classes
    |--------------------------------------------------------------------------
    |
    | A student can belong to multiple learning classes.
    |
    */

    public function classes(): BelongsToMany
    {

        return $this->belongsToMany(

            LearningClass::class,

            'class_student',

            'student_id',

            'learning_class_id'

        )
            ->withPivot(

                'student_enrollment_id'

            )
            ->withTimestamps();

    }

    /*
    |--------------------------------------------------------------------------
    | Enrollment Records With Classes
    |--------------------------------------------------------------------------
    */

    public function enrollmentClasses(): HasMany
    {
        return $this->hasMany(
            StudentEnrollment::class
        );
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(
            QuizAttempt::class,
            'student_id'
        );
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(
            AssignmentSubmission::class,
            'student_id'
        );
    }

    /**
     * The parent/guardian email address, if one was recorded.
     */
    public function parentEmailAddress(): ?string
    {
        $email = trim((string) $this->parent_email);

        return $email === '' ? null : $email;
    }

    public function calendarNotes(): HasMany
    {
        return $this->hasMany(
            CalendarNote::class,
            'student_id'
        );
    }

    /**
     * @return HasMany<SubscriptionPayment, $this>
     */
    public function subscriptionPayments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class)->latest('paid_at')->latest('id');
    }

    /**
     * @return HasMany<PlaytimeTransaction, $this>
     */
    public function playtimeTransactions(): HasMany
    {
        return $this->hasMany(PlaytimeTransaction::class, 'student_id');
    }

    /**
     * @return HasMany<ArcadeSession, $this>
     */
    public function arcadeSessions(): HasMany
    {
        return $this->hasMany(ArcadeSession::class, 'student_id');
    }

    /**
     * The number of arcade minutes this student has available to play.
     */
    public function playtimeBalanceMinutes(): int
    {
        return max(0, (int) $this->playtimeTransactions()->sum('minutes'));
    }

    /**
     * Determine dashboard tier based on date_of_birth.
     * Returns: 'kids' | 'junior' | 'senior'
     */
    public function getAgeTier(): string
    {
        if (! $this->date_of_birth) {
            return 'senior';
        }

        $age = Carbon::parse($this->date_of_birth)->age;

        return match (true) {
            $age <= 10 => 'kids',    // Age 5 to 10 -> Kids Dashboard
            $age <= 15 => 'junior',  // Age 11 to 15 -> Teens Dashboard
            default => 'senior',  // Age 16+ -> Seniors Dashboard
        };
    }
}
