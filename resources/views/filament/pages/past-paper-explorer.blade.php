<x-filament-panels::page>
    <div class="pp-explorer">
        <div class="pp-topbar">
            <div class="pp-topbar-left">
                @if ($this->level !== 'grades')
                    <button type="button" class="pp-back" wire:click="goBack">
                        <x-filament::icon icon="heroicon-o-arrow-left" class="pp-back-icon" />
                        Back
                    </button>
                @endif

                <nav class="pp-breadcrumbs" aria-label="Past paper folder path">
                    @foreach ($this->breadcrumbs as $crumb)
                        @if ($loop->last)
                            <span class="pp-crumb pp-crumb-current">{{ $crumb['label'] }}</span>
                        @else
                            <button type="button" class="pp-crumb" wire:click="goTo('{{ $crumb['level'] }}')">
                                {{ $crumb['label'] }}
                            </button>
                            <span class="pp-crumb-sep" aria-hidden="true">/</span>
                        @endif
                    @endforeach
                </nav>
            </div>

            <label class="pp-search">
                <x-filament::icon icon="heroicon-o-magnifying-glass" class="pp-search-icon" />
                <input
                    type="search"
                    wire:model.live="search"
                    placeholder="{{ $this->level === 'papers' ? 'Search papers...' : 'Search folders...' }}"
                    aria-label="Search this folder"
                />
            </label>
        </div>

        <div class="pp-intro">
            <div class="pp-intro-icon">
                @if ($this->level === 'papers')
                    <x-filament::icon icon="heroicon-o-document-text" class="pp-intro-svg" />
                @else
                    <x-filament::icon icon="heroicon-o-folder-open" class="pp-intro-svg" />
                @endif
            </div>
            <div>
                <h2 class="pp-intro-title">{{ $this->headingText }}</h2>
                <p class="pp-intro-description">{{ $this->descriptionText }}</p>
            </div>
        </div>

        @if ($this->level === 'papers')
            <div class="pp-files">
                <div class="pp-files-head">
                    <span>File name</span>
                    <span>Details</span>
                    <span>Status</span>
                    <span class="pp-files-head-actions">Actions</span>
                </div>

                @forelse ($this->papers as $paper)
                    <div class="pp-file">
                        <div class="pp-file-name">
                            <span class="pp-file-icon">
                                <x-filament::icon icon="heroicon-o-document-text" class="pp-file-svg" />
                            </span>
                            <span>
                                <span class="pp-file-title">{{ $paper->title }}</span>
                                <span class="pp-file-original">{{ $paper->original_name }}</span>
                            </span>
                        </div>

                                                <div class="pp-file-details">
                            {{ $paper->file_size_for_display }}
                            <span class="pp-dot">?</span>
                            {{ $paper->created_at?->format('M j, Y') ?? '?' }}
                        </div>

                        <div>
                            @if ($paper->is_published)
                                <span class="pp-badge pp-badge-published">Published</span>
                            @else
                                <span class="pp-badge pp-badge-draft">Draft</span>
                            @endif
                        </div>

                        <div class="pp-file-actions">
                            <a href="{{ $paper->url }}" target="_blank" rel="noopener" class="pp-action pp-action-open">
                                <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="pp-action-svg" />
                                Open
                            </a>
                            <button type="button" class="pp-action" wire:click="editItem('paper', {{ $paper->id }})">
                                <x-filament::icon icon="heroicon-o-pencil-square" class="pp-action-svg" />
                                Edit
                            </button>
                            <button type="button" class="pp-action pp-action-danger" wire:click="deleteItem('paper', {{ $paper->id }})">
                                <x-filament::icon icon="heroicon-o-trash" class="pp-action-svg" />
                                Delete
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="pp-empty">
                        @if ($this->search !== '')
                            No papers match “{{ $this->search }}”.
                        @else
                            No papers in this folder yet. Use <strong>Upload Past Paper</strong> to add one.
                        @endif
                    </div>
                @endforelse
            </div>
        @else
            <div class="pp-grid">
                @forelse ($this->folders as $folder)
                    <div class="pp-folder">
                        <button
                            type="button"
                            class="pp-folder-open"
                            wire:click="open{{ ucfirst($folder->type) }}({{ $folder->id }})"
                        >
                            <span class="pp-folder-icon">
                                <x-filament::icon icon="heroicon-o-folder" class="pp-folder-svg" />
                            </span>
                            <span class="pp-folder-body">
                                <span class="pp-folder-name">{{ $folder->name }}</span>
                                <span class="pp-folder-count">{{ $folder->count_label }}</span>
                                <span class="pp-folder-meta">
                                    @if (! $folder->active)
                                        <span class="pp-badge pp-badge-draft">Inactive</span>
                                    @else
                                        {{ $folder->meta }}
                                    @endif
                                </span>
                            </span>
                            <span class="pp-folder-chevron" aria-hidden="true">
                                <x-filament::icon icon="heroicon-o-chevron-right" class="pp-chevron-svg" />
                            </span>
                        </button>

                        <div class="pp-folder-tools">
                            <button
                                type="button"
                                class="pp-icon-btn"
                                title="Edit {{ strtolower($folder->type) }}"
                                wire:click="editItem('{{ $folder->type }}', {{ $folder->id }})"
                            >
                                <x-filament::icon icon="heroicon-o-pencil-square" class="pp-tool-svg" />
                            </button>
                            <button
                                type="button"
                                class="pp-icon-btn pp-icon-btn-danger"
                                title="Delete {{ strtolower($folder->type) }}"
                                wire:click="deleteItem('{{ $folder->type }}', {{ $folder->id }})"
                            >
                                <x-filament::icon icon="heroicon-o-trash" class="pp-tool-svg" />
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="pp-empty pp-empty-wide">
                        @if ($this->search !== '')
                            No folders match “{{ $this->search }}”.
                        @elseif ($this->level === 'grades')
                            No grades yet. Use <strong>New Grade</strong> in the top-right to create the first folder.
                        @elseif ($this->level === 'subjects')
                            No subjects in this grade yet. Use <strong>New Subject</strong> to add one.
                        @else
                            No languages yet. Use <strong>New Language</strong> to add one.
                        @endif
                    </div>
                @endforelse
            </div>
        @endif
    </div>

    <style>
        .pp-explorer {
            --pp-border: #e5e7eb;
            --pp-muted: #6b7280;
            --pp-ink: #111827;
            --pp-accent: #f59e0b;
        }

        .pp-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.25rem;
        }

        .pp-topbar-left {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
        }

        .pp-back {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .42rem .8rem;
            border: 1px solid var(--pp-border);
            border-radius: .55rem;
            background: #fff;
            color: #374151;
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
        }

        .pp-back:hover {
            border-color: #d1d5db;
            background: #f9fafb;
            color: var(--pp-ink);
        }

        .pp-back-icon {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .pp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .4rem;
            font-size: .875rem;
        }

        .pp-crumb {
            border: 0;
            background: transparent;
            padding: .2rem .1rem;
            color: var(--pp-muted);
            cursor: pointer;
            font-weight: 500;
        }

        .pp-crumb:hover {
            color: var(--pp-accent);
        }

        .pp-crumb-current {
            color: var(--pp-ink);
            font-weight: 600;
        }

        .pp-crumb-sep {
            color: #d1d5db;
        }

        .pp-search {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-width: 240px;
            padding: .45rem .75rem;
            border: 1px solid var(--pp-border);
            border-radius: .6rem;
            background: #fff;
            color: var(--pp-muted);
        }

        .pp-search input {
            flex: 1;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--pp-ink);
            font-size: .875rem;
        }

        .pp-search-icon,
        .pp-folder-svg,
        .pp-file-svg,
        .pp-action-svg,
        .pp-tool-svg,
        .pp-chevron-svg,
        .pp-intro-svg {
            width: 1.15rem;
            height: 1.15rem;
            flex-shrink: 0;
        }

        .pp-intro {
            display: flex;
            align-items: center;
            gap: .9rem;
            padding: 1rem 1.15rem;
            margin-bottom: 1.25rem;
            border: 1px solid var(--pp-border);
            border-radius: .8rem;
            background: #fff;
        }

        .pp-intro-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.75rem;
            height: 2.75rem;
            border-radius: .7rem;
            background: #fef3c7;
            color: #b45309;
        }

        .pp-intro-svg {
            width: 1.4rem;
            height: 1.4rem;
        }

        .pp-intro-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 650;
            color: var(--pp-ink);
        }

        .pp-intro-description {
            margin: .15rem 0 0;
            font-size: .85rem;
            color: var(--pp-muted);
        }

        .pp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }

        .pp-folder {
            position: relative;
            border: 1px solid var(--pp-border);
            border-radius: .8rem;
            background: #fff;
            transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
        }

        .pp-folder:hover {
            border-color: #fbbf24;
            box-shadow: 0 6px 18px rgba(17, 24, 39, .07);
            transform: translateY(-1px);
        }

        .pp-folder-open {
            display: flex;
            align-items: center;
            gap: .85rem;
            width: 100%;
            padding: 1rem;
            border: 0;
            border-radius: .8rem;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .pp-folder-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            border-radius: .65rem;
            background: #fef3c7;
            color: #b45309;
        }

        .pp-folder-svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .pp-folder-body {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .pp-folder-name {
            color: var(--pp-ink);
            font-weight: 600;
            font-size: .95rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pp-folder-count {
            margin-top: .15rem;
            color: var(--pp-muted);
            font-size: .8rem;
        }

        .pp-folder-meta {
            margin-top: .1rem;
            color: #9ca3af;
            font-size: .75rem;
        }

        .pp-folder-chevron {
            color: #9ca3af;
        }

        .pp-folder-tools {
            position: absolute;
            top: .55rem;
            right: .55rem;
            display: flex;
            gap: .25rem;
            opacity: 0;
            transition: opacity .15s ease;
        }

        .pp-folder:hover .pp-folder-tools,
        .pp-folder:focus-within .pp-folder-tools {
            opacity: 1;
        }

        .pp-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.8rem;
            height: 1.8rem;
            border: 1px solid var(--pp-border);
            border-radius: .4rem;
            background: #fff;
            color: var(--pp-muted);
            cursor: pointer;
        }

        .pp-icon-btn:hover {
            color: var(--pp-ink);
            border-color: #d1d5db;
        }

        .pp-icon-btn-danger:hover {
            color: #dc2626;
            border-color: #fca5a5;
        }

        .pp-tool-svg {
            width: .95rem;
            height: .95rem;
        }

        .pp-files {
            overflow: hidden;
            border: 1px solid var(--pp-border);
            border-radius: .8rem;
            background: #fff;
        }

        .pp-files-head,
        .pp-file {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(160px, 1.2fr) 110px minmax(260px, auto);
            align-items: center;
            gap: 1rem;
            padding: .7rem 1rem;
        }

        .pp-files-head {
            border-bottom: 1px solid var(--pp-border);
            background: #f9fafb;
            color: var(--pp-muted);
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .pp-files-head-actions {
            text-align: right;
        }

        .pp-file + .pp-file {
            border-top: 1px solid #f3f4f6;
        }

        .pp-file:hover {
            background: #fffbeb;
        }

        .pp-file-name {
            display: flex;
            align-items: center;
            gap: .7rem;
            min-width: 0;
        }

        .pp-file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.2rem;
            height: 2.2rem;
            flex-shrink: 0;
            border-radius: .5rem;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .pp-file-title,
        .pp-file-original {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pp-file-title {
            color: var(--pp-ink);
            font-size: .9rem;
            font-weight: 600;
        }

        .pp-file-original {
            color: var(--pp-muted);
            font-size: .75rem;
        }

        .pp-file-details {
            color: var(--pp-muted);
            font-size: .8rem;
        }

        .pp-dot {
            margin: 0 .25rem;
            color: #d1d5db;
        }

        .pp-badge {
            display: inline-block;
            padding: .15rem .5rem;
            border-radius: 9999px;
            font-size: .72rem;
            font-weight: 600;
        }

        .pp-badge-published {
            background: #dcfce7;
            color: #166534;
        }

        .pp-badge-draft {
            background: #f3f4f6;
            color: #4b5563;
        }

        .pp-file-actions {
            display: flex;
            justify-content: flex-end;
            gap: .4rem;
            flex-wrap: wrap;
        }

        .pp-action {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .3rem .55rem;
            border: 1px solid var(--pp-border);
            border-radius: .4rem;
            background: #fff;
            color: #374151;
            font-size: .78rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }

        .pp-action:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        .pp-action-open {
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .pp-action-danger {
            color: #dc2626;
            border-color: #fecaca;
        }

        .pp-action-svg {
            width: .9rem;
            height: .9rem;
        }

        .pp-empty {
            padding: 2.5rem 1rem;
            color: var(--pp-muted);
            text-align: center;
            font-size: .9rem;
        }

        .pp-empty-wide {
            grid-column: 1 / -1;
            border: 1px dashed var(--pp-border);
            border-radius: .8rem;
            background: #fff;
        }

        @media (max-width: 880px) {
            .pp-files-head {
                display: none;
            }

            .pp-file {
                grid-template-columns: 1fr;
                gap: .55rem;
                align-items: start;
            }

            .pp-file-actions {
                justify-content: flex-start;
            }
        }
    </style>
</x-filament-panels::page>
