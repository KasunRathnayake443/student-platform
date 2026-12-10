<?php

namespace App\Filament\Student\Pages;

use App\Models\Student;
use App\Services\ArcadeGameCatalog;
use App\Services\ArcadePlaytimeService;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Arcade extends Page
{
    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.student.pages.arcade';

    protected static ?string $slug = 'arcade';

    protected static bool $shouldRegisterNavigation = false;

    public ?Student $student = null;

    public string $tier = 'junior';

    public int $playtimeMinutes = 0;

    /** @var array<string, array<string, mixed>> */
    public array $games = [];

    /** @var array<string, int> */
    public array $bestScores = [];

    /** @var array<string, mixed>|null */
    public ?array $gameConfig = null;

    public ?int $sessionId = null;

    /** @var array<string, mixed>|null */
    public ?array $result = null;

    public string $notice = '';

    public function mount(): void
    {
        $user = Auth::user();
        $student = $user?->student;

        if (! $student instanceof Student) {
            $this->redirect('/student');

            return;
        }

        $this->student = $student;
        $this->tier = $student->getAgeTier();
        $this->games = ArcadeGameCatalog::all();
        $this->bestScores = $this->loadBestScores($student);

        $service = app(ArcadePlaytimeService::class);
        $this->playtimeMinutes = $service->balance($student);

        $gameKey = trim((string) request()->query('game'));

        if ($gameKey === '') {
            return;
        }

        $game = ArcadeGameCatalog::find($gameKey);

        if (! $game || ! $game['available']) {
            $this->notice = 'That game is not ready yet. Try Element Bubble Blaster!';

            return;
        }

        try {
            $session = $service->resumeOrStartSession($student, $gameKey);
        } catch (ValidationException $exception) {
            $this->notice = collect($exception->errors())->flatten()->first()
                ?? 'You need more play time to start this game. Pass a quiz to earn 10 minutes!';

            return;
        }

        $this->sessionId = (int) $session->getKey();
        $this->playtimeMinutes = $service->balance($student);

        $this->gameConfig = [
            ...$game,
            'session' => $this->sessionId,
            'balance' => $this->playtimeMinutes,
            'best' => $service->bestScore($student, $gameKey),
            'index_url' => static::getUrl(),
            'dashboard_url' => Dashboard::getUrl(),
        ];
    }

    /**
     * Called by the game canvas (via Livewire) when all rounds are complete.
     *
     * @param  array<int, int|float|string>  $rounds
     */
    public function completeGame(int $score = 0, array $rounds = [], int $seconds = 0): void
    {
        if (! $this->student instanceof Student || ! $this->sessionId) {
            return;
        }

        $service = app(ArcadePlaytimeService::class);

        $session = $this->student->arcadeSessions()
            ->whereKey($this->sessionId)
            ->first();

        if (! $session) {
            $this->sessionId = null;
            $this->gameConfig = null;

            return;
        }

        $game = ArcadeGameCatalog::find($session->game_key) ?? [
            'key' => $session->game_key,
            'title' => 'Arcade Game',
            'emoji' => '🎮',
            'goal' => 500,
        ];

        $previousBest = $service->bestScore($this->student, $session->game_key);

        // Ignore absurd values if a score is tampered with in the browser.
        $roundCount = max((int) ($game['rounds'] ?? ArcadeGameCatalog::ROUNDS_PER_GAME), count($rounds));
        $score = max(0, min((int) $game['goal'] * $roundCount * 4, $score));

        $session = $service->finishSession($session, $score, $rounds);

        $this->playtimeMinutes = $service->balance($this->student);

        $this->result = [
            'game_key' => $game['key'],
            'title' => $game['title'],
            'emoji' => $game['emoji'],
            'score' => (int) $session->score,
            'rounds' => $session->rounds ?? [],
            'used_minutes' => (int) $session->used_minutes,
            'reserved_minutes' => (int) $session->reserved_minutes,
            'best' => max($previousBest, (int) $session->score),
            'is_new_best' => (int) $session->score > $previousBest,
            'playtime_minutes' => $this->playtimeMinutes,
        ];

        $this->gameConfig = null;
        $this->sessionId = null;
        $this->notice = '';

        $this->bestScores = $this->loadBestScores($this->student);
    }

    /**
     * @return array<string, int>
     */
    protected function loadBestScores(Student $student): array
    {
        return $student->arcadeSessions()
            ->where('status', 'finished')
            ->selectRaw('game_key, MAX(score) as best_score')
            ->groupBy('game_key')
            ->pluck('best_score', 'game_key')
            ->map(fn ($score): int => (int) $score)
            ->all();
    }

    public function getTitle(): string
    {
        return 'Arcade';
    }
}
