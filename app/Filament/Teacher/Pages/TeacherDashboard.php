<?php

namespace App\Filament\Teacher\Pages;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Notification;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\School;
use App\Models\Student;
use App\Services\NotificationService;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Carbon;

class TeacherDashboard extends BaseDashboard
{
    protected string $view = 'filament.teacher.pages.dashboard';

    public function getLayout(): string
    {
        return 'filament.teacher.layouts.app';
    }

    protected static ?string $title = 'Overview';

    public string $activeTab = 'tab-overview';

    /**
     * @var array<int, array<int, array<string, mixed>>>
     */
    public array $studentGradeDetails = [];

    public int $calendarYear = 0;

    public int $calendarMonth = 0;

    /** @var string|null */
    public $calendarSelectedDate = null;

    public string $calendarNoteText = '';

    public function mount(): void
    {
        $this->activeTab = match (request('tab')) {
            'grades' => 'tab-grades',
            'calendar' => 'tab-calendar',
            default => 'tab-overview',
        };
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['tab-overview', 'tab-grades', 'tab-calendar'], true)
            ? $tab
            : 'tab-overview';

        if ($tab === 'tab-calendar') {
            $this->calendarSelectedDate = null;
            $this->calendarNoteText = '';
        }
    }

    public function prevCalendarMonth(): void
    {
        $month = $this->calendarBaseDate()->subMonth();

        $this->calendarYear = $month->year;
        $this->calendarMonth = $month->month;
        $this->calendarSelectedDate = null;
        $this->calendarNoteText = '';
    }

    public function nextCalendarMonth(): void
    {
        $month = $this->calendarBaseDate()->addMonth();

        $this->calendarYear = $month->year;
        $this->calendarMonth = $month->month;
        $this->calendarSelectedDate = null;
        $this->calendarNoteText = '';
    }

    public function currentCalendarMonth(): void
    {
        $now = now();

        $this->calendarYear = $now->year;
        $this->calendarMonth = $now->month;
        $this->calendarSelectedDate = $now->format('Y-m-d');
        $this->calendarNoteText = '';
    }

    public function selectCalendarDate(?string $date): void
    {
        $this->calendarSelectedDate = $date;
        $this->calendarNoteText = '';
    }

    public function saveCalendarNote(): void
    {
        $date = $this->calendarSelectedDate;
        $teacher = auth()->user()?->teacher;

        if (! $date || ! $teacher || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
            return;
        }

        $content = trim($this->calendarNoteText);

        if ($content === '') {
            return;
        }

        $teacher->calendarNotes()->create([
            'note_date' => $date,
            'content' => $content,
        ]);

        $this->calendarNoteText = '';
    }

    public function updateCalendarNote(int $noteId, string $text): void
    {
        $teacher = auth()->user()?->teacher;
        $content = trim($text);

        if (! $teacher || $content === '') {
            return;
        }

        $teacher->calendarNotes()->whereKey($noteId)->update(['content' => $content]);
    }

    public function deleteCalendarNote(int $noteId): void
    {
        $teacher = auth()->user()?->teacher;

        if (! $teacher) {
            return;
        }

        $teacher->calendarNotes()->whereKey($noteId)->delete();
    }

    protected function calendarBaseDate(): Carbon
    {
        return Carbon::create(
            $this->calendarYear ?: now()->year,
            $this->calendarMonth ?: now()->month,
            1
        );
    }

    public function loadStudentGradeDetails(int $studentId): void
    {
        if (isset($this->studentGradeDetails[$studentId])) {
            return;
        }

        $user = auth()->user();
        $teacher = $user?->teacher;

        if (! $teacher) {
            $this->studentGradeDetails[$studentId] = [];

            return;
        }

        $classIds = $teacher->classes()->pluck('learning_classes.id')->all();

        if (empty($classIds)) {
            $this->studentGradeDetails[$studentId] = [];

            return;
        }

        $student = Student::query()
            ->whereKey($studentId)
            ->whereHas('classes', fn ($q) => $q->whereIn('learning_class_id', $classIds))
            ->first();

        if (! $student) {
            $this->studentGradeDetails[$studentId] = [];

            return;
        }

        $attempts = QuizAttempt::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['submitted', 'time_expired'])
            ->whereHas('quiz', fn ($q) => $q->whereIn('learning_class_id', $classIds))
            ->with(['quiz.learningClass', 'quiz.questions.options', 'answers'])
            ->orderByDesc('completed_at')
            ->get();

        $this->studentGradeDetails[$studentId] = $attempts->mapWithKeys(
            fn (QuizAttempt $attempt) => [$attempt->id => $this->buildAttemptDetail($attempt)]
        )->all();
    }

    public function getViewData(): array
    {
        $user = auth()->user();
        $teacher = $user?->teacher;

        $schools = collect();

        if ($teacher) {
            $schools = $teacher->schools()->with([
                'grades' => function ($query) use ($teacher) {
                    $query
                        ->whereHas('learningClasses', function ($q) use ($teacher) {
                            $q->whereHas('teachers', fn ($t) => $t->where('teachers.id', $teacher->id));
                        })
                        ->orderBy('name')
                        ->with([
                            'learningClasses' => function ($q) use ($teacher) {
                                $q->whereHas('teachers', fn ($t) => $t->where('teachers.id', $teacher->id))
                                    ->orderBy('name')
                                    ->withCount('students');
                            },
                        ]);
                },
            ])
                ->orderBy('name')
                ->get();
        }

        $allClasses = $schools->flatMap(
            fn (School $s) => $s->grades->flatMap(fn (Grade $g) => $g->learningClasses)
        );

        $totalClasses = $allClasses->count();
        $totalStudents = $allClasses->sum('students_count');
        $totalIntroduced = $teacher?->introducedStudents()->count() ?? 0;
        $classIds = $allClasses->pluck('id')->filter()->all();

        // Calendar — derived from assignment and quiz deadlines in the teacher's own classes
        $calYear = $this->calendarYear ?: now()->year;
        $calMonth = $this->calendarMonth ?: now()->month;
        $calMonthObj = Carbon::create($calYear, $calMonth, 1);
        $calDaysInMonth = $calMonthObj->daysInMonth;
        $calFirstDayOfWeek = $calMonthObj->dayOfWeek;
        $calToday = now()->format('Y-m-d');
        $calPrevMonth = $calMonthObj->copy()->subMonth();
        $calNextMonth = $calMonthObj->copy()->addMonth();
        $calMonthName = $calMonthObj->format('F Y');
        $calMonthLabel = strtoupper($calMonthObj->format('F'));
        $calYearLabel = $calYear;
        $calWeekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        $calEvents = [];
        $asgnCount = 0;
        $quizCount = 0;
        $urgentCount = 0;
        $now48h = now()->addHours(48);

        if ($this->activeTab === 'tab-calendar' && ! empty($classIds)) {
            $calendarAssignments = Assignment::query()
                ->whereIn('learning_class_id', $classIds)
                ->with('learningClass')
                ->get()
                ->groupBy('learning_class_id');

            $calendarQuizzes = Quiz::query()
                ->whereIn('learning_class_id', $classIds)
                ->with('learningClass')
                ->get()
                ->groupBy('learning_class_id');

            foreach ($allClasses as $cls) {
                foreach ($calendarAssignments->get($cls->id, collect()) as $assignment) {
                    if ($assignment->start_at) {
                        $date = Carbon::parse($assignment->start_at)->format('Y-m-d');
                        $calEvents[$date][] = [
                            'type' => 'assignment_start',
                            'title' => $assignment->title,
                            'class' => $cls->name,
                            'class_id' => $cls->id,
                            'icon' => '📋',
                            'color' => '#3b82f6',
                            'meta' => 'Assignment opens',
                            'url' => \App\Filament\Teacher\Resources\Assignments\AssignmentResource::getUrl('view', ['record' => $assignment->id]),
                        ];
                    }

                    if ($assignment->end_at) {
                        $endDate = Carbon::parse($assignment->end_at);
                        $date = $endDate->format('Y-m-d');
                        $asgnCount++;

                        if ($endDate->isFuture() && $endDate->lte($now48h)) {
                            $urgentCount++;
                        }

                        $calEvents[$date][] = [
                            'type' => 'assignment_due',
                            'title' => $assignment->title,
                            'class' => $cls->name,
                            'class_id' => $cls->id,
                            'icon' => '📋',
                            'color' => '#f97316',
                            'meta' => 'Assignment due at '.$endDate->format('g:i A'),
                            'url' => \App\Filament\Teacher\Resources\Assignments\AssignmentResource::getUrl('view', ['record' => $assignment->id]),
                        ];
                    }
                }

                foreach ($calendarQuizzes->get($cls->id, collect()) as $quiz) {
                    if ($quiz->start_at) {
                        $date = Carbon::parse($quiz->start_at)->format('Y-m-d');
                        $calEvents[$date][] = [
                            'type' => 'quiz_start',
                            'title' => $quiz->title,
                            'class' => $cls->name,
                            'class_id' => $cls->id,
                            'icon' => '🧠',
                            'color' => '#8b5cf6',
                            'meta' => 'Quiz opens',
                            'url' => \App\Filament\Teacher\Resources\Quizzes\QuizResource::getUrl('view', ['record' => $quiz->id]),
                        ];
                    }

                    if ($quiz->end_at) {
                        $endDate = Carbon::parse($quiz->end_at);
                        $date = $endDate->format('Y-m-d');
                        $quizCount++;

                        if ($endDate->isFuture() && $endDate->lte($now48h)) {
                            $urgentCount++;
                        }

                        $calEvents[$date][] = [
                            'type' => 'quiz_due',
                            'title' => $quiz->title,
                            'class' => $cls->name,
                            'class_id' => $cls->id,
                            'icon' => '🧠',
                            'color' => '#e11d48',
                            'meta' => 'Quiz deadline '.$endDate->format('g:i A'),
                            'url' => \App\Filament\Teacher\Resources\Quizzes\QuizResource::getUrl('view', ['record' => $quiz->id]),
                        ];
                    }
                }
            }

            ksort($calEvents);
        }

        $calNotes = [];

        if ($this->activeTab === 'tab-calendar' && $teacher) {
            $monthStart = $calMonthObj->copy()->startOfMonth()->toDateString();
            $monthEnd = $calMonthObj->copy()->endOfMonth()->toDateString();

            foreach ($teacher->calendarNotes()
                ->whereBetween('note_date', [$monthStart, $monthEnd])
                ->orderBy('id')
                ->get() as $note) {
                $calNotes[$note->note_date->format('Y-m-d')][] = [
                    'id' => $note->id,
                    'content' => $note->content,
                ];
            }
        }

        $notesCount = array_sum(array_map('count', $calNotes));

        // Students Grades — full score profile for every student in the teacher's classes
        $studentGrades = collect();

        if (! empty($classIds)) {
            $classStudents = Student::query()
                ->whereHas('classes', fn ($q) => $q->whereIn('learning_class_id', $classIds))
                ->with([
                    'user',
                    'classes' => fn ($q) => $q->whereIn('learning_class_id', $classIds)->with('grade'),
                ])
                ->orderBy('id')
                ->get();

            $classStudentIds = $classStudents->pluck('id')->all();

            $attemptsByStudent = QuizAttempt::query()
                ->whereIn('student_id', $classStudentIds)
                ->whereIn('status', ['submitted', 'time_expired'])
                ->whereHas('quiz', fn ($q) => $q->whereIn('learning_class_id', $classIds))
                ->with(['quiz.learningClass'])
                ->get()
                ->groupBy('student_id');

            $submissionsByStudent = AssignmentSubmission::query()
                ->whereIn('student_id', $classStudentIds)
                ->whereHas('assignment', fn ($q) => $q->whereIn('learning_class_id', $classIds))
                ->with(['assignment.learningClass'])
                ->get()
                ->groupBy('student_id');

            foreach ($classStudents as $student) {
                $attempts = $attemptsByStudent->get($student->id, collect())
                    ->sortByDesc('completed_at')
                    ->values();

                $submissions = $submissionsByStudent->get($student->id, collect())
                    ->sortByDesc('graded_at')
                    ->values();

                $graded = $submissions->where('status', 'graded');

                $quizAvg = $attempts->avg('percentage');
                $gradedPct = $graded->map(fn ($s) => $s->percentage())->filter()->avg();

                $studentGrades->push([
                    'student' => $student,
                    'classes' => $student->classes,
                    'attempts' => $attempts,
                    'submissions' => $submissions,
                    'quizCount' => $attempts->count(),
                    'quizPassed' => $attempts->where('is_passed', true)->count(),
                    'quizAvg' => $quizAvg === null ? null : round((float) $quizAvg, 1),
                    'gradedCount' => $graded->count(),
                    'pendingCount' => $submissions->where('status', '!=', 'graded')->count(),
                    'assignmentAvg' => $gradedPct === null ? null : round((float) $gradedPct, 1),
                ]);
            }

            $studentGrades = $studentGrades
                ->sortBy(fn ($g) => strtolower($g['student']->user?->name ?? ''))
                ->values();
        }

        // Pending Submissions to Grade
        $pendingSubmissions = collect();
        $pendingSubmissionsCount = 0;
        if (! empty($classIds)) {
            $pendingQuery = AssignmentSubmission::query()
                ->whereHas('assignment', fn ($q) => $q->whereIn('learning_class_id', $classIds))
                ->where('status', '!=', 'graded');

            $pendingSubmissionsCount = (clone $pendingQuery)->count();
            $pendingSubmissions = $pendingQuery
                ->with(['student.user', 'assignment.learningClass'])
                ->latest('submitted_at')
                ->take(5)
                ->get();
        }

        // Quizzes
        $totalQuizzes = 0;
        $recentQuizzes = collect();
        if (! empty($classIds)) {
            $quizzesQuery = Quiz::query()->whereIn('learning_class_id', $classIds);
            $totalQuizzes = (clone $quizzesQuery)->count();
            $recentQuizzes = $quizzesQuery
                ->with(['learningClass'])
                ->withCount(['questions', 'attempts'])
                ->latest()
                ->take(4)
                ->get();
        }

        // Lessons
        $totalLessons = 0;
        $recentLessons = collect();
        if (! empty($classIds)) {
            $lessonsQuery = Lesson::query()->whereIn('learning_class_id', $classIds);
            $totalLessons = (clone $lessonsQuery)->count();
            $recentLessons = $lessonsQuery
                ->with(['learningClass'])
                ->withCount('attachments')
                ->latest()
                ->take(4)
                ->get();
        }

        // Recent Notifications
        $recentNotifications = collect();
        $unreadNotificationsCount = 0;
        if ($user) {
            $notificationService = app(NotificationService::class);
            $unreadNotificationsCount = $notificationService->unreadCount($user);
            $recentNotifications = $notificationService
                ->scopeQueryFor($user, Notification::query())
                ->with('sender')
                ->latest('created_at')
                ->take(4)
                ->get();
        }

        return [
            'teacher' => $teacher,
            'schools' => $schools,
            'allClasses' => $allClasses,
            'totalClasses' => $totalClasses,
            'totalStudents' => $totalStudents,
            'totalIntroduced' => $totalIntroduced,
            'pendingSubmissions' => $pendingSubmissions,
            'pendingSubmissionsCount' => $pendingSubmissionsCount,
            'totalQuizzes' => $totalQuizzes,
            'recentQuizzes' => $recentQuizzes,
            'totalLessons' => $totalLessons,
            'recentLessons' => $recentLessons,
            'recentNotifications' => $recentNotifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'studentGrades' => $studentGrades,
            'studentGradeDetails' => $this->studentGradeDetails,
            'calYear' => $calYear,
            'calMonth' => $calMonth,
            'calMonthObj' => $calMonthObj,
            'calDaysInMonth' => $calDaysInMonth,
            'calFirstDayOfWeek' => $calFirstDayOfWeek,
            'calToday' => $calToday,
            'calPrevMonth' => $calPrevMonth,
            'calNextMonth' => $calNextMonth,
            'calMonthName' => $calMonthName,
            'calMonthLabel' => $calMonthLabel,
            'calYearLabel' => $calYearLabel,
            'calWeekdays' => $calWeekdays,
            'calEvents' => $calEvents,
            'calNotes' => $calNotes,
            'asgnCount' => $asgnCount,
            'quizCount' => $quizCount,
            'notesCount' => $notesCount,
            'urgentCount' => $urgentCount,
        ];
    }

    /**
     * Normalize a quiz attempt into a view-ready question breakdown.
     *
     * @return array<string, mixed>
     */
    protected function buildAttemptDetail(QuizAttempt $attempt): array
    {
        $quiz = $attempt->quiz;
        $questions = $quiz?->questions ?? collect();

        $answers = $attempt->answers->keyBy('quiz_question_id');

        $questionDetails = $questions->values()->map(function ($question, $index) use ($answers): array {
            $answer = $answers->get($question->id);
            $selectedId = (int) ($answer?->quiz_question_option_id ?? 0);
            $selectedOption = $selectedId > 0
                ? $question->options->firstWhere('id', $selectedId)
                : null;
            $correctOption = $question->options->firstWhere('is_correct', true);
            $isAnswered = $selectedOption !== null;

            return [
                'number' => $index + 1,
                'question' => $question->question_text,
                'question_image_url' => $question->question_image_url,
                'question_video_url' => $question->question_video_url,
                'selected_answer' => $selectedOption?->option_text,
                'correct_answer' => $correctOption?->option_text,
                'is_answered' => $isAnswered,
                'is_correct' => (bool) ($answer?->is_correct ?? false),
                'points_awarded' => (float) ($answer?->points_awarded ?? 0),
                'points_possible' => (float) $question->points,
                'explanation' => $question->explanation,
            ];
        })->all();

        return [
            'questions' => $questionDetails,
            'correct_count' => collect($questionDetails)->where('is_correct', true)->count(),
            'wrong_count' => collect($questionDetails)
                ->filter(fn (array $question) => $question['is_answered'] && ! $question['is_correct'])
                ->count(),
            'unanswered_count' => collect($questionDetails)
                ->reject(fn (array $question) => $question['is_answered'])
                ->count(),
            'total_questions' => count($questionDetails),
            'ai_analysis' => is_array($attempt->ai_analysis) ? $attempt->ai_analysis : null,
            'ai_analysis_status' => $attempt->ai_analysis_status,
        ];
    }
}
