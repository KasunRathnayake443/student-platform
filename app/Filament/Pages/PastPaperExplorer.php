<?php

namespace App\Filament\Pages;

use App\Models\AcademicGrade;
use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use App\Models\PastPaper;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PastPaperExplorer extends Page
{
    protected string $view = 'filament.pages.past-paper-explorer';

    protected static ?string $title = 'Past Papers';

    protected static ?string $slug = 'past-paper-explorer';

    protected static ?string $navigationLabel = 'Past Papers';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 20;

    public ?int $gradeId = null;

    public ?int $subjectId = null;

    public ?int $languageId = null;

    public string $search = '';

    public ?string $actionType = null;

    public ?int $actionRecordId = null;

    public function currentLevel(): string
    {
        if (! $this->gradeId) {
            return 'grades';
        }

        if (! $this->subjectId) {
            return 'subjects';
        }

        if (! $this->languageId) {
            return 'languages';
        }

        return 'papers';
    }

    public function getLevelProperty(): string
    {
        return $this->currentLevel();
    }

    public function getCurrentGradeProperty(): ?AcademicGrade
    {
        return AcademicGrade::find($this->gradeId);
    }

    public function getCurrentSubjectProperty(): ?AcademicSubject
    {
        if (! $this->gradeId || ! $this->subjectId) {
            return null;
        }

        return AcademicSubject::where('academic_grade_id', $this->gradeId)->find($this->subjectId);
    }

    public function getCurrentLanguageProperty(): ?AcademicLanguage
    {
        if (! $this->subjectId) {
            return null;
        }

        return AcademicLanguage::where('academic_subject_id', $this->subjectId)->find($this->languageId);
    }

    public function getHeadingTextProperty(): string
    {
        return match ($this->currentLevel()) {
            'grades' => 'Grades',
            'subjects' => 'Subjects',
            'languages' => 'Languages',
            default => 'Past Papers',
        };
    }

    public function getDescriptionTextProperty(): string
    {
        return match ($this->currentLevel()) {
            'grades' => 'Open a grade folder to manage its subjects and past papers.',
            'subjects' => 'Subjects in '.($this->currentGrade?->name ?? 'this grade').'. Open a subject to continue.',
            'languages' => 'Languages for '.($this->currentSubject?->name ?? 'this subject').'. Open a language to see its papers.',
            default => 'Papers for '.($this->currentSubject?->name ?? 'this subject').' / '.($this->currentLanguage?->name ?? 'this language').'.',
        };
    }

    public function getBreadcrumbsProperty(): array
    {
        $items = [
            ['label' => 'Past Papers', 'level' => 'grades'],
        ];

        if ($grade = $this->currentGrade) {
            $items[] = ['label' => $grade->name, 'level' => 'subjects'];
        }

        if ($subject = $this->currentSubject) {
            $items[] = ['label' => $subject->name, 'level' => 'languages'];
        }

        if ($language = $this->currentLanguage) {
            $items[] = ['label' => $language->name, 'level' => 'papers'];
            $items[] = ['label' => 'Papers', 'level' => null];
        }

        return $items;
    }

    public function getFoldersProperty(): Collection
    {
        $search = trim($this->search);

        return match ($this->currentLevel()) {
            'grades' => AcademicGrade::query()
                ->withCount(['subjects', 'pastPapers'])
                ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (AcademicGrade $grade) => (object) [
                    'id' => $grade->getKey(),
                    'name' => $grade->name,
                    'type' => 'grade',
                    'count' => $grade->subjects_count,
                    'count_label' => $grade->subjects_count.' '.Str::plural('subject', $grade->subjects_count),
                    'meta' => $grade->past_papers_count.' '.Str::plural('paper', $grade->past_papers_count),
                    'active' => $grade->is_active,
                ]),

            'subjects' => AcademicSubject::query()
                ->where('academic_grade_id', $this->gradeId)
                ->withCount('pastPapers')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (AcademicSubject $subject) => (object) [
                    'id' => $subject->getKey(),
                    'name' => $subject->name,
                    'type' => 'subject',
                    'count' => $subject->past_papers_count,
                    'count_label' => $subject->past_papers_count.' '.Str::plural('paper', $subject->past_papers_count),
                    'meta' => $subject->is_active ? 'Active' : 'Inactive',
                    'active' => $subject->is_active,
                ]),

            'languages' => AcademicLanguage::query()
                ->where('academic_subject_id', $this->subjectId)
                ->withCount(['pastPapers' => fn ($query) => $query->where('academic_subject_id', $this->subjectId)])
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                }))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (AcademicLanguage $language) => (object) [
                    'id' => $language->getKey(),
                    'name' => $language->name,
                    'type' => 'language',
                    'count' => $language->past_papers_count,
                    'count_label' => $language->past_papers_count.' '.Str::plural('paper', $language->past_papers_count),
                    'meta' => $language->code ?: ($language->is_active ? 'Active' : 'Inactive'),
                    'active' => $language->is_active,
                ]),

            default => collect(),
        };
    }

    public function getPapersProperty(): Collection
    {
        if ($this->currentLevel() !== 'papers') {
            return collect();
        }

        $search = trim($this->search);

        return PastPaper::query()
            ->where('academic_subject_id', $this->subjectId)
            ->where('academic_language_id', $this->languageId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('exam_type', 'like', "%{$search}%");
                });
            })
            ->orderBy('year', 'desc')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();
    }

    public function openGrade(int $id): void
    {
        $this->gradeId = $id;
        $this->subjectId = null;
        $this->languageId = null;
        $this->search = '';
    }

    public function openSubject(int $id): void
    {
        $this->subjectId = $id;
        $this->languageId = null;
        $this->search = '';
    }

    public function openLanguage(int $id): void
    {
        $this->languageId = $id;
        $this->search = '';
    }

    public function goTo(string $level): void
    {
        if ($level === 'grades') {
            $this->gradeId = $this->subjectId = $this->languageId = null;
        } elseif ($level === 'subjects') {
            $this->subjectId = $this->languageId = null;
        } elseif ($level === 'languages') {
            $this->languageId = null;
        }

        $this->search = '';
    }

    public function editItem(string $type, int $id): void
    {
        $this->actionType = $type;
        $this->actionRecordId = $id;
        $this->mountAction('editItem');
    }

    public function deleteItem(string $type, int $id): void
    {
        $this->actionType = $type;
        $this->actionRecordId = $id;
        $this->mountAction('deleteItem');
    }

    protected function getHeaderActions(): array
    {
        return $this->currentLevelHeaderActions();
    }

    /**
     * Filament caches header actions once per request, which leaves the
     * previous folder's button visible after an in-page navigation. Resolve
     * them at render time so the button always matches the folder on screen.
     */
    public function getCachedHeaderActions(): array
    {
        $actions = $this->currentLevelHeaderActions();

        foreach ($actions as $action) {
            $this->cacheAction($action);
        }

        return $actions;
    }

    protected function currentLevelHeaderActions(): array
    {
        return match ($this->currentLevel()) {
            'grades' => [$this->createGradeAction()],
            'subjects' => [$this->createSubjectAction()],
            'languages' => [$this->createLanguageAction()],
            default => [$this->uploadPaperAction()],
        };
    }

    public function createGradeAction(): Action
    {
        return Action::make('createGrade')
            ->label('New Grade')
            ->icon('heroicon-o-plus')
            ->form([
                TextInput::make('name')
                    ->label('Grade Name')
                    ->placeholder('e.g. Grade 10')
                    ->required()
                    ->maxLength(255)
                    ->unique('academic_grades'),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->action(function (array $data): void {
                AcademicGrade::create($data);
                $this->notifySuccess('Grade created.');
            });
    }

    public function createSubjectAction(): Action
    {
        return Action::make('createSubject')
            ->label('New Subject')
            ->icon('heroicon-o-plus')
            ->form([
                TextInput::make('name')
                    ->label('Subject Name')
                    ->placeholder('e.g. Mathematics')
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        Rule::unique('academic_subjects', 'name')
                            ->where(fn ($query) => $query->where('academic_grade_id', $this->gradeId)),
                    ]),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->action(function (array $data): void {
                AcademicSubject::create($data + ['academic_grade_id' => $this->gradeId]);
                $this->notifySuccess('Subject created.');
            });
    }

    public function createLanguageAction(): Action
    {
        return Action::make('createLanguage')
            ->label('New Language')
            ->icon('heroicon-o-plus')
            ->form([
                TextInput::make('name')
                    ->label('Language / Medium')
                    ->placeholder('e.g. Sinhala')
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        Rule::unique('academic_languages', 'name')
                            ->where(fn ($query) => $query->where('academic_subject_id', $this->subjectId)),
                    ]),
                TextInput::make('code')
                    ->label('Code')
                    ->placeholder('e.g. si')
                    ->maxLength(10)
                    ->nullable()
                    ->rules([
                        Rule::unique('academic_languages', 'code')
                            ->where(fn ($query) => $query->where('academic_subject_id', $this->subjectId)),
                    ]),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->action(function (array $data): void {
                AcademicLanguage::create($data + ['academic_subject_id' => $this->subjectId]);
                $this->notifySuccess('Language created.');
            });
    }

    public function uploadPaperAction(): Action
    {
        return Action::make('uploadPaper')
            ->label('Upload Past Paper')
            ->icon('heroicon-o-arrow-up-tray')
            ->modalWidth('2xl')
            ->form($this->paperForm(isCreate: true))
            ->action(function (array $data): void {
                PastPaper::create($data + [
                    'academic_subject_id' => $this->subjectId,
                    'academic_language_id' => $this->languageId,
                ]);
                $this->notifySuccess('Past paper uploaded.');
            });
    }

    public function editItemAction(): Action
    {
        return Action::make('editItem')
            ->label('Edit')
            ->modalHeading(fn (): string => 'Edit '.$this->actionLabel())
            ->modalWidth('2xl')
            ->record(fn (): ?Model => $this->resolveRecord())
            ->form(fn (): array => $this->editFormSchema())
            ->action(function (array $data): void {
                $record = $this->resolveRecord();
                $record?->update($data);
                $this->resetActionSelection();
                $this->notifySuccess('Changes saved.');
            });
    }

    public function deleteItemAction(): Action
    {
        return Action::make('deleteItem')
            ->label('Delete')
            ->color('danger')
            ->icon('heroicon-o-trash')
            ->requiresConfirmation()
            ->modalHeading(fn (): string => 'Delete '.$this->actionLabel().'?')
            ->modalDescription('This also removes past papers stored inside this item.')
            ->modalSubmitActionLabel('Delete')
            ->action(function (): void {
                $type = $this->actionType;
                $id = $this->actionRecordId;
                $label = $this->actionLabel();

                $this->resolveRecord()?->delete();

                if ($type === 'grade' && $this->gradeId === $id) {
                    $this->goTo('grades');
                } elseif ($type === 'subject' && $this->subjectId === $id) {
                    $this->goTo('subjects');
                } elseif ($type === 'language' && $this->languageId === $id) {
                    $this->goTo('languages');
                }

                $this->resetActionSelection();
                $this->notifySuccess($label.' deleted.');
            });
    }

    protected function paperForm(bool $isCreate): array
    {
        return [
            TextInput::make('title')
                ->label('Paper Title')
                ->placeholder('e.g. 2024 Final Examination Paper')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            TextInput::make('year')
                ->label('Year')
                ->numeric()
                ->integer()
                ->minValue(1900)
                ->maxValue(2100),

            TextInput::make('exam_type')
                ->label('Exam Type')
                ->placeholder('e.g. Final, Trial, Midterm')
                ->maxLength(100),

            Textarea::make('description')
                ->label('Description')
                ->rows(2)
                ->maxLength(1000)
                ->columnSpanFull(),

            FileUpload::make('file_path')
                ->label('Paper File (PDF or Word)')
                ->disk('public')
                ->directory('past-papers')
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ])
                ->maxSize(51200)
                ->storeFileNamesIn('original_name')
                ->required($isCreate)
                ->columnSpanFull(),

            Toggle::make('is_published')
                ->label('Published')
                ->default(true),

            TextInput::make('sort_order')
                ->label('Sort Order')
                ->numeric()
                ->integer()
                ->default(0)
                ->required(),
        ];
    }

    protected function editFormSchema(): array
    {
        return match ($this->actionType) {
            'grade' => [
                TextInput::make('name')
                    ->label('Grade Name')
                    ->required()
                    ->maxLength(255)
                    ->unique('academic_grades', ignoreRecord: true),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->required(),
                Toggle::make('is_active')->label('Active'),
            ],

            'subject' => [
                Select::make('academic_grade_id')
                    ->label('Grade')
                    ->options(AcademicGrade::query()->orderBy('sort_order')->orderBy('name')->pluck('name', 'id'))
                    ->disabled()
                    ->deferred(),
                TextInput::make('name')
                    ->label('Subject Name')
                    ->required()
                    ->maxLength(255)
                    ->rules(function (): array {
                        $record = $this->resolveRecord();
                        $rule = Rule::unique('academic_subjects', 'name')
                            ->where(fn ($query) => $query->where('academic_grade_id', $record?->academic_grade_id));

                        if ($record) {
                            $rule->ignore($record->getKey());
                        }

                        return [$rule];
                    }),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->required(),
                Toggle::make('is_active')->label('Active'),
            ],

            'language' => [
                TextInput::make('name')
                    ->label('Language / Medium')
                    ->required()
                    ->maxLength(255)
                    ->rules(function (): array {
                        $record = $this->resolveRecord();
                        $rule = Rule::unique('academic_languages', 'name')
                            ->where(fn ($query) => $query->where('academic_subject_id', $record?->academic_subject_id));

                        if ($record) {
                            $rule->ignore($record->getKey());
                        }

                        return [$rule];
                    }),
                TextInput::make('code')
                    ->label('Code')
                    ->maxLength(10)
                    ->nullable()
                    ->rules(function (): array {
                        $record = $this->resolveRecord();
                        $rule = Rule::unique('academic_languages', 'code')
                            ->where(fn ($query) => $query->where('academic_subject_id', $record?->academic_subject_id));

                        if ($record) {
                            $rule->ignore($record->getKey());
                        }

                        return [$rule];
                    }),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->required(),
                Toggle::make('is_active')->label('Active'),
            ],

            default => $this->paperForm(isCreate: false),
        };
    }

    protected function resolveRecord(): ?Model
    {
        if (! $this->actionType || ! $this->actionRecordId) {
            return null;
        }

        return match ($this->actionType) {
            'grade' => AcademicGrade::find($this->actionRecordId),
            'subject' => AcademicSubject::find($this->actionRecordId),
            'language' => AcademicLanguage::where('academic_subject_id', $this->subjectId)->find($this->actionRecordId),
            'paper' => PastPaper::find($this->actionRecordId),
            default => null,
        };
    }

    protected function actionLabel(): string
    {
        return match ($this->actionType) {
            'grade' => 'Grade',
            'subject' => 'Subject',
            'language' => 'Language',
            'paper' => 'Past Paper',
            default => 'Item',
        };
    }

    protected function resetActionSelection(): void
    {
        $this->actionType = null;
        $this->actionRecordId = null;
    }

    protected function notifySuccess(string $message): void
    {
        Notification::make()
            ->success()
            ->title($message)
            ->send();
    }
}
