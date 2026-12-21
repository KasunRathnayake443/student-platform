<?php

namespace App\Filament\Student\Pages;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\AcademicSubject;
use App\Models\Notification;
use App\Models\Student;
use App\Services\NotificationService;
use App\Services\StudentContextService;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Dashboard extends BaseDashboard
{
    use PasswordValidationRules, ProfileValidationRules;

    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.student.pages.dashboard';

    public string $activeTab = 'dashboard';

    public string $tier = 'junior';

    /** @var int|string|null */
    public $activeClassFilterId = null;

    /** @var array<string, mixed>|null */
    public ?array $activeContext = null;

    /** @var Collection<int, array<string, mixed>>|null */
    public ?Collection $allContexts = null;

    public ?Student $student = null;

    public int $calendarYear = 0;

    public int $calendarMonth = 0;

    /** @var string|null */
    public $calendarSelectedDate = null;

    public string $calendarNoteText = '';

    public string $profileName = '';

    public string $profileEmail = '';

    public string $profilePhone = '';

    public string $profileAddress = '';

    public string $profileDateOfBirth = '';

    public string $profileGender = 'male';

    public string $profileParentName = '';

    public string $profileParentPhone = '';

    /** @var TemporaryUploadedFile|null */
    public $profilePhoto = null;

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPassword_confirmation = '';

    public string $profileMessage = '';

    public string $profileMessageType = 'success';

    public bool $gradeDetailOpen = false;

    /** @var array<string, mixed>|null */
    public ?array $gradeDetail = null;

    public function mount(): void
    {
        $user = Auth::user();
        /** @var Student|null $student */
        $student = $user?->student;
        $this->student = $student;

        if (! $this->student instanceof Student) {
            return;
        }

        $this->tier = $this->student->getAgeTier();

        $service = app(StudentContextService::class);
        $contexts = $service->getContextsFor($this->student);
        $this->activeContext = $service->getActiveContext($this->student, $contexts);
        $this->allContexts = $service->getContextsGroupedBySchool($this->student, $contexts);

        $this->profileName = $user->name;
        $this->profileEmail = $user->email;
        $this->profilePhone = $this->student->phone ?? '';
        $this->profileAddress = $this->student->address ?? '';
        $this->profileDateOfBirth = $this->student->date_of_birth ?? '';
        $this->profileGender = $this->student->gender ?? 'male';
        $this->profileParentName = $this->student->parent_name ?? '';
        $this->profileParentPhone = $this->student->parent_phone ?? '';

        $tab = request()->query('tab');
        if (is_string($tab) && in_array($tab, ['dashboard', 'classes', 'lessons', 'assignments', 'quizzes', 'grades', 'calendar', 'notifications', 'profile', 'past-papers'], true)) {
            $this->activeTab = $tab;
        }
        $classFilter = request()->query('class_filter');
        if ($classFilter !== null && ctype_digit((string) $classFilter)) {
            $this->activeClassFilterId = (int) $classFilter;
        }
    }

    public function updateProfile(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'profileName' => $this->nameRules(),
            'profileEmail' => $this->emailRules($user->id),
            'profilePhone' => ['nullable', 'string', 'max:255'],
            'profileAddress' => ['nullable', 'string', 'max:500'],
            'profileDateOfBirth' => ['nullable', 'date', 'before:today'],
            'profileGender' => ['nullable', 'in:male,female,other'],
            'profileParentName' => ['nullable', 'string', 'max:255'],
            'profileParentPhone' => ['nullable', 'string', 'max:255'],
            'profilePhoto' => ['nullable', 'image', 'max:5120'],
        ], [
            'profileName.required' => 'Please tell us your name.',
            'profileEmail.required' => 'We need an email to reach you.',
            'profileEmail.email' => 'That email does not look quite right. Try again!',
            'profileEmail.unique' => 'That email is already used by another account.',
            'profileDateOfBirth.before' => 'Your date of birth must be in the past.',
            'profilePhoto.image' => 'Please choose an image file for your photo.',
            'profilePhoto.max' => 'Your photo is too big. Pick one under 5 MB.',
        ]);

        $user->name = $validated['profileName'];
        $user->email = $validated['profileEmail'];

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $student = $this->student;
        $student->phone = $validated['profilePhone'];
        $student->address = $validated['profileAddress'];
        $student->date_of_birth = $validated['profileDateOfBirth'] ?: null;
        $student->gender = $validated['profileGender'] ?: null;
        $student->parent_name = $validated['profileParentName'];
        $student->parent_phone = $validated['profileParentPhone'];

        if ($this->profilePhoto instanceof TemporaryUploadedFile) {
            $disk = (string) config('filament.default_filesystem_disk', 'local');
            $old = $student->profile_photo;
            $path = $this->profilePhoto->store('student-profile-photos', $disk);
            $student->profile_photo = $path;

            if ($old) {
                Storage::disk($disk)->delete($old);
            }

            $this->profilePhoto = null;
        }

        $student->save();

        $this->tier = $student->getAgeTier();

        $this->profileMessage = 'Your profile is updated. Nice job!';
        $this->profileMessageType = 'success';
    }

    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => $this->currentPasswordRules(),
            'newPassword' => $this->passwordRules(),
            'newPassword_confirmation' => ['required', 'string'],
        ], [
            'currentPassword.required' => 'Please type your current password.',
            'currentPassword.current_password' => 'Your current password is not correct. Try again!',
            'newPassword.required' => 'Please pick a new password.',
            'newPassword.confirmed' => 'The two new passwords do not match. Try again!',
            'newPassword_confirmation.required' => 'Please repeat your new password.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset('currentPassword', 'newPassword', 'newPassword_confirmation');

        $this->profileMessage = 'Password changed! Keep it a secret!';
        $this->profileMessageType = 'success';
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->activeClassFilterId = null;
        $this->closeQuizAttemptDetail();
    }

    public function openTab(string $tab, ?int $classId = null): void
    {
        $this->activeTab = $tab;
        $this->activeClassFilterId = $classId;
        $this->closeQuizAttemptDetail();
        if ($tab === 'calendar') {
            $this->calendarSelectedDate = null;
            $this->calendarNoteText = '';
        }
    }

    public function openQuizAttemptDetail(int $attemptId): void
    {
        if (! $this->student instanceof Student) {
            return;
        }

        $attempt = $this->student->quizAttempts()
            ->with(['quiz.questions.options', 'answers'])
            ->whereIn('status', ['submitted', 'time_expired'])
            ->whereKey($attemptId)
            ->first();

        if (! $attempt || ! $attempt->quiz || $attempt->quiz->onlyShowsScore()) {
            return;
        }

        $answers = $attempt->answers->keyBy('quiz_question_id');
        $questions = $attempt->quiz->questions->values()->map(function ($question, $index) use ($answers): array {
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
                'options' => $question->options->map(fn ($option): array => [
                    'text' => $option->option_text,
                    'is_correct' => (bool) $option->is_correct,
                    'is_selected' => $isAnswered && (int) $option->id === $selectedId,
                ])->all(),
                'selected_answer' => $selectedOption?->option_text,
                'correct_answer' => $correctOption?->option_text,
                'is_answered' => $isAnswered,
                'is_correct' => (bool) ($answer?->is_correct ?? false),
                'points_awarded' => (float) ($answer?->points_awarded ?? 0),
                'points_possible' => (float) $question->points,
                'explanation' => $question->explanation,
            ];
        })->all();

        $correctCount = collect($questions)->where('is_correct', true)->count();

        $this->gradeDetail = [
            'id' => $attempt->id,
            'quiz_title' => $attempt->quiz->title,
            'attempt_number' => $attempt->attempt_number,
            'score' => (float) ($attempt->score ?? 0),
            'percentage' => (float) ($attempt->percentage ?? 0),
            'passed' => (bool) $attempt->is_passed,
            'status' => $attempt->status,
            'date' => $attempt->completed_at?->format('M j, Y · g:i A'),
            'questions' => $questions,
            'correct_count' => $correctCount,
            'total_questions' => count($questions),
            'ai_analysis' => is_array($attempt->ai_analysis) ? $attempt->ai_analysis : null,
        ];

        $this->gradeDetailOpen = true;
    }

    public function closeQuizAttemptDetail(): void
    {
        $this->gradeDetailOpen = false;
        $this->gradeDetail = null;
    }

    public function prevCalendarMonth(): void
    {
        $m = Carbon::create($this->calendarYear ?: now()->year, $this->calendarMonth ?: now()->month, 1)
            ->subMonth();
        $this->calendarYear = $m->year;
        $this->calendarMonth = $m->month;
        $this->calendarSelectedDate = null;
        $this->calendarNoteText = '';
    }

    public function nextCalendarMonth(): void
    {
        $m = Carbon::create($this->calendarYear ?: now()->year, $this->calendarMonth ?: now()->month, 1)
            ->addMonth();
        $this->calendarYear = $m->year;
        $this->calendarMonth = $m->month;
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
        if (! $date || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date) || ! $this->student) {
            return;
        }

        $trimmed = trim($this->calendarNoteText);
        if ($trimmed === '') {
            return;
        }

        // Always create a new note — multiple notes per day are now supported
        $this->student->calendarNotes()->create([
            'note_date' => $date,
            'content' => $trimmed,
        ]);

        $this->calendarNoteText = '';
    }

    public function updateCalendarNote(int $noteId, string $text): void
    {
        if (! $this->student) {
            return;
        }

        $trimmed = trim($text);
        if ($trimmed === '') {
            return;
        }

        $this->student->calendarNotes()->where('id', $noteId)->update(['content' => $trimmed]);
    }

    public function deleteCalendarNote(int $noteId): void
    {
        if (! $this->student) {
            return;
        }

        $this->student->calendarNotes()->where('id', $noteId)->delete();
    }

    public function switchContext(string $key): void
    {
        if (! $this->student) {
            return;
        }

        $service = app(StudentContextService::class);
        $service->setActiveContext($this->student, $key);
        $contexts = $service->getContextsFor($this->student);
        $this->activeContext = $service->getActiveContext($this->student, $contexts);
        $this->allContexts = $service->getContextsGroupedBySchool($this->student, $contexts);
    }

    public string $notificationFilter = 'all'; // 'all', 'unread', 'assignment', 'quiz', 'lesson', 'announcement'

    public string $notificationSearch = '';

    public function setNotificationFilter(string $filter): void
    {
        $this->notificationFilter = in_array($filter, ['all', 'unread', 'assignment', 'quiz', 'lesson', 'announcement'], true)
            ? $filter
            : 'all';
    }

    public function markNotificationAsRead(int $notificationId): void
    {
        $user = Auth::user();
        $notification = Notification::find($notificationId);

        if ($user && $notification) {
            app(NotificationService::class)->markAsRead($user, $notification);
            $this->dispatch('notification-updated');
        }
    }

    public function markAllNotificationsAsRead(): void
    {
        $user = Auth::user();

        if ($user) {
            app(NotificationService::class)->markAllAsRead($user);
            $this->dispatch('notification-updated');
        }
    }

    public function refreshContext(): void
    {
        $service = app(StudentContextService::class);
        $contexts = $service->getContextsFor($this->student);
        $this->activeContext = $service->getActiveContext($this->student, $contexts);
        $this->allContexts = $service->getContextsGroupedBySchool($this->student, $contexts);
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirect('/student/login');
    }

    #[On('open-tab')]
    public function openTabFromEvent($tab = 'dashboard'): void
    {
        if (is_array($tab)) {
            $tab = $tab['tab'] ?? $tab[0] ?? 'dashboard';
        }

        $this->setTab((string) $tab);
    }

    /**
     * Published past papers for subjects assigned to any of the student's classes.
     *
     * @return Collection<int, AcademicSubject>
     */
    protected function assignedPastPaperGroups(): Collection
    {
        $student = $this->student;

        if ($this->activeTab !== 'past-papers' || ! $student instanceof Student) {
            return collect();
        }

        $classIds = $student->classes()->pluck('learning_classes.id');

        if ($classIds->isEmpty()) {
            return collect();
        }

        return AcademicSubject::query()
            ->whereHas('learningClasses', fn ($query) => $query->whereIn('learning_classes.id', $classIds))
            ->where('is_active', true)
            ->with([
                'grade',
                'pastPapers' => fn ($query) => $query
                    ->where('is_published', true)
                    ->with('language')
                    ->orderBy('year', 'desc')
                    ->orderBy('sort_order')
                    ->orderBy('title'),
                'learningClasses' => fn ($query) => $query
                    ->whereIn('learning_classes.id', $classIds)
                    ->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn (AcademicSubject $subject) => $subject->pastPapers->isNotEmpty())
            ->values();
    }

    protected function getViewData(): array
    {
        $user = auth()->user();
        // Play time only appears on the kids dashboard, so skip the balance
        // query entirely for junior and senior students.
        $playtimeMinutes = ($this->tier === 'kids' && $this->student)
            ? $this->student->playtimeBalanceMinutes()
            : 0;

        // Notification queries are only needed when the notifications tab is
        // visible — skip them entirely on every other tab.
        if ($this->activeTab !== 'notifications') {
            return [
                'tier' => $this->tier,
                'student' => $this->student,
                'activeContext' => $this->activeContext,
                'allContexts' => $this->allContexts,
                'firstName' => explode(' ', $this->profileName ?: 'Student')[0],
                'playtimeMinutes' => $playtimeMinutes,
                'notifications' => collect(),
                'allNotificationsCount' => 0,
                'notifStats' => [
                    'total' => 0,
                    'unread' => 0,
                    'assignments' => 0,
                    'quizzes' => 0,
                    'lessons' => 0,
                    'announcements' => 0,
                ],
                'notificationFilter' => $this->notificationFilter,
                'notificationSearch' => $this->notificationSearch,
                'pastPaperGroups' => $this->assignedPastPaperGroups(),
            ];
        }

        $service = app(NotificationService::class);

        $query = Notification::query()->with(['sender', 'recipients']);
        $rawNotifications = $service->scopeQueryFor($user, $query)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $readIds = $service->readRecipientIdsFor($user);

        $allFormatted = $rawNotifications->map(function (Notification $n) use ($service, $user, $readIds) {
            $isRead = $readIds->contains($n->getKey());
            $mentionType = $n->mention_type?->value;

            return [
                'id' => $n->getKey(),
                'title' => $n->title,
                'body' => $n->body,
                'icon' => $n->icon,
                'color' => $n->color ?: 'primary',
                'mention_type' => $mentionType,
                'created_at' => $n->created_at,
                'sender' => $n->sender?->name ?? 'System',
                'is_read' => $isRead,
                'mention_label' => $service->mentionLabel($n),
                'mention_url' => $service->mentionUrl($user, $n),
            ];
        });

        // Compute counts
        $unreadCount = $allFormatted->where('is_read', false)->count();
        $assignmentCount = $allFormatted->where('mention_type', 'assignment')->count();
        $quizCount = $allFormatted->where('mention_type', 'quiz')->count();
        $lessonCount = $allFormatted->where('mention_type', 'lesson')->count();
        $announcementCount = $allFormatted->whereNull('mention_type')->count();

        // Apply search and filter
        $filtered = $allFormatted;

        if ($this->notificationFilter === 'unread') {
            $filtered = $filtered->where('is_read', false);
        } elseif ($this->notificationFilter === 'assignment') {
            $filtered = $filtered->where('mention_type', 'assignment');
        } elseif ($this->notificationFilter === 'quiz') {
            $filtered = $filtered->where('mention_type', 'quiz');
        } elseif ($this->notificationFilter === 'lesson') {
            $filtered = $filtered->where('mention_type', 'lesson');
        } elseif ($this->notificationFilter === 'announcement') {
            $filtered = $filtered->whereNull('mention_type');
        }

        if (filled($this->notificationSearch)) {
            $term = mb_strtolower(trim($this->notificationSearch));
            $filtered = $filtered->filter(function ($item) use ($term) {
                return str_contains(mb_strtolower($item['title'] ?? ''), $term)
                    || str_contains(mb_strtolower($item['body'] ?? ''), $term)
                    || str_contains(mb_strtolower($item['sender'] ?? ''), $term)
                    || str_contains(mb_strtolower($item['mention_label'] ?? ''), $term);
            });
        }

        return [
            'tier' => $this->tier,
            'student' => $this->student,
            'activeContext' => $this->activeContext,
            'allContexts' => $this->allContexts,
            'firstName' => explode(' ', $this->profileName ?: 'Student')[0],
            'playtimeMinutes' => $playtimeMinutes,
            'notifications' => $filtered->values(),
            'allNotificationsCount' => $allFormatted->count(),
            'notifStats' => [
                'total' => $allFormatted->count(),
                'unread' => $unreadCount,
                'assignments' => $assignmentCount,
                'quizzes' => $quizCount,
                'lessons' => $lessonCount,
                'announcements' => $announcementCount,
            ],
            'notificationFilter' => $this->notificationFilter,
            'notificationSearch' => $this->notificationSearch,
            'pastPaperGroups' => $this->assignedPastPaperGroups(),
        ];
    }
}
