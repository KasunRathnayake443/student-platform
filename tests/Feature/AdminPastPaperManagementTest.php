<?php

use App\Filament\Pages\PastPaperExplorer;
use App\Filament\Resources\AcademicGrades\Pages\CreateAcademicGrade;
use App\Filament\Resources\AcademicGrades\Pages\ViewAcademicGrade;
use App\Filament\Resources\AcademicGrades\RelationManagers\AcademicSubjectsRelationManager;
use App\Filament\Resources\AcademicLanguages\Pages\CreateAcademicLanguage;
use App\Filament\Resources\AcademicSubjects\Pages\CreateAcademicSubject;
use App\Filament\Resources\AcademicSubjects\RelationManagers\PastPapersRelationManager;
use App\Filament\Resources\PastPapers\Pages\CreatePastPaper;
use App\Models\AcademicGrade;
use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use App\Models\PastPaper;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::where('email', 'admin1@example.com')->firstOrFail());
    Storage::fake('public');
});

function ppGrade(): AcademicGrade
{
    return AcademicGrade::create([
        'name' => 'Grade 12',
        'sort_order' => 1,
        'is_active' => true,
    ]);
}

function ppSubject(AcademicGrade $grade): AcademicSubject
{
    return AcademicSubject::create([
        'academic_grade_id' => $grade->getKey(),
        'name' => 'Mathematics',
        'sort_order' => 1,
        'is_active' => true,
    ]);
}

function ppLanguage(AcademicSubject $subject): AcademicLanguage
{
    return AcademicLanguage::create([
        'academic_subject_id' => $subject->getKey(),
        'name' => 'English',
        'code' => 'en',
        'sort_order' => 1,
        'is_active' => true,
    ]);
}

