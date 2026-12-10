<?php

use App\Filament\Student\Pages\Arcade;
use App\Filament\Student\Pages\Dashboard;
use App\Models\ArcadeSession;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\User;
use App\Services\ArcadeGameCatalog;
use App\Services\ArcadePlaytimeService;
use Database\Seeders\PlatformSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlatformSeeder::class);
    Filament::setCurrentPanel(Filament::getPanel('student'));

    $this->user = User::where('email', 'student9@example.com')->firstOrFail();
    $this->student = Student::where('user_id', $this->user->getKey())->firstOrFail();
});

function passQuizFor(Student $student, Quiz $quiz, int $attemptNumber = 1): QuizAttempt
{
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->getKey(),
        'student_id' => $student->getKey(),
        'attempt_number' => $attemptNumber,
        'started_at' => now()->subMinutes(5),
        'expires_at' => now()->addMinutes(25),
        'status' => 'in_progress',
    ]);

    foreach ($quiz->questions as $question) {
        $correctOption = $question->options->firstWhere('is_correct', true);
        $attempt->recordAnswer($question->getKey(), $correctOption->getKey());
    }

    $attempt->submit();

    return $attempt->refresh();
}

test('passing a quiz awards ten minutes once per quiz', function () {
    $student = $this->student;

    $quizA = Quiz::with('questions.options')->firstOrFail();
    $quizB = Quiz::with('questions.options')
        ->whereKeyNot($quizA->getKey())
        ->firstOrFail();

    $attempt = passQuizFor($student, $quizA);

    expect($attempt->is_passed)->toBeTrue()
        ->and($student->playtimeBalanceMinutes())->toBe(10);

    // Retaking and passing the same quiz must not farm more play time.
    passQuizFor($student, $quizA, 2);

    expect($student->playtimeBalanceMinutes())->toBe(10);

    // A different passed quiz adds another ten minutes.
    passQuizFor($student, $quizB);

    expect($student->playtimeBalanceMinutes())->toBe(20);
});

test('an arcade game cannot start without enough play time', function () {
    $component = Livewire::withQueryParams(['game' => 'bubbles'])
        ->actingAs($this->user)
        ->test(Arcade::class)
        ->assertSet('gameConfig', null)
        ->assertSee('need at least 9 minutes', false);

    expect(ArcadeSession::query()->count())->toBe(0);
});

test('starting a game reserves play time and finishing it saves the score and refunds unused time', function () {
    $student = $this->student;

    app(ArcadePlaytimeService::class)->awardQuizMinutes($student->getKey(), 999, 'Test Quiz');

    $component = Livewire::withQueryParams(['game' => 'bubbles'])
        ->actingAs($this->user)
        ->test(Arcade::class)
        ->assertSee('Element Bubble Blaster');

    $session = ArcadeSession::query()->firstOrFail();

    expect($session->status)->toBe(ArcadeSession::STATUS_IN_PROGRESS)
        ->and($session->reserved_minutes)->toBe(ArcadeGameCatalog::reservedMinutesFor(40, 13))
        ->and($student->fresh()->playtimeBalanceMinutes())->toBe(1);

    $this->travel(20)->seconds();

    $component
        ->call('completeGame', 150, [60, 50, 40], 120)
        ->assertSet('result.score', 150)
        ->assertSee('Great game!');

    $session->refresh();

    expect($session->status)->toBe(ArcadeSession::STATUS_FINISHED)
        ->and($session->score)->toBe(150)
        ->and($session->rounds)->toBe([60, 50, 40])
        ->and($session->used_minutes)->toBe(1)
        ->and($session->finished_at)->not->toBeNull()
        ->and($student->fresh()->playtimeBalanceMinutes())->toBe(9);
});

test('a thirteen round bubbles game keeps every round score', function () {
    $student = $this->student;

    app(ArcadePlaytimeService::class)->awardQuizMinutes($student->getKey(), 999, 'Test Quiz');

    $component = Livewire::withQueryParams(['game' => 'bubbles'])
        ->actingAs($this->user)
        ->test(Arcade::class);

    $rounds = range(10, 130, 10);

    $this->travel(20)->seconds();

    $component->call('completeGame', array_sum($rounds), $rounds, 120);

    $session = ArcadeSession::query()->firstOrFail();

    expect($session->rounds)->toHaveCount(13)
        ->and($session->rounds)->toBe($rounds)
        ->and($session->score)->toBe(array_sum($rounds));
});

test('finishing the same session twice does not refund twice', function () {
    $student = $this->student;

    app(ArcadePlaytimeService::class)->awardQuizMinutes($student->getKey(), 999, 'Test Quiz');

    $component = Livewire::withQueryParams(['game' => 'bubbles'])
        ->actingAs($this->user)
        ->test(Arcade::class);

    $this->travel(20)->seconds();

    $component->call('completeGame', 100, [50, 50, 0], 120);
    $component->call('completeGame', 100, [50, 50, 0], 120);

    expect($student->fresh()->playtimeBalanceMinutes())->toBe(9)
        ->and(ArcadeSession::query()->count())->toBe(1);
});

