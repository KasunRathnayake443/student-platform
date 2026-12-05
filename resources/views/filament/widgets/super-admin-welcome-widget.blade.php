<x-filament-widgets::widget class="fi-super-admin-welcome-widget">
    <style>
        .fi-super-admin-welcome-widget .sa-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 1.35rem;
            padding: 1.65rem 1.85rem;
            border-radius: 1.25rem;
            background:
                radial-gradient(640px 320px at 108% -45%, rgba(251, 191, 36, 0.32) 0%, transparent 60%),
                radial-gradient(420px 260px at -10% 130%, rgba(56, 189, 248, 0.18) 0%, transparent 60%),
                linear-gradient(135deg, #1e293b 0%, #0f172a 55%, #020617 100%);
            color: #ffffff;
            box-shadow: 0 18px 40px -22px rgba(15, 23, 42, 0.6);
            isolation: isolate;
        }

        .fi-super-admin-welcome-widget .sa-hero-glow {
            position: absolute;
            z-index: 0;
            width: 280px;
            height: 280px;
            right: -90px;
            bottom: -170px;
            border-radius: 9999px;
            background: #f59e0b;
            filter: blur(90px);
            opacity: 0.35;
            pointer-events: none;
        }

        .fi-super-admin-welcome-widget .sa-hero-orbit {
            position: absolute;
            z-index: 0;
            width: 360px;
            height: 360px;
            right: -130px;
            top: -190px;
            border: 2px dashed rgba(255, 255, 255, 0.14);
            border-radius: 9999px;
            pointer-events: none;
        }

        .fi-super-admin-welcome-widget .sa-welcome-header {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            min-width: 0;
        }

        .fi-super-admin-welcome-widget .sa-welcome-intro,
        .fi-super-admin-welcome-widget .sa-welcome-copy,
        .fi-super-admin-welcome-widget .sa-welcome-title-row {
            min-width: 0;
        }

        .fi-super-admin-welcome-widget .sa-welcome-intro {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .fi-super-admin-welcome-widget .sa-hero-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 3.4rem;
            height: 3.4rem;
            flex-shrink: 0;
            border-radius: 1rem;
            color: #0f172a;
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 55%, #f59e0b 100%);
            box-shadow: 0 12px 26px -8px rgba(245, 158, 11, 0.55);
        }

        .fi-super-admin-welcome-widget .sa-hero-avatar svg {
            width: 1.85rem;
            height: 1.85rem;
        }

        .fi-super-admin-welcome-widget .sa-hero-eyebrow {
            display: inline-block;
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #fbbf24;
        }

        .fi-super-admin-welcome-widget .sa-welcome-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.6rem;
            margin-top: 0.2rem;
        }

        .fi-super-admin-welcome-widget .sa-welcome-title-row h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.25;
            color: #ffffff;
            overflow-wrap: anywhere;
        }

        .fi-super-admin-welcome-widget .sa-hero-status {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.3rem 0.65rem;
            border-radius: 9999px;
            border: 1px solid rgba(52, 211, 153, 0.4);
            background: rgba(16, 185, 129, 0.16);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #a7f3d0;
            white-space: nowrap;
        }

        .fi-super-admin-welcome-widget .sa-hero-status-dot {
            position: relative;
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 9999px;
            background: #34d399;
            box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.22);
        }

        .fi-super-admin-welcome-widget .sa-hero-status-dot::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 9999px;
            border: 1px solid rgba(52, 211, 153, 0.5);
            animation: sa-pulse 2.2s ease-out infinite;
        }

        @keyframes sa-pulse {
            0% {
                transform: scale(0.6);
                opacity: 0.9;
            }
            70% {
                transform: scale(1.5);
                opacity: 0;
            }
            100% {
                opacity: 0;
            }
        }

        .fi-super-admin-welcome-widget .sa-hero-date {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin: 0.4rem 0 0;
            font-size: 0.8rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.65);
        }

        .fi-super-admin-welcome-widget .sa-hero-date svg {
            width: 0.9rem;
            height: 0.9rem;
            flex-shrink: 0;
            opacity: 0.8;
        }

        .fi-super-admin-welcome-widget .sa-welcome-badges {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.6rem;
            min-width: 0;
        }

        .fi-super-admin-welcome-widget .sa-hero-stat {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-width: 0;
            padding: 0.65rem 0.8rem;
            border-radius: 0.85rem;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(4px);
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            flex-shrink: 0;
            border-radius: 0.6rem;
            color: #fbbf24;
            background: rgba(245, 158, 11, 0.16);
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-icon svg {
            width: 1.05rem;
            height: 1.05rem;
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-icon.is-green {
            color: #6ee7b7;
            background: rgba(16, 185, 129, 0.16);
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-icon.is-blue {
            color: #7dd3fc;
            background: rgba(56, 189, 248, 0.16);
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.15;
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-value {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
            white-space: nowrap;
        }

        .fi-super-admin-welcome-widget .sa-hero-stat-label {
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.55);
            white-space: nowrap;
        }

        .fi-super-admin-welcome-widget .sa-hero-divider {
            position: relative;
            z-index: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.02));
        }

        .fi-super-admin-welcome-widget .sa-welcome-actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            min-width: 0;
        }

        .fi-super-admin-welcome-widget .sa-hero-actions-label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
        }

        .fi-super-admin-welcome-widget .sa-hero-actions-label svg {
            width: 0.95rem;
            height: 0.95rem;
            color: #fbbf24;
        }

        .fi-super-admin-welcome-widget .sa-welcome-action-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        .fi-super-admin-welcome-widget .sa-hero-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            padding: 0.48rem 0.85rem;
            border-radius: 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.07);
            font-size: 0.76rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .fi-super-admin-welcome-widget .sa-hero-btn svg {
            width: 0.95rem;
            height: 0.95rem;
            flex-shrink: 0;
        }

        .fi-super-admin-welcome-widget .sa-hero-btn:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.13);
            border-color: rgba(255, 255, 255, 0.28);
            color: #ffffff;
        }

        .fi-super-admin-welcome-widget .sa-hero-btn.is-primary {
            border-color: transparent;
            color: #0f172a;
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 55%, #f59e0b 100%);
            box-shadow: 0 10px 22px -10px rgba(245, 158, 11, 0.75);
        }

        .fi-super-admin-welcome-widget .sa-hero-btn.is-primary:hover {
            color: #0f172a;
            background: linear-gradient(135deg, #fef3c7 0%, #fcd34d 55%, #fbbf24 100%);
            box-shadow: 0 14px 26px -10px rgba(245, 158, 11, 0.85);
        }

        .fi-super-admin-welcome-widget .sa-hero-btn.is-danger {
            border-color: rgba(251, 113, 133, 0.4);
            background: rgba(244, 63, 94, 0.16);
            color: #fecdd3;
        }

        .fi-super-admin-welcome-widget .sa-hero-btn.is-danger:hover {
            background: rgba(244, 63, 94, 0.26);
            border-color: rgba(251, 113, 133, 0.6);
            color: #ffffff;
        }

        @media (max-width: 1023px) {
            .fi-super-admin-welcome-widget .sa-welcome-header {
                flex-direction: column;
                align-items: stretch;
            }

            .fi-super-admin-welcome-widget .sa-welcome-badges {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .fi-super-admin-welcome-widget .sa-hero {
                padding: 1.35rem 1.25rem;
            }

            .fi-super-admin-welcome-widget .sa-welcome-intro {
                align-items: flex-start;
            }

            .fi-super-admin-welcome-widget .sa-welcome-title-row h2 {
                font-size: 1.2rem;
            }

            .fi-super-admin-welcome-widget .sa-welcome-badges {
                grid-template-columns: 1fr;
            }

            .fi-super-admin-welcome-widget .sa-welcome-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .fi-super-admin-welcome-widget .sa-welcome-action-buttons {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
            }

            .fi-super-admin-welcome-widget .sa-hero-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .fi-super-admin-welcome-widget .sa-hero-avatar {
                width: 2.75rem;
                height: 2.75rem;
                border-radius: 0.8rem;
            }

            .fi-super-admin-welcome-widget .sa-hero-avatar svg {
                width: 1.5rem;
                height: 1.5rem;
            }

            .fi-super-admin-welcome-widget .sa-welcome-action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <x-filament::section>
        <div class="sa-hero">
            <span class="sa-hero-glow"></span>
            <span class="sa-hero-orbit"></span>

            <div class="sa-welcome-header">
                <div class="sa-welcome-intro">
                    <div class="sa-hero-avatar">
                        <x-filament::icon icon="heroicon-o-academic-cap" />
                    </div>

                    <div class="sa-welcome-copy">
                        <span class="sa-hero-eyebrow">Super Admin Command Center</span>

                        <div class="sa-welcome-title-row">
                            <h2>Welcome back, {{ $userName }}</h2>

                            <span class="sa-hero-status">
                                <span class="sa-hero-status-dot"></span>
                                System Operational
                            </span>
                        </div>

                        <p class="sa-hero-date">
                            <x-filament::icon icon="heroicon-m-calendar-days" />
                            <span>{{ $today }}</span>
                            <span aria-hidden="true">&bull;</span>
                            <span>Multi-tenant overview</span>
                        </p>
                    </div>
                </div>

                <div class="sa-welcome-badges">
                    <div class="sa-hero-stat">
                        <span class="sa-hero-stat-icon">
                            <x-filament::icon icon="heroicon-o-building-office-2" />
                        </span>
                        <span class="sa-hero-stat-copy">
                            <span class="sa-hero-stat-value">{{ $data['active_schools'] }} / {{ $data['total_schools'] }}</span>
                            <span class="sa-hero-stat-label">Active schools</span>
                        </span>
                    </div>

                    <div class="sa-hero-stat">
                        <span class="sa-hero-stat-icon is-green">
                            <x-filament::icon icon="heroicon-o-academic-cap" />
                        </span>
                        <span class="sa-hero-stat-copy">
                            <span class="sa-hero-stat-value">{{ number_format($data['total_students']) }}</span>
                            <span class="sa-hero-stat-label">Students</span>
                        </span>
                    </div>

                    <div class="sa-hero-stat">
                        <span class="sa-hero-stat-icon is-blue">
                            <x-filament::icon icon="heroicon-o-user-group" />
                        </span>
                        <span class="sa-hero-stat-copy">
                            <span class="sa-hero-stat-value">{{ number_format($data['total_teachers']) }}</span>
                            <span class="sa-hero-stat-label">Teachers</span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="sa-hero-divider"></div>

            <div class="sa-welcome-actions">
                <span class="sa-hero-actions-label">
                    <x-filament::icon icon="heroicon-m-bolt" />
                    Quick actions
                </span>

                <div class="sa-welcome-action-buttons">
                    <a href="{{ url('/admin/schools/create') }}" class="sa-hero-btn is-primary">
                        <x-filament::icon icon="heroicon-m-plus" />
                        Add School
                    </a>

                    <a href="{{ url('/admin/super-admins/create') }}" class="sa-hero-btn is-danger">
                        <x-filament::icon icon="heroicon-m-shield-check" />
                        New Super Admin
                    </a>

                    <a href="{{ url('/admin/school-admins/create') }}" class="sa-hero-btn">
                        <x-filament::icon icon="heroicon-m-user-plus" />
                        Add Admin
                    </a>

                    <a href="{{ url('/admin/teachers/create') }}" class="sa-hero-btn">
                        <x-filament::icon icon="heroicon-m-briefcase" />
                        Add Teacher
                    </a>

                    <a href="{{ url('/admin/students/create') }}" class="sa-hero-btn">
                        <x-filament::icon icon="heroicon-m-academic-cap" />
                        Add Student
                    </a>

                    <a href="{{ url('/admin/subscriptions') }}" class="sa-hero-btn">
                        <x-filament::icon icon="heroicon-m-credit-card" />
                        Subscriptions
                    </a>

                    <a href="{{ url('/admin/profile') }}" class="sa-hero-btn">
                        <x-filament::icon icon="heroicon-m-user-circle" />
                        My Profile
                    </a>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