test('super admin can create a grade from the admin panel', function () {
    Livewire::test(CreateAcademicGrade::class)
        ->fillForm([
            'name' => 'Grade 10',
            'sort_order' => 3,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(AcademicGrade::where('name', 'Grade 10')->exists())->toBeTrue();
});

test('super admin can create a subject under a grade and see it in the relation manager', function () {
    $grade = ppGrade();

    Livewire::test(CreateAcademicSubject::class)
        ->fillForm([
            'academic_grade_id' => $grade->getKey(),
            'name' => 'Physics',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect($grade->refresh()->subjects()->where('name', 'Physics')->exists())->toBeTrue();

    Livewire::test(AcademicSubjectsRelationManager::class, [
        'ownerRecord' => $grade,
        'pageClass' => ViewAcademicGrade::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords($grade->subjects);
});

test('super admin can create a language', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);

    Livewire::test(CreateAcademicLanguage::class)
        ->fillForm([
            'academic_subject_id' => $subject->getKey(),
            'name' => 'Sinhala',
            'code' => 'si',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(AcademicLanguage::where('name', 'Sinhala')
        ->where('academic_subject_id', $subject->getKey())
        ->exists())->toBeTrue();
});

test('languages belong to one subject and names repeat across subjects', function () {
    $grade = ppGrade();
    $maths = ppSubject($grade);
    $science = AcademicSubject::create([
        'academic_grade_id' => $grade->getKey(),
        'name' => 'Science',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    ppLanguage($maths);

    Livewire::test(CreateAcademicLanguage::class)
        ->fillForm([
            'academic_subject_id' => $science->getKey(),
            'name' => 'English',
            'code' => 'en-science',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    Livewire::test(CreateAcademicLanguage::class)
        ->fillForm([
            'academic_subject_id' => $science->getKey(),
            'name' => 'Tamil',
            'code' => 'ta',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect($maths->refresh()->languages()->pluck('name')->all())->toBe(['English'])
        ->and($science->refresh()->languages()->pluck('name')->all())->toBe(['English', 'Tamil'])
        ->and(AcademicLanguage::where('name', 'English')->count())->toBe(2);

    Livewire::test(PastPaperExplorer::class)
        ->call('openGrade', $grade->getKey())
        ->call('openSubject', $maths->getKey())
        ->assertSee('English')
        ->assertDontSee('Tamil')
        ->call('goTo', 'subjects')
        ->call('openSubject', $science->getKey())
        ->assertSee('Tamil')
        ->assertSee('English');
});

test('a language name cannot repeat inside the same subject', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    ppLanguage($subject);

    Livewire::test(CreateAcademicLanguage::class)
        ->fillForm([
            'academic_subject_id' => $subject->getKey(),
            'name' => 'English',
            'code' => 'en-duplicate',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasFormErrors(['name']);

    expect(AcademicLanguage::where('academic_subject_id', $subject->getKey())->count())->toBe(1);
});

test('super admin can upload a pdf past paper through the hierarchy', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(CreatePastPaper::class)
        ->fillForm([
            'academic_grade_id' => $grade->getKey(),
            'academic_subject_id' => $subject->getKey(),
            'academic_language_id' => $language->getKey(),
            'title' => '2024 Final Paper',
            'year' => 2024,
            'exam_type' => 'Final',
            'description' => 'Past paper for revision.',
            'is_published' => true,
            'sort_order' => 1,
        ])
        ->upload('data.file_path', [
            UploadedFile::fake()->createWithContent('maths-2024.pdf', '%PDF-1.4 fake'),
        ], true)
        ->call('create')
        ->assertHasNoFormErrors();

    $paper = PastPaper::where('title', '2024 Final Paper')->firstOrFail();

    expect($paper->academic_subject_id)->toBe($subject->getKey())
        ->and($paper->academic_language_id)->toBe($language->getKey())
        ->and($paper->original_name)->toBe('maths-2024.pdf')
        ->and($paper->mime_type)->toBe('application/pdf')
        ->and($paper->file_size)->toBeGreaterThan(0);

    Storage::disk('public')->assertExists($paper->file_path);
});

test('super admin can upload a word past paper', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(CreatePastPaper::class)
        ->fillForm([
            'academic_grade_id' => $grade->getKey(),
            'academic_subject_id' => $subject->getKey(),
            'academic_language_id' => $language->getKey(),
            'title' => 'Word Paper',
            'year' => 2023,
            'is_published' => true,
            'sort_order' => 1,
        ])
        ->upload('data.file_path', [
            UploadedFile::fake()->createWithContent(
                'paper.docx',
                'fake word content',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ),
        ], true)
        ->call('create')
        ->assertHasNoFormErrors();

    expect(PastPaper::where('title', 'Word Paper')->exists())->toBeTrue();
});

test('past paper form rejects files that are not pdf or word', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(CreatePastPaper::class)
        ->fillForm([
            'academic_grade_id' => $grade->getKey(),
            'academic_subject_id' => $subject->getKey(),
            'academic_language_id' => $language->getKey(),
            'title' => 'Bad File',
            'year' => 2024,
            'is_published' => true,
            'sort_order' => 1,
        ])
        ->upload('data.file_path', [
            UploadedFile::fake()->createWithContent('virus.exe', 'not allowed'),
        ], true)
        ->call('create')
        ->assertHasFormErrors(['file_path']);

    expect(PastPaper::where('title', 'Bad File')->exists())->toBeFalse();
});

test('past papers appear in the subject relation manager', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    $paper = PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => '2022 Trial Paper',
        'year' => 2022,
        'file_path' => 'past-papers/trial.pdf',
        'original_name' => 'trial.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 100,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    Livewire::test(PastPapersRelationManager::class, [
        'ownerRecord' => $subject,
        'pageClass' => App\Filament\Resources\AcademicSubjects\Pages\ViewAcademicSubject::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$paper]);
});

test('authenticated users can open the uploaded past paper through its route', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Storage::disk('public')->put('past-papers/sample.pdf', '%PDF-1.4 fake paper');

    $paper = PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => 'Sample',
        'year' => 2024,
        'file_path' => 'past-papers/sample.pdf',
        'original_name' => 'sample.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 18,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    $this->get($paper->url)
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertStreamedContent('%PDF-1.4 fake paper');
});

test('replacing a past paper file removes the previous file', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Storage::disk('public')->put('past-papers/old.pdf', 'old');
    Storage::disk('public')->put('past-papers/new.pdf', 'new');

    $paper = PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => 'Replace Me',
        'year' => 2024,
        'file_path' => 'past-papers/old.pdf',
        'original_name' => 'old.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 3,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    $paper->update([
        'file_path' => 'past-papers/new.pdf',
        'original_name' => 'new.pdf',
    ]);

    Storage::disk('public')->assertMissing('past-papers/old.pdf');
    Storage::disk('public')->assertExists('past-papers/new.pdf');
});

test('deleting a subject removes its past paper files', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Storage::disk('public')->put('past-papers/cascade.pdf', 'content');

    PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => 'Cascade',
        'year' => 2024,
        'file_path' => 'past-papers/cascade.pdf',
        'original_name' => 'cascade.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 7,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    $subject->delete();

    Storage::disk('public')->assertMissing('past-papers/cascade.pdf');
    expect(PastPaper::where('title', 'Cascade')->exists())->toBeFalse()
        ->and(AcademicLanguage::find($language->getKey()))->toBeNull();
});

test('deleting a past paper removes its file from storage', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Storage::disk('public')->put('past-papers/delete-me.pdf', 'content');

    $paper = PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => 'Delete Me',
        'year' => 2024,
        'file_path' => 'past-papers/delete-me.pdf',
        'original_name' => 'delete-me.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 7,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    $paper->delete();

    Storage::disk('public')->assertMissing('past-papers/delete-me.pdf');
});

test('super admin can browse the past paper folder hierarchy', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Storage::disk('public')->put('past-papers/explorer.pdf', '%PDF-1.4 fake');

    $paper = PastPaper::create([
        'academic_subject_id' => $subject->getKey(),
        'academic_language_id' => $language->getKey(),
        'title' => 'Explorer Paper',
        'year' => 2025,
        'exam_type' => 'Final',
        'file_path' => 'past-papers/explorer.pdf',
        'original_name' => 'explorer.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 14,
        'is_published' => true,
        'sort_order' => 1,
    ]);

    Livewire::test(PastPaperExplorer::class)
        ->assertSee('Grades')
        ->assertSee('Grade 12')
        ->assertSee('wire:click="openGrade('.$grade->getKey().')"', false)
        ->call('openGrade', $grade->getKey())
        ->assertSee('Subjects')
        ->assertSee('Mathematics')
        ->call('openSubject', $subject->getKey())
        ->assertSee('Languages')
        ->assertSee('English')
        ->call('openLanguage', $language->getKey())
        ->assertSee('Past Papers')
        ->assertSee('Explorer Paper')
        ->assertSee($paper->url);
});

