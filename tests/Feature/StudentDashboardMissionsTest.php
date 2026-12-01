<?php

use App\Filament\Student\Pages\Dashboard;
use App\Models\Assignment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\PlatformSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test("today's missions hides assignments whose deadline has passed", function () {
    $this->travelTo(Carbon::parse('2026-12-01 12:00:00'));

    $this->seed(PlatformSeeder::class);
    Filament::setCurrentPanel(Filament::getPanel('student'));

    $user = User::where('email', 'student9@example.com')->firstOrFail();
    $student = Student::where('user_id', $user->getKey())->firstOrFail();
    $class = $student->classes()->firstOrFail();
    $teacher = Teacher::firstOrFail();

    Assignment::query()->create([
        'learning_class_id' => $class->getKey(),
        'teacher_id' => $teacher->getKey(),
        'title' => 'Expired Mission Assignment',
        'description' => 'Should not appear in Today\'s Missions.',
        'max_score' => 10,
        'availability_type' => 'immediate',
        'allowed_submission_types' => ['text'],
        'is_published' => true,
        'start_at' => now()->subDays(3),
        'end_at' => now()->subDay(),
    ]);

    Assignment::query()->create([
        'learning_class_id' => $class->getKey(),
        'teacher_id' => $teacher->getKey(),
        'title' => 'Open Mission Assignment',
        'description' => 'Should appear in Today\'s Missions.',
        'max_score' => 10,
        'availability_type' => 'immediate',
        'allowed_submission_types' => ['text'],
        'is_published' => true,
        'start_at' => now()->subDay(),
        'end_at' => now()->addDay(),
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->assertSuccessful()
        ->assertSee("Today's Missions", false)
        ->assertSee('Open Mission Assignment')
        ->assertDontSee('Expired Mission Assignment');
});
