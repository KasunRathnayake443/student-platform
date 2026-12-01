@php
    use Illuminate\Support\Carbon;

    $activeClasses    = $activeContext ? $activeContext['classes'] : collect();
    $activeSchoolName = $activeContext ? ($activeContext['school']->name ?? 'School') : 'School';
    $activeGradeName  = $activeContext ? ($activeContext['grade']->name  ?? 'Grade')  : 'Grade';

    // Quiz stats ($quizAttempts, $quizAvgPct, $quizPassed, $recentQuizzes, $chartData)
    // come from the main dashboard block — already batched there.

    // Assignments: derive for the ACTIVE context from the parent's batched maps
    $allAssignments     = collect();
    $pendingAssignments = collect();
    foreach ($activeClasses as $class) {
        $list = $assignmentsByClassId[$class->id] ?? collect();
        $allAssignments     = $allAssignments->merge($list);
        $pendingAssignments = $pendingAssignments->merge(
            $list->filter(fn ($a) => ! $a->isClosedForSubmissions() && ! isset($studentSubmissionMap[$a->id]))
        );
    }
    $pendingAssignments = $pendingAssignments->sortBy('end_at')->values();

    // Submitted count (rows, as before)
    $submittedCount = ($student && $allAssignments->isNotEmpty())
        ? $studentSubmissions->whereIn('assignment_id', $allAssignments->pluck('id')->all())->count()
        : 0;

    // Live-search index for the topbar search bar (e-commerce style dropdown)
    $searchIndex = [];
    foreach ($activeClasses->take(6) as $class) {
        $searchIndex[] = [
            'type' => 'class',
            'label' => (string) $class->name,
            'sub'   => (string) ($class->teachers->first()?->user?->name ?? 'Subject'),
            'url'   => \App\Filament\Student\Pages\Dashboard::getUrl(['tab' => 'classes']),
            'hay'   => $class->name . ' ' . ($class->teachers->first()?->user?->name ?? ''),
        ];
    }
    foreach ($pendingAssignments->take(8) as $assignment) {
        $due = $assignment->end_at ? \Carbon\Carbon::parse($assignment->end_at)->format('M j') : '';
        $cls = (string) ($assignment->learningClass->name ?? '');
        $searchIndex[] = [
            'type' => 'assignment',
            'label' => (string) $assignment->title,
            'sub'   => trim($cls . ($due ? ' · Due ' . $due : '')),
            'url'   => \App\Filament\Student\Pages\AssignmentView::getUrl(['assignment' => $assignment->id]),
            'hay'   => $assignment->title . ' ' . $cls,
        ];
    }
    foreach ($recentQuizzes as $attempt) {
        $quiz = $attempt->quiz;
        $pct = (int) round((float) $attempt->percentage);
        $searchIndex[] = [
            'type' => 'quiz',
            'label' => (string) ($quiz->title ?? 'Quiz'),
            'sub'   => $pct . '%' . ($attempt->is_passed ? ' · Passed' : ' · Needs review'),
            'url'   => \App\Filament\Student\Pages\QuizAttempt::getUrl(['quiz' => $quiz?->id ?: 0]),
            'hay'   => (string) ($quiz->title ?? ''),
        ];
    }
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

/* ── Senior Dashboard (Modern Light Theme) ── */
.sd-wrap {
    font-family: 'Inter', system-ui, sans-serif;
    min-height: 100%;
    background: #f8fafc;
    color: #334155;
    display: flex;
    margin: 0;
}

/* Sidebar */
.sd-sidebar {
    width: 220px;
    min-height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}