test('header action follows the current folder level', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(PastPaperExplorer::class)
        ->assertSee('New Grade')
        ->call('openGrade', $grade->getKey())
        ->assertSee('New Subject')
        ->assertDontSee('New Grade')
        ->call('openSubject', $subject->getKey())
        ->assertSee('New Language')
        ->assertDontSee('New Subject')
        ->call('openLanguage', $language->getKey())
        ->assertSee('Upload Past Paper')
        ->assertDontSee('New Language');
});

test('breadcrumbs move back up the past paper folder hierarchy', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(PastPaperExplorer::class)
        ->call('openGrade', $grade->getKey())
        ->call('openSubject', $subject->getKey())
        ->call('openLanguage', $language->getKey())
        ->call('goTo', 'subjects')
        ->assertSee('Subjects')
        ->assertSee('Mathematics')
        ->assertDontSee('English')
        ->assertSee('New Subject')
        ->assertDontSee('Upload Past Paper')
        ->call('goTo', 'grades')
        ->assertSee('Grades')
        ->assertDontSee('Mathematics')
        ->assertSee('New Grade')
        ->assertDontSee('New Subject');
});

test('super admin can create folders from the explorer', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);

    Livewire::test(PastPaperExplorer::class)
        ->callAction('createGrade', [
            'name' => 'Grade 11',
            'sort_order' => 4,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    expect(AcademicGrade::where('name', 'Grade 11')->exists())->toBeTrue();

    Livewire::test(PastPaperExplorer::class)
        ->call('openGrade', $grade->getKey())
        ->callAction('createSubject', [
            'name' => 'Chemistry',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    expect($grade->refresh()->subjects()->where('name', 'Chemistry')->exists())->toBeTrue();

    Livewire::test(PastPaperExplorer::class)
        ->call('openGrade', $grade->getKey())
        ->call('openSubject', $subject->getKey())
        ->callAction('createLanguage', [
            'name' => 'Tamil',
            'code' => 'ta',
            'sort_order' => 3,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    expect(AcademicLanguage::where('name', 'Tamil')
        ->where('academic_subject_id', $subject->getKey())
        ->exists())->toBeTrue();
});

test('super admin can edit and delete folders from the explorer', function () {
    $grade = ppGrade();

    Livewire::test(PastPaperExplorer::class)
        ->call('editItem', 'grade', $grade->getKey())
        ->setActionData([
            'name' => 'Grade 12 Revised',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->callMountedAction()
        ->assertHasNoActionErrors();

    expect($grade->refresh()->name)->toBe('Grade 12 Revised');

    Livewire::test(PastPaperExplorer::class)
        ->call('deleteItem', 'grade', $grade->getKey())
        ->callMountedAction()
        ->assertHasNoActionErrors();

    expect(AcademicGrade::find($grade->getKey()))->toBeNull();
});

test('upload action is available inside a language folder', function () {
    $grade = ppGrade();
    $subject = ppSubject($grade);
    $language = ppLanguage($subject);

    Livewire::test(PastPaperExplorer::class)
        ->call('openGrade', $grade->getKey())
        ->call('openSubject', $subject->getKey())
        ->call('openLanguage', $language->getKey())
        ->assertActionExists('uploadPaper');
});

test('past papers appears as a single admin navigation item', function () {
    $labels = collect(Filament::getCurrentPanel()->getNavigation())
        ->flatMap(fn ($group) => $group instanceof \Filament\Navigation\NavigationGroup
            ? collect($group->getItems())->map(fn ($item) => $item->getLabel())->all()
            : [])
        ->filter(fn ($label) => $label === 'Past Papers');

    expect($labels)->toHaveCount(1);
});

test('super admin can open every past paper management page', function () {
    $this->get('/admin/past-paper-explorer')->assertOk();
    $this->get('/admin/academic-grades')->assertOk();
    $this->get('/admin/academic-subjects')->assertOk();
    $this->get('/admin/academic-languages')->assertOk();
    $this->get('/admin/past-papers')->assertOk();
});

test('non admin users cannot access past paper management pages', function () {
    $this->actingAs(User::where('email', 'teacher2@example.com')->firstOrFail());

    $this->get('/admin/past-paper-explorer')->assertForbidden();
    $this->get('/admin/past-papers')->assertForbidden();
});
