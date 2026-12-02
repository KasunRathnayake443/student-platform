<?php

use App\Filament\Teacher\Pages\TeacherDashboard;
use App\Models\Teacher;
use Database\Seeders\PlatformSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function teacherCalendarTeacher(): Teacher
{
    return Teacher::where('employee_no', 'EMP-T-1001')->firstOrFail();
}

test('teacher calendar tab is available from the dashboard and sidebar', function () {
    $this->travelTo(Carbon::parse('2026-12-01 12:00:00'));
    $this->seed(PlatformSeeder::class);

    $teacher = teacherCalendarTeacher();

    $this->actingAs($teacher->user)
        ->get('/teacher?tab=calendar')
        ->assertOk()
        ->assertSee('id="tab-calendar"', false)
        ->assertSee('data-tab-target="tab-calendar"', false)
        ->assertSee('data-t-nav="calendar"', false);
});

test('teacher calendar only shows deadlines from the teacher own classes', function () {
    $this->travelTo(Carbon::parse('2026-12-01 12:00:00'));
    $this->seed(PlatformSeeder::class);
    Filament::setCurrentPanel(Filament::getPanel('teacher'));

    $teacher = teacherCalendarTeacher();

    Livewire::actingAs($teacher->user)
        ->test(TeacherDashboard::class)
        ->call('setTab', 'tab-calendar')
        ->assertSet('activeTab', 'tab-calendar')
        ->assertSee('cal-events-json', false)
        ->assertSee('Physics Lab Report: Measuring Acceleration (F = ma)')
        ->assertSee("Newton's Laws of Motion Assessment")
        ->assertDontSee('Ecosystem Field Study: Local Flora and Fauna Report')
        ->assertDontSee('Macbeth: Literary Essay on Moral Corruption');
});

test('teacher calendar month navigation and notes work', function () {
    $this->travelTo(Carbon::parse('2026-12-01 12:00:00'));
    $this->seed(PlatformSeeder::class);
    Filament::setCurrentPanel(Filament::getPanel('teacher'));

    $teacher = teacherCalendarTeacher();

    Livewire::actingAs($teacher->user)
        ->test(TeacherDashboard::class)
        ->call('setTab', 'tab-calendar')
        ->call('nextCalendarMonth')
        ->assertSet('calendarYear', 2027)
        ->assertSet('calendarMonth', 1)
        ->call('currentCalendarMonth')
        ->assertSet('calendarYear', 2026)
        ->assertSet('calendarMonth', 12)
        ->call('selectCalendarDate', '2026-12-15')
        ->set('calendarNoteText', 'Department meeting at 3 PM')
        ->call('saveCalendarNote')
        ->assertSet('calendarNoteText', '');

    $note = $teacher->calendarNotes()->whereDate('note_date', '2026-12-15')->firstOrFail();

    expect($note->content)->toBe('Department meeting at 3 PM');

    Livewire::actingAs($teacher->user)
        ->test(TeacherDashboard::class)
        ->call('setTab', 'tab-calendar')
        ->call('updateCalendarNote', $note->id, 'Department meeting moved to 4 PM');

    expect($note->fresh()->content)->toBe('Department meeting moved to 4 PM');

    Livewire::actingAs($teacher->user)
        ->test(TeacherDashboard::class)
        ->call('setTab', 'tab-calendar')
        ->call('deleteCalendarNote', $note->id);

    expect($teacher->calendarNotes()->whereKey($note->id)->exists())->toBeFalse();
});
