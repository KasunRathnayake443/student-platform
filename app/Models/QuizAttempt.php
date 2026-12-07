<?php

namespace App\Models;

use App\Services\ArcadePlaytimeService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'student_id',
        'attempt_number',
        'started_at',
        'expires_at',
        'completed_at',
        'score',
        'percentage',
        'is_passed',
        'status',
        'ai_analysis',
        'ai_analysis_status',
        'ai_analysis_error',
        'ai_analysis_generated_at',
    ];

    protected $casts = [
        'attempt_number' => 'integer',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'decimal:2',
        'percentage' => 'decimal:2',
        'is_passed' => 'boolean',
        'ai_analysis' => 'array',
        'ai_analysis_generated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return BelongsTo<Quiz, $this>
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Timer & Expiration Helpers
    |--------------------------------------------------------------------------
    */

    public function isTimeExpired(): bool
    {
        if ($this->expires_at === null) {
            return false;
        }

        return now()->gte($this->expires_at);
    }

    public function getRemainingSeconds(): ?int
    {
        if ($this->expires_at === null) {
            return null; // Unlimited time
        }

        if ($this->isFinished()) {
            return 0;
        }

        $remaining = now()->diffInSeconds($this->expires_at, false);

        return max(0, (int) $remaining);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['submitted', 'time_expired', 'abandoned'], true);
    }

    public function hasAiAnalysis(): bool
    {
        return is_array($this->ai_analysis) && $this->ai_analysis !== [];
    }

    public function autoSubmitIfExpired(): bool
    {
        if ($this->status === 'in_progress' && $this->isTimeExpired()) {
            $this->submit('time_expired');

            return true;
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Answer Recording (Continuous Progress Saving)
    |--------------------------------------------------------------------------
    */

    public function recordAnswer(int $questionId, ?int $optionId): ?QuizAttemptAnswer
    {
        // If already completed or expired, auto-submit and deny further changes
        if ($this->isFinished() || $this->isTimeExpired()) {
            $this->autoSubmitIfExpired();

            return null;
        }

        $isCorrect = false;
        $pointsAwarded = 0;

        if ($optionId) {
            // Single query: option + owning question (validates question & option together).
            $option = QuizQuestionOption::query()
                ->whereKey($optionId)
                ->where('quiz_question_id', $questionId)
                ->with('question:id,quiz_id,points')
                ->first();

            if (! $option || (int) $option->question?->quiz_id !== (int) $this->quiz_id) {
                return null;
            }

            if ($option->is_correct) {
                $isCorrect = true;
                $pointsAwarded = $option->question->points;
            }
        } elseif (! QuizQuestion::where('quiz_id', $this->quiz_id)->whereKey($questionId)->exists()) {
            return null;
        }

        return QuizAttemptAnswer::updateOrCreate(
            [
                'quiz_attempt_id' => $this->id,
                'quiz_question_id' => $questionId,
            ],
            [
                'quiz_question_option_id' => $optionId,
                'is_correct' => $isCorrect,
                'points_awarded' => $pointsAwarded,
            ]
        );
    }

    /**
     * Mark a question's answer as revealed for instant-feedback quizzes.
     * The selected option is left untouched — only the reveal timestamp is set.
     */
    public function revealAnswer(int $questionId): ?QuizAttemptAnswer
    {
        if ($this->isFinished() || $this->isTimeExpired()) {
            $this->autoSubmitIfExpired();

            return null;
        }

        $questionExists = QuizQuestion::query()
            ->where('quiz_id', $this->quiz_id)
            ->whereKey($questionId)
            ->exists();

        if (! $questionExists) {
            return null;
        }

        return QuizAttemptAnswer::updateOrCreate(
            [
                'quiz_attempt_id' => $this->id,
                'quiz_question_id' => $questionId,
            ],
            [
                'revealed_at' => now(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Submission & Auto-Grading
    |--------------------------------------------------------------------------
    */

    public function submit(string $status = 'submitted'): self
    {
        return DB::transaction(function () use ($status) {
            $quiz = $this->quiz()->with('questions.options')->first();

            // Evaluate all questions
            $totalPointsEarned = 0;
            $totalPossiblePoints = 0;

            foreach ($quiz->questions as $question) {
                $totalPossiblePoints += $question->points;

                $answer = $this->answers()->where('quiz_question_id', $question->id)->first();

                if ($answer && $answer->quiz_question_option_id) {
                    $option = $question->options->firstWhere('id', $answer->quiz_question_option_id);
                    $isCorrect = $option ? (bool) $option->is_correct : false;
                    $points = $isCorrect ? $question->points : 0;

                    $answer->update([
                        'is_correct' => $isCorrect,
                        'points_awarded' => $points,
                    ]);

                    $totalPointsEarned += $points;
                } else {
                    // Record unattempted answer record if missing
                    QuizAttemptAnswer::updateOrCreate(
                        [
                            'quiz_attempt_id' => $this->id,
                            'quiz_question_id' => $question->id,
                        ],
                        [
                            'quiz_question_option_id' => null,
                            'is_correct' => false,
                            'points_awarded' => 0,
                        ]
                    );
                }
            }

            $percentage = $totalPossiblePoints > 0
                ? round(($totalPointsEarned / $totalPossiblePoints) * 100, 2)
                : 0;

            $isPassed = $percentage >= $quiz->passing_percentage;

            $this->update([
                'score' => $totalPointsEarned,
                'percentage' => $percentage,
                'is_passed' => $isPassed,
                'completed_at' => now(),
                'status' => $status,
            ]);

            if ($isPassed) {
                app(ArcadePlaytimeService::class)->awardForPassedAttempt($this);
            }

            return $this;
        });
    }
}
