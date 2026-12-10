<?php

namespace App\Services;

use App\Models\ArcadeSession;
use App\Models\PlaytimeTransaction;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArcadePlaytimeService
{
    public const MINUTES_PER_PASSED_QUIZ = 10;

    /**
     * Minutes are reserved while a game is open so children cannot start a
     * game without enough play time. Unused time is refunded when they finish.
     */
    public const SOURCE_QUIZ = 'quiz';

    public const SOURCE_ARCADE_SESSION = 'arcade_session';

    public function balance(Student $student): int
    {
        return $student->playtimeBalanceMinutes();
    }

    /**
     * Award play time the first time a student passes a particular quiz.
     * Retaking and passing the same quiz again does not award more time.
     */
    public function awardForPassedAttempt(QuizAttempt $attempt): ?PlaytimeTransaction
    {
        if (! $attempt->is_passed || ! $attempt->quiz_id || ! $attempt->student_id) {
            return null;
        }

        return $this->awardQuizMinutes(
            (int) $attempt->student_id,
            (int) $attempt->quiz_id,
            $attempt->quiz?->title,
        );
    }

    public function awardQuizMinutes(int $studentId, int $quizId, ?string $quizTitle = null): ?PlaytimeTransaction
    {
        $transaction = PlaytimeTransaction::query()->firstOrCreate(
            [
                'student_id' => $studentId,
                'type' => PlaytimeTransaction::TYPE_QUIZ_REWARD,
                'source_type' => self::SOURCE_QUIZ,
                'source_id' => $quizId,
            ],
            [
                'minutes' => self::MINUTES_PER_PASSED_QUIZ,
                'description' => $quizTitle
                    ? 'Quiz passed: '.$quizTitle
                    : 'Quiz passed',
            ],
        );

        return $transaction->wasRecentlyCreated ? $transaction : null;
    }

    /**
     * Re-use a recently started session (for example after a page refresh)
     * instead of charging the child twice for the same game.
     */
    public function resumeOrStartSession(Student $student, string $gameKey): ArcadeSession
    {
        $existing = $student->arcadeSessions()
            ->where('game_key', $gameKey)
            ->where('status', ArcadeSession::STATUS_IN_PROGRESS)
            ->latest('id')
            ->first();

        if ($existing) {
            if ($existing->started_at && $existing->started_at->gt(now()->subMinutes(10))) {
                return $existing;
            }

            $this->abandonSession($existing);
        }

        return $this->startSession($student, $gameKey);
    }

    public function startSession(Student $student, string $gameKey): ArcadeSession
    {
        $game = ArcadeGameCatalog::find($gameKey);

        if (! $game || ! $game['available']) {
            throw ValidationException::withMessages([
                'game' => 'That game is not ready yet. Try Element Bubble Blaster!',
            ]);
        }

        $reservedMinutes = (int) $game['reserved_minutes'];

        return DB::transaction(function () use ($student, $game, $reservedMinutes): ArcadeSession {
            // Lock the student row so two open tabs cannot spend the same
            // play time twice.
            $locked = Student::query()
                ->lockForUpdate()
                ->find($student->getKey());

            $balance = $locked
                ? (int) $locked->playtimeTransactions()->sum('minutes')
                : 0;

            if ($balance < $reservedMinutes) {
                throw ValidationException::withMessages([
                    'game' => sprintf(
                        'You need at least %d minute%s of play time to play %s. Pass a quiz to earn 10 more minutes!',
                        $reservedMinutes,
                        $reservedMinutes === 1 ? '' : 's',
                        $game['title'],
                    ),
                ]);
            }

            /** @var ArcadeSession $session */
            $session = $student->arcadeSessions()->create([
                'game_key' => $game['key'],
                'status' => ArcadeSession::STATUS_IN_PROGRESS,
                'reserved_minutes' => $reservedMinutes,
                'started_at' => now(),
            ]);

            PlaytimeTransaction::query()->create([
                'student_id' => $student->getKey(),
                'minutes' => -$reservedMinutes,
                'type' => PlaytimeTransaction::TYPE_GAME_HOLD,
                'description' => 'Arcade: '.$game['title'],
                'source_type' => self::SOURCE_ARCADE_SESSION,
                'source_id' => $session->getKey(),
            ]);

            return $session;
        });
    }

    /**
     * Finish a session, save the score and refund any play time that was not
     * used. Calling this twice for the same session is a safe no-op.
     *
     * @param  array<int, int|float|string>  $rounds
     */
    public function finishSession(ArcadeSession $session, int $score, array $rounds = []): ArcadeSession
    {
        return DB::transaction(function () use ($session, $score, $rounds): ArcadeSession {
            /** @var ArcadeSession|null $locked */
            $locked = ArcadeSession::query()
                ->lockForUpdate()
                ->find($session->getKey());

            if (! $locked) {
                return $session;
            }

            if (! $locked->isInProgress()) {
                return $locked;
            }

            $score = max(0, min(999_999, $score));

            $game = ArcadeGameCatalog::find($locked->game_key);
            $maxRounds = max(1, (int) ($game['rounds'] ?? ArcadeGameCatalog::ROUNDS_PER_GAME));

            $rounds = array_values(array_slice(array_map(
                fn ($round): int => max(0, min(99_999, (int) $round)),
                $rounds,
            ), 0, $maxRounds));

            $elapsedSeconds = $locked->started_at
                ? max(0, (int) $locked->started_at->diffInSeconds(now()))
                : 0;

            $usedMinutes = (int) min(
                $locked->reserved_minutes,
                max(1, (int) ceil($elapsedSeconds / 60)),
            );

            $refundMinutes = max(0, $locked->reserved_minutes - $usedMinutes);

            $locked->update([
                'status' => ArcadeSession::STATUS_FINISHED,
                'score' => $score,
                'rounds' => $rounds,
                'used_minutes' => $usedMinutes,
                'finished_at' => now(),
            ]);

            if ($refundMinutes > 0) {
                PlaytimeTransaction::query()->firstOrCreate(
                    [
                        'student_id' => $locked->student_id,
                        'type' => PlaytimeTransaction::TYPE_GAME_REFUND,
                        'source_type' => self::SOURCE_ARCADE_SESSION,
                        'source_id' => $locked->getKey(),
                    ],
                    [
                        'minutes' => $refundMinutes,
                        'description' => 'Arcade: unused play time',
                    ],
                );
            }

            return $locked->refresh();
        });
    }

    public function abandonSession(ArcadeSession $session): ArcadeSession
    {
        if (! $session->isInProgress()) {
            return $session;
        }

        $session->update([
            'status' => ArcadeSession::STATUS_ABANDONED,
            'used_minutes' => $session->reserved_minutes,
            'finished_at' => now(),
        ]);

        return $session;
    }

    public function bestScore(Student $student, string $gameKey): int
    {
        return (int) $student->arcadeSessions()
            ->where('game_key', $gameKey)
            ->where('status', ArcadeSession::STATUS_FINISHED)
            ->max('score');
    }
}
