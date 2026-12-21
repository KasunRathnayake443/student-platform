<?php

use App\Filament\Resources\LearningClasses\Pages\CreateLearningClass as AdminCreateLearningClass;
use App\Filament\Resources\LearningClasses\Pages\EditLearningClass as AdminEditLearningClass;
use App\Filament\Student\Pages\Dashboard;
use App\Models\AcademicGrade;
use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use App\Models\LearningClass;
use App\Models\PastPaper;
use App\Models\Student;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('public');
});

function ppaGrade(string $name = 'Grade 12'): AcademicGrade
{
    return AcademicGrade::create([
        'name' => $name,
        'sort_order' => 1,
        'is_active' => true,
    ]);
}

function ppaSubject(AcademicGrade $grade, string $name = 'Mathematics'): AcademicSubject
{
    return AcademicSubject::create([
        'academic_grade_id' => $grade->getKey(),
        'name' => $name,
        'sort_order' => 1,
        'is_active' => true,
    ]);
}

function ppaPaper(AcademicSubject $subject, string $title, bool $published = true): PastPaper
{
    $language = AcademicLanguage::firstOrCreate([
        'academic_subject_id' => $subject->getKey(),
        'name' => 'English',
    ], [
        'code' => 'en',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    return PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => $title,
        'original_name' => strtolower(str_replace(' ', '-', $title)).'.pdf',
        'file_path' => 'past-papers/'.strtolower(str_replace(' ', '-', $title)).'.pdf',
        'mime_type' => 'application/pdf',
        'is_published' => $published,
        'sort_order' => 1,
    ]);
}

test('super admin can assign past paper subjects while creating a class', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::where('email', 'admin1@example.com')->firstOrFail());

    $grade = ppaGrade();
    $maths = ppaSubject($grade, 'Mathematics');
    $existingClass = LearningClass::query()->firstOrFail();

    Livewire::test(AdminCreateLearningClass::class)
        ->assertSee('Past Papers')
        ->fillForm([
            'school_id' => $existingClass->grade->school_id,
            'name' => 'Grade 10 Past Paper Class',
            'grade_id' => $existingClass->grade_id,
            'medium' => 'English',
            'is_active' => true,
            'past_paper_grade_id' => $grade->getKey(),
            'academicSubjects' => [$maths->getKey()],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $class = LearningClass::query()->where('name', 'Grade 10 Past Paper Class')->firstOrFail();

    expect($class->academicSubjects()->pluck('academic_subjects.id')->all())
        ->toBe([$maths->getKey()]);
});

test('super admin can assign past paper subjects to a class', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::where('email', 'admin1@example.com')->firstOrFail());

    $grade = ppaGrade();
    $maths = ppaSubject($grade, 'Mathematics');
    $science = ppaSubject($grade, 'Science');
    $class = LearningClass::query()->firstOrFail();

    Livewire::test(AdminEditLearningClass::class, ['record' => $class->getKey()])
        ->assertSee('Past Papers')
        ->fillForm([
            'past_paper_grade_id' => $grade->getKey(),
            'academicSubjects' => [$maths->getKey(), $science->getKey()],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($class->refresh()->academicSubjects()->pluck('academic_subjects.id')->all())
        ->toBe([$maths->getKey(), $science->getKey()]);
});

test('school admin cannot assign past paper subjects to a class', function () {
    Filament::setCurrentPanel(Filament::getPanel('school-admin'));
    $this->actingAs(User::where('email', 'schooladmin1@example.com')->firstOrFail());

    $class = LearningClass::query()->whereHas('grade.school', fn ($query) => $query->where('code', 'HIA-2026'))->firstOrFail();

    Livewire::test(App\Filament\SchoolAdmin\Resources\LearningClasses\Pages\EditLearningClass::class, [
        'record' => $class->getKey(),
    ])
        ->assertSuccessful()
        ->assertDontSee('Past Papers');
});

test('student only sees published past papers assigned to their classes', function () {
    Filament::setCurrentPanel(Filament::getPanel('student'));
    $this->actingAs(User::where('email', 'student1@example.com')->firstOrFail());

    /** @var Student $student */
    $student = Student::query()->whereHas('user', fn ($query) => $query->where('email', 'student1@example.com'))->firstOrFail();
    $class = $student->classes()->firstOrFail();

    $grade = ppaGrade();
    $assignedSubject = ppaSubject($grade, 'Assigned Maths');
    $unassignedSubject = ppaSubject($grade, 'Unassigned Science');

    $class->academicSubjects()->attach($assignedSubject);

    ppaPaper($assignedSubject, 'Assigned Final Paper');
    ppaPaper($assignedSubject, 'Draft Paper', false);
    ppaPaper($unassignedSubject, 'Hidden Paper');

    Livewire::test(Dashboard::class)
        ->set('activeTab', 'past-papers')
        ->assertSee('Assigned Final Paper')
        ->assertSee('Assigned Maths')
        ->assertDontSee('Draft Paper')
        ->assertDontSee('Hidden Paper')
        ->assertSee(route('past-papers.file', ['pastPaper' => PastPaper::where('title', 'Assigned Final Paper')->firstOrFail()->getKey()], false));
});

test('assigned student can download the past paper file', function () {
    $this->actingAs(User::where('email', 'student1@example.com')->firstOrFail());

    /** @var Student $student */
    $student = Student::query()->whereHas('user', fn ($query) => $query->where('email', 'student1@example.com'))->firstOrFail();
    $subject = ppaSubject(ppaGrade('Grade 13'), 'Assigned Physics');
    $student->classes()->firstOrFail()->academicSubjects()->attach($subject);

    $paper = ppaPaper($subject, 'Downloadable Paper');
    Storage::disk('public')->put($paper->file_path, '%PDF-1.4 test');

    $this->get(route('past-papers.file', $paper))->assertOk();
});

test('student cannot download a past paper that was not assigned to their class', function () {
    $this->actingAs(User::where('email', 'student1@example.com')->firstOrFail());

    $paper = ppaPaper(ppaSubject(ppaGrade('Grade 14'), 'Unassigned Maths'), 'Private Paper');
    Storage::disk('public')->put($paper->file_path, '%PDF-1.4 test');

    $this->get(route('past-papers.file', $paper))->assertForbidden();
});
