<?php

namespace App\Models;

use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passkeys\PasskeyAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    use HasFactory, HasRoles, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Determine which Filament panels this user can access.
     * - admin panel: super_admin only
     * - school-admin panel: school_admin role
     * - student panel: student role (has a linked Student record)
     * - teacher panel: teacher role (has a linked Teacher record)
     * - parent panel: parent role (has one or more linked Student records)
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->hasRole('super_admin'),
            'school-admin' => $this->hasRole('school_admin'),
            'student' => $this->hasRole('student') || $this->student()->exists(),
            'teacher' => $this->hasRole('teacher') || $this->teacher()->exists(),
            'parent' => $this->hasRole('parent'),
            default => false,
        };
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(
            School::class
        )
            ->withTimestamps();
    }

    public function learningClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningClass::class,
            'class_student'
        )
            ->withPivot('student_enrollment_id')
            ->withTimestamps();
    }

    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class, 'student_id');
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Students linked to this parent account.
     *
     * @return HasMany<Student, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    public function schoolAdmin(): HasOne
    {
        return $this->hasOne(
            SchoolAdmin::class
        );
    }

    public function receivedNotifications(): BelongsToMany
    {
        return $this->belongsToMany(
            Notification::class,
            'notification_recipients',
            'recipient_id',
            'notification_id'
        )
            ->withPivot(['id', 'is_read', 'read_at'])
            ->withTimestamps();
    }

    public function sentNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'sender_id');
    }

    /**
     * @return HasOne<Teacher, $this>
     */
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Get the user's initials for avatar display.
     */
    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->implode('');
    }
}