.sd-logo {
    padding: 1.5rem 1.25rem 1rem;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #7c3aed;
    border-bottom: 1px solid #e2e8f0;
}
.sd-nav { padding: 0.75rem 0; flex: 1; }
.sd-nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 1.25rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: #64748b;
    cursor: pointer;
    transition: all 0.15s;
    border-left: 3px solid transparent;
    text-decoration: none;
}
.sd-nav-item:hover { color: #1e293b; background: #f1f5f9; }
.sd-nav-item.active {
    color: #7c3aed;
    background: #f5f3ff;
    border-left-color: #7c3aed;
    font-weight: 600;
}
.sd-nav-icon { width: 18px; opacity: 0.8; }

/* School context in sidebar */
.sd-contexts {
    padding: 0.75rem 1.25rem 1.25rem;
    border-top: 1px solid #e2e8f0;
}
.sd-ctx-label {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #94a3b8;
    font-weight: 700;
    margin-bottom: 0.5rem;
}
.sd-ctx-pill {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.45rem 0.65rem;
    border-radius: 0.5rem;
    font-size: 0.78rem;
    font-weight: 600;
    margin-bottom: 0.35rem;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.15s;
}
.sd-ctx-pill.active {
    background: #f5f3ff;
    border-color: #ddd6fe;
    color: #7c3aed;
}
.sd-ctx-pill:not(.active) { color: #64748b; }
.sd-ctx-pill:not(.active):hover { background: #f1f5f9; color: #334155; }
.sd-ctx-grade { font-size: 0.65rem; opacity: 0.7; }

/* Main content area */
.sd-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

/* Topbar */
.sd-topbar {
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    padding: 1.5rem 2.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.sd-topbar-left h2 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 0.2rem;
}
.sd-topbar-left p { font-size: 0.8rem; color: #64748b; margin: 0; }
.sd-context-pill {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    background: #f5f3ff;
    border: 1px solid #e9d5ff;
    border-radius: 0.5rem;
    padding: 0.4rem 0.8rem;
    font-size: 0.8rem;
    color: #7c3aed;
    font-weight: 600;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Search bar */
.sd-search {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
    color: #64748b;
    font-size: 0.85rem;
    width: 19rem;
    max-width: 100%;
}
.sd-search input {
    border: none;
    background: transparent;
    outline: none;
    font-family: inherit;
    font-size: 0.85rem;
    color: #334155;
    width: 100%;
}
.sd-search input::placeholder { color: #94a3b8; }
.sd-search-clear {
    border: none;
    background: #e2e8f0;
    color: #64748b;
    width: 1.4rem;
    height: 1.4rem;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
    padding: 0;
}
.sd-search-clear:hover { background: #cbd5e1; color: #0f172a; }

/* Main padding */
.sd-main {
    padding: 1.75rem 2.5rem 3rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* KPI cards */
.sd-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}
@media (max-width: 900px) { .sd-kpi-row { grid-template-columns: repeat(2, 1fr); } }
.sd-kpi {
    background: #ffffff;
    border-radius: 0.875rem;
    padding: 1.25rem;
    border: 1px solid #e2e8f0;
    border-top: 3px solid;
    transition: transform 0.15s;
}
.sd-kpi:hover { transform: translateY(-2px); }
.sd-kpi:nth-child(1) { border-top-color: #7c3aed; }
.sd-kpi:nth-child(2) { border-top-color: #3b82f6; }
.sd-kpi:nth-child(3) { border-top-color: #14b8a6; }
.sd-kpi:nth-child(4) { border-top-color: #f59e0b; }
.sd-kpi-label { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; margin-bottom: 0.4rem; }
.sd-kpi-value { font-size: 2rem; font-weight: 800; color: #0f172a; line-height: 1; }
.sd-kpi-sub   { font-size: 0.775rem; color: #64748b; margin-top: 0.3rem; }

/* Two column */
.sd-two-col {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 1.5rem;
}
@media (max-width: 900px) { .sd-two-col { grid-template-columns: 1fr; } }

/* Cards */
.sd-card {
    background: #ffffff;
    border-radius: 0.875rem;
    padding: 1.25rem;
    border: 1px solid #e2e8f0;
}
.sd-card-title {
    font-size: 0.875rem;
    font-weight: 700;
    color: #94a3b8;
    margin: 0 0 1rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

/* Chart */
.sd-chart-container {
    position: relative;
    height: 160px;
    display: flex;
    align-items: flex-end;
    gap: 4px;
}
.sd-chart-bar-wrap {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    height: 100%;
}
.sd-chart-bar {
    width: 100%;
    min-height: 4px;
    background: linear-gradient(180deg, #c084fc, #7c3aed);
    border-radius: 3px 3px 0 0;
    opacity: 0.85;
    transition: opacity 0.2s;
}
.sd-chart-bar:hover { opacity: 1; }
.sd-chart-label { font-size: 0.6rem; color: #94a3b8; white-space: nowrap; }

/* Assignment list */
.sd-assign-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.7rem 0;
    border-bottom: 1px solid #f1f5f9;
}
.sd-assign-item:last-child { border-bottom: none; }
.sd-assign-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    margin-top: 6px;
    flex-shrink: 0;
}
.sd-assign-dot.urgent { background: #ef4444; box-shadow: 0 0 4px rgba(239,68,68,0.3); }
.sd-assign-dot.soon   { background: #f97316; }
.sd-assign-dot.normal { background: #22c55e; }
.sd-assign-title { font-size: 0.875rem; font-weight: 600; color: #1e293b; }
.sd-assign-meta  { font-size: 0.75rem;  color: #64748b; margin-top: 0.15rem; }
.sd-assign-due {
    margin-left: auto;
    font-size: 0.75rem;
    font-weight: 600;
    color: #94a3b8;
    flex-shrink: 0;
    padding-left: 0.5rem;
}

/* Class table */
.sd-class-table { width: 100%; border-collapse: collapse; }
.sd-class-table th {
    text-align: left;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 700;
    padding: 0 0 0.6rem;
    border-bottom: 1px solid #e2e8f0;
}
.sd-class-table td {
    padding: 0.7rem 0;
    font-size: 0.85rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.sd-class-table tr:last-child td { border-bottom: none; }
.sd-class-name-cell { font-weight: 600; color: #1e293b; }
.sd-class-teacher-cell { color: #64748b; font-size: 0.8rem; }
.sd-status-tag {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.2rem 0.6rem;
    border-radius: 0.375rem;
}
.sd-status-tag.ok   { background: #dcfce7;  color: #15803d; }
.sd-status-tag.warn { background: #fee2e2;  color: #b91c1c; }
.sd-status-tag.pend { background: #f5f3ff;  color: #7c3aed; }

/* Quiz history table */
.sd-quiz-table { width: 100%; border-collapse: collapse; }
.sd-quiz-table th {
    text-align: left;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 700;
    padding: 0 0 0.5rem;
    border-bottom: 1px solid #e2e8f0;
}
.sd-quiz-table td {
    padding: 0.65rem 0;
    font-size: 0.85rem;
    border-bottom: 1px solid #f1f5f9;
}
.sd-quiz-table tr:last-child td { border-bottom: none; }
.sd-quiz-table .pct { font-weight: 700; color: #1e293b; }
.sd-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.15rem 0.55rem;
    border-radius: 0.375rem;
}
.sd-badge.pass { background: #dcfce7;  color: #15803d; }
.sd-badge.fail { background: #fee2e2; color: #b91c1c; }

.sd-empty { color: #94a3b8; font-size: 0.875rem; padding: 1rem 0; text-align: center; }

/* ── Live search dropdown (e-commerce style) ── */
[x-cloak] { display: none !important; }
.sd-search-wrap { position: relative; }
.sd-search-dropdown {
    position: absolute;
    top: calc(100% + 0.5rem);
    left: 0;
    right: 0;
    z-index: 60;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 0.875rem;
    box-shadow: 0 18px 45px -10px rgba(15, 23, 42, 0.22);
    overflow: hidden;
    max-height: 22rem;
    overflow-y: auto;
}
.sd-search-results { padding: 0.35rem; }
.sd-search-group-head {
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    padding: 0.5rem 0.75rem 0.35rem;
}
.sd-search-item {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.6rem 0.75rem;
    border-radius: 0.75rem;
    text-decoration: none;
    transition: background 0.12s ease;
}
.sd-search-item:hover { background: #f1f5f9; }
.sd-search-item-icon {
    flex-shrink: 0;
    width: 2.1rem;
    height: 2.1rem;
    border-radius: 0.6rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    background: #f1f5f9;
}
.sd-search-item-body { flex: 1; min-width: 0; }
.sd-search-item-name {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: #0f172a;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
}
.sd-search-item-sub {
    display: block;
    font-size: 0.75rem;
    color: #64748b;
    margin-top: 0.05rem;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
}
.sd-search-item-go { color: #cbd5e1; font-size: 0.9rem; flex-shrink: 0; }
.sd-search-empty {
    padding: 1rem 0.9rem;
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
    text-align: center;
}

/* ── Mobile & Tablet Responsive ── */
@media (max-width: 860px) {
    .sd-topbar { padding: 1.25rem 1.25rem; }
    .sd-main { padding: 1.25rem 1.25rem 2.5rem; gap: 1.25rem; }
}
@media (max-width: 640px) {
    .sd-topbar { padding: 1rem; gap: 0.75rem; }
    .sd-topbar-left { width: 100%; }
    .sd-topbar-right { width: 100%; justify-content: space-between; }
    .sd-search-wrap { width: 100%; order: 3; }
    .sd-search { width: 100%; box-sizing: border-box; }
    .sd-context-pill { max-width: calc(100% - 3.5rem); }
    .sd-main { padding: 1rem 1rem 2rem; gap: 1rem; }
    .sd-kpi-row { gap: 0.75rem; }
    .sd-kpi { padding: 1rem; }
    .sd-kpi-value { font-size: 1.5rem; }
    .sd-card { padding: 1rem; }
    .sd-chart-container { height: 130px; gap: 2px; }
    .sd-chart-label { font-size: 0.52rem; }

    /* Responsive stacked tables */
    .sd-class-table thead,
    .sd-quiz-table thead {
        display: none;
    }
    .sd-class-table,
    .sd-class-table tbody,
    .sd-quiz-table,
    .sd-quiz-table tbody {
        display: block;
        width: 100%;
    }
    .sd-class-table tr,
    .sd-quiz-table tr {
        display: block;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.75rem 0.9rem;
        margin-bottom: 0.65rem;
    }
    .sd-class-table tr:last-child,
    .sd-quiz-table tr:last-child {
        margin-bottom: 0;
    }
    .sd-class-table td,
    .sd-quiz-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.35rem 0;
        border-bottom: 1px dashed #e2e8f0;
        text-align: right;
    }
    .sd-class-table td:last-child,
    .sd-quiz-table td:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .sd-class-table td:first-child,
    .sd-quiz-table td:first-child {
        padding-top: 0;
    }
    .sd-class-table td::before,
    .sd-quiz-table td::before {
        content: attr(data-label);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #94a3b8;
        text-align: left;
        flex-shrink: 0;
    }
}
@media (max-width: 380px) {
    .sd-kpi-row { grid-template-columns: 1fr; }
}
</style>

<div class="sd-wrap">

    <script type="application/json" id="senior-search-index">{!! json_encode($searchIndex, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>



    {{-- ── CONTENT ── --}}
    <div class="sd-content">

        {{-- Topbar --}}
        <div class="sd-topbar">
            <div class="sd-topbar-left" style="display:flex; align-items:center; gap:0.85rem;">
                <img src="{{ \App\Services\PlatformSettings::logoUrl() }}" alt="{{ \App\Services\PlatformSettings::name() }}" style="width:44px; height:44px; border-radius:12px; object-fit:cover; box-shadow:0 4px 12px rgba(124,58,237,.18);">
                <div>
                    <h2>{{ $firstName }}</h2>
                    <p>{{ now()->format('l, F j, Y') }}</p>
                </div>
            </div>
            <div class="sd-topbar-right" style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <div class="sd-search-wrap" x-data="{
                    search: '',
                    open: false,
                    items: JSON.parse((document.getElementById('senior-search-index') || { textContent: '[]' }).textContent || '[]'),
                    results() {
                        const q = this.search.trim().toLowerCase();
                        if (!q) return [];
                        return this.items.filter((it) => (it.hay || '').toLowerCase().includes(q)).slice(0, 15);
                    },
                    total() { return this.results().length; },
                    grouped() {
                        return ['class', 'assignment', 'quiz']
                            .map((t) => ({ t, items: this.results().filter((i) => i.type === t) }))
                            .filter((g) => g.items.length);
                    },
                    groupLabel(t) { return { class: 'Classes', assignment: 'Assignments', quiz: 'Quiz Results' }[t] || t; },
                    icon(t) { return { class: '📖', assignment: '📋', quiz: '🧠' }[t] || '🔍'; },
                    pick() { this.open = false; this.search = ''; }
                }" @click.outside="open = false">
                    <div class="sd-search">
                        <span>🔍</span>
                        <input type="text" x-model="search" @focus="open = true" @keydown.escape="search = ''; open = false" placeholder="Search classes, assignments...">
                        <button type="button" class="sd-search-clear" x-show="search" @click="search = ''; open = false" title="Clear search">✕</button>
                    </div>

                    <div class="sd-search-dropdown" x-show="open && search.trim() !== ''" x-cloak>
                        <template x-if="total() > 0">
                            <div class="sd-search-results">
                                <template x-for="group in grouped()" :key="group.t">
                                    <div class="sd-search-group">
                                        <div class="sd-search-group-head" x-text="groupLabel(group.t)"></div>
                                        <template x-for="it in group.items" :key="group.t + '-' + it.url">
                                            <a :href="it.url" @click="pick()" class="sd-search-item">
                                                <span class="sd-search-item-icon" x-text="icon(group.t)"></span>
                                                <span class="sd-search-item-body">
                                                    <span class="sd-search-item-name" x-text="it.label"></span>
                                                    <span class="sd-search-item-sub" x-text="it.sub"></span>
                                                </span>
                                                <span class="sd-search-item-go">→</span>
                                            </a>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <div class="sd-search-empty" x-show="total() === 0">No results for “<span x-text="search"></span>”</div>
                    </div>
                </div>
                <div class="sd-context-pill">
                    📍 {{ $activeSchoolName }} › {{ $activeGradeName }}
                </div>
                <livewire:notification-panel :tier="'senior'" />
            </div>
        </div>

        {{-- Main --}}
        <div class="sd-main">

            {{-- KPI row --}}
            <div class="sd-kpi-row">
                <div class="sd-kpi">
                    <div class="sd-kpi-label">Avg Score</div>
                    <div class="sd-kpi-value">{{ $quizAvgPct }}%</div>
                    <div class="sd-kpi-sub">{{ $quizPassed }} quizzes passed</div>
                </div>
                <div class="sd-kpi">
                    <div class="sd-kpi-label">Assignments</div>
                    <div class="sd-kpi-value">{{ $submittedCount }}/{{ $allAssignments->count() }}</div>
                    <div class="sd-kpi-sub">{{ $pendingAssignments->count() }} pending</div>
                </div>
                <div class="sd-kpi">
                    <div class="sd-kpi-label">Active Classes</div>
                    <div class="sd-kpi-value">{{ $activeClasses->count() }}</div>
                    <div class="sd-kpi-sub">{{ $activeGradeName }}</div>
                </div>
                <div class="sd-kpi">
                    <div class="sd-kpi-label">Quiz Attempts</div>
                    <div class="sd-kpi-value">{{ $quizAttempts->count() }}</div>
                    <div class="sd-kpi-sub">{{ $recentQuizzes->first()?->completed_at?->diffForHumans() ?? 'None yet' }}</div>
                </div>
            </div>

            {{-- Chart + Pending assignments --}}
            <div class="sd-two-col">
                <div class="sd-card">
                    <div class="sd-card-title">Performance Trend · Quiz Scores</div>
                    @php $maxVal = max(collect($chartData)->pluck('value')->max(), 1); @endphp
                    <div class="sd-chart-container">
                        @foreach($chartData as $point)
                            <div class="sd-chart-bar-wrap">
                                <div class="sd-chart-bar"
                                     style="height: {{ max(round(($point['value'] / 100) * 100), 2) }}%;"
                                     title="{{ $point['label'] }}: {{ $point['value'] }}%">
                                </div>
                                <div class="sd-chart-label">{{ $point['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="sd-card">
                    <div class="sd-card-title">Pending Assignments</div>
                    @if($pendingAssignments->isEmpty())
                        <div class="sd-empty">✅ All assignments submitted!</div>
                    @else
                        @foreach($pendingAssignments->take(5) as $assignment)
                            @php
                                $dueDate  = $assignment->end_at ? Carbon::parse($assignment->end_at) : null;
                                $daysLeft = $dueDate ? now()->diffInDays($dueDate, false) : null;
                                $dotCls   = match(true) {
                                    $daysLeft !== null && $daysLeft <= 1 => 'urgent',
                                    $daysLeft !== null && $daysLeft <= 3 => 'soon',
                                    default => 'normal',
                                };
                            @endphp
                            <div class="sd-assign-item">
                                <div class="sd-assign-dot {{ $dotCls }}"></div>
                                <div style="flex:1;min-width:0;">
                                    <div class="sd-assign-title">{{ $assignment->title }}</div>
                                    <div class="sd-assign-meta">{{ $assignment->learningClass->name ?? 'Class' }}</div>
                                </div>
                                @if($dueDate)
                                <div class="sd-assign-due">
                                    {{ $dueDate->format('M j') }}
                                </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Classes table --}}
            <div class="sd-card">
                <div class="sd-card-title">My Classes & Subjects</div>
                @if($activeClasses->isEmpty())
                    <div class="sd-empty">No classes in this context yet.</div>
                @else
                    <table class="sd-class-table">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Teacher</th>
                                <th>Lessons</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeClasses as $class)
                                @php
                                    $lessonCount  = $class->lessons()->count();
                                    $pendingCount = $class->assignments()
                                        ->where('is_published', true)
                                        ->whereDoesntHave('submissions', fn($q) => $q->where('student_id', $student?->id))
                                        ->count();
                                @endphp
                                <tr>
                                    <td data-label="Class" class="sd-class-name-cell">{{ $class->name }}</td>
                                    <td data-label="Teacher" class="sd-class-teacher-cell">{{ $class->teachers->first()?->user?->name ?? '—' }}</td>
                                    <td data-label="Lessons" style="color:#64748b;">{{ $lessonCount }} lessons</td>
                                    <td data-label="Status">
                                        @if($pendingCount === 0)
                                            <span class="sd-status-tag ok">Up to date</span>
                                        @else
                                            <span class="sd-status-tag warn">{{ $pendingCount }} pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Quiz history --}}
            <div class="sd-card">
                <div class="sd-card-title">Quiz History</div>
                @if($recentQuizzes->isEmpty())
                    <div class="sd-empty">No quiz attempts yet.</div>
                @else
                    <table class="sd-quiz-table">
                        <thead>
                            <tr>
                                <th>Quiz</th>
                                <th>Score</th>
                                <th>Date</th>
                                <th>Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentQuizzes as $attempt)
                                <tr>
                                    <td data-label="Quiz" style="color:#1e293b; font-weight:600;">{{ $attempt->quiz->title ?? 'Quiz' }}</td>
                                    <td data-label="Score" class="pct">{{ round($attempt->percentage) }}%</td>
                                    <td data-label="Date" style="color:#64748b;font-size:0.8rem;">{{ $attempt->completed_at?->format('M j, Y') ?? '—' }}</td>
                                    <td data-label="Result">
                                        <span class="sd-badge {{ $attempt->is_passed ? 'pass' : 'fail' }}">
                                            {{ $attempt->is_passed ? 'PASSED' : 'FAILED' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>{{-- /.sd-main --}}
    </div>{{-- /.sd-content --}}
</div>{{-- /.sd-wrap --}}