test('the kids dashboard shows the play zone and play time balance', function () {
    app(ArcadePlaytimeService::class)->awardQuizMinutes($this->student->getKey(), 999, 'Test Quiz');

    Livewire::actingAs($this->user)
        ->test(Dashboard::class)
        ->assertSuccessful()
        ->assertSee('Play Zone')
        ->assertSee('Element Bubble Blaster')
        ->assertSee('10 min');
});

test('the ported arcade games are available and reserved time matches their rounds', function () {
    $games = ArcadeGameCatalog::all();

    expect($games)->toHaveCount(20)
        ->and(array_keys(ArcadeGameCatalog::available()))->toBe([
            'bubbles', 'lander', 'ninja', 'flyer', 'immune',
            'stacker', 'circuit', 'runner', 'sling', 'floatsink',
            'ocean', 'trebuchet', 'monsoon', 'planets', 'morse',
            'lever', 'pizza', 'ice', 'bee', 'memory',
        ])
        ->and($games['bubbles']['rounds'])->toBe(13)
        ->and($games['bubbles']['reserved_minutes'])->toBe(9)
        ->and($games['lander']['rounds'])->toBe(13)
        ->and($games['lander']['reserved_minutes'])->toBe(11)
        ->and($games['ninja']['reserved_minutes'])->toBe(2)
        ->and($games['flyer']['reserved_minutes'])->toBe(3)
        ->and($games['immune']['reserved_minutes'])->toBe(2)
        ->and($games['stacker']['reserved_minutes'])->toBe(3)
        ->and($games['circuit']['reserved_minutes'])->toBe(3)
        ->and($games['runner']['reserved_minutes'])->toBe(3)
        ->and($games['sling']['reserved_minutes'])->toBe(3)
        ->and($games['floatsink']['reserved_minutes'])->toBe(2)
        ->and($games['ocean']['reserved_minutes'])->toBe(3)
        ->and($games['trebuchet']['reserved_minutes'])->toBe(3)
        ->and($games['monsoon']['reserved_minutes'])->toBe(3)
        ->and($games['planets']['reserved_minutes'])->toBe(3)
        ->and($games['morse']['reserved_minutes'])->toBe(3)
        ->and($games['lever']['reserved_minutes'])->toBe(4)
        ->and($games['pizza']['reserved_minutes'])->toBe(3)
        ->and($games['ice']['reserved_minutes'])->toBe(3)
        ->and($games['bee']['reserved_minutes'])->toBe(2)
        ->and($games['memory']['reserved_minutes'])->toBe(3);
});

test('every available game renders a playable canvas config that matches its catalog entry', function () {
    foreach (range(1, 10) as $quizId) {
        app(ArcadePlaytimeService::class)->awardQuizMinutes($this->student->getKey(), 1000 + $quizId, 'Test Quiz');
    }

    foreach (ArcadeGameCatalog::available() as $key => $game) {
        $response = $this->actingAs($this->user)
            ->get('/student/arcade?game='.$key)
            ->assertOk()
            ->assertSee('arc-canvas', false)
            ->assertSee($game['title']);

        preg_match('/id="arcade-game-root"[^>]*data-config="([^"]*)"/s', $response->getContent(), $matches);

        $config = json_decode(html_entity_decode($matches[1] ?? '', ENT_QUOTES), true);

        expect($config)->toBeArray()
            ->and($config['key'] ?? null)->toBe($key)
            ->and($config['rounds'] ?? null)->toBe($game['rounds'])
            ->and($config['seconds'] ?? null)->toBe($game['seconds']);
    }
});

test('the arcade script defines every available game with the shared helpers', function () {
    app(ArcadePlaytimeService::class)->awardQuizMinutes($this->student->getKey(), 999, 'Test Quiz');

    $html = $this->actingAs($this->user)
        ->get('/student/arcade?game=bubbles')
        ->assertOk()
        ->getContent();

    expect($html)->toContain('function segDist')
        ->toContain('function isPrime')
        ->not->toContain('ARCADE_GAMES.');

    foreach (array_keys(ArcadeGameCatalog::available()) as $key) {
        expect($html)->toContain($key.': {');
    }
});

test('the arcade route renders the catalog and the bubble game canvas', function () {
    app(ArcadePlaytimeService::class)->awardQuizMinutes($this->student->getKey(), 999, 'Test Quiz');

    $this->actingAs($this->user)
        ->get('/student/arcade')
        ->assertOk()
        ->assertSee('Soorya Arcade')
        ->assertSee('Ready to play')
        ->assertSee('Element Bubble Blaster')
        ->assertSee('Ocean Food Chain')
        ->assertSee('Inventor Match');

    $this->actingAs($this->user)
        ->get('/student/arcade?game=bubbles')
        ->assertOk()
        ->assertSee('arc-canvas', false)
        ->assertSee('Element Bubble Blaster');

    // The game reads its setup from a JSON data attribute. Blade escapes the
    // attribute once for HTML, so it must decode back into valid JSON.
    $html = $this->actingAs($this->user)
        ->get('/student/arcade?game=bubbles')
        ->getContent();

    preg_match('/id="arcade-game-root"[^>]*data-config="([^"]*)"/s', $html, $matches);

    $config = json_decode(html_entity_decode($matches[1] ?? '', ENT_QUOTES), true);

    expect($config)->toBeArray()
        ->and($config['key'] ?? null)->toBe('bubbles')
        ->and($config['rounds'] ?? null)->toBe(13);
});
