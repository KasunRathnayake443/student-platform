@php
    use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
    use Filament\Facades\Filament;

    $reminderUser = auth()->user();

    $showTwoFactorReminder = request()->routeIs('filament.admin.pages.dashboard')
        && $reminderUser
        && $reminderUser instanceof HasAppAuthentication
        && blank($reminderUser->getAppAuthenticationSecret());

    $reminderStorageKey = 'sa-2fa-reminder-' . ($reminderUser?->getKey() ?? 'guest');
    $profileUrl = Filament::getProfileUrl() ?? url('/admin/profile');
@endphp

@if ($showTwoFactorReminder)
    <div
        x-data="{
            open: localStorage.getItem(@js($reminderStorageKey)) !== '1',
            dismiss() {
                this.open = false;
                localStorage.setItem(@js($reminderStorageKey), '1');
            },
        }"
        x-show="open"
        x-cloak
        x-transition:enter="sa-2fa-reminder-enter"
        x-transition:enter-start="sa-2fa-reminder-enter-start"
        x-transition:enter-end="sa-2fa-reminder-enter-end"
        class="sa-2fa-reminder"
        role="status"
        aria-live="polite"
    >
        <div class="sa-2fa-reminder-accent"></div>

        <div class="sa-2fa-reminder-icon">
            <x-filament::icon icon="heroicon-o-shield-exclamation" />
        </div>

        <div class="sa-2fa-reminder-copy">
            <strong>Secure your account</strong>
            <p>Enable two-factor authentication for an extra layer of protection on your super admin account.</p>

            <a href="{{ $profileUrl }}" class="sa-2fa-reminder-action">
                Enable 2FA
                <x-filament::icon icon="heroicon-m-arrow-right" />
            </a>
        </div>

        <button
            type="button"
            class="sa-2fa-reminder-close"
            x-on:click="dismiss()"
            aria-label="Dismiss two-factor authentication reminder"
        >
            <x-filament::icon icon="heroicon-m-x-mark" />
        </button>
    </div>

    <style>
        .sa-2fa-reminder {
            position: fixed;
            top: calc(4.25rem + 1rem);
            right: 1rem;
            z-index: 40;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            width: min(23rem, calc(100vw - 2rem));
            padding: 1rem 1rem 1rem 1.15rem;
            overflow: hidden;
            border-radius: 1rem;
            border: 1px solid rgba(245, 158, 11, 0.35);
            background: linear-gradient(180deg, #fffdf7 0%, #ffffff 100%);
            box-shadow:
                0 24px 48px -24px rgba(15, 23, 42, 0.38),
                0 2px 6px rgba(15, 23, 42, 0.06);
        }

        .sa-2fa-reminder[x-cloak] {
            display: none !important;
        }

        .sa-2fa-reminder-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 100%);
        }

        .sa-2fa-reminder-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.4rem;
            height: 2.4rem;
            flex-shrink: 0;
            border-radius: 0.75rem;
            color: #b45309;
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 100%);
            box-shadow: 0 8px 16px -10px rgba(245, 158, 11, 0.9);
        }

        .sa-2fa-reminder-icon svg {
            width: 1.3rem;
            height: 1.3rem;
        }

        .sa-2fa-reminder-copy {
            min-width: 0;
        }

        .sa-2fa-reminder-copy strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #0f172a;
        }

        .sa-2fa-reminder-copy p {
            margin: 0.2rem 0 0;
            font-size: 0.76rem;
            line-height: 1.5;
            font-weight: 500;
            color: #64748b;
        }

        .sa-2fa-reminder-action {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-top: 0.55rem;
            font-size: 0.76rem;
            font-weight: 800;
            color: #b45309;
            text-decoration: none;
        }

        .sa-2fa-reminder-action:hover {
            color: #92400e;
        }

        .sa-2fa-reminder-action svg {
            width: 0.85rem;
            height: 0.85rem;
            transition: transform 0.15s ease;
        }

        .sa-2fa-reminder-action:hover svg {
            transform: translateX(2px);
        }

        .sa-2fa-reminder-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 1.6rem;
            height: 1.6rem;
            flex-shrink: 0;
            margin-inline-start: auto;
            border-radius: 0.5rem;
            border: 0;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sa-2fa-reminder-close:hover {
            background: rgba(15, 23, 42, 0.06);
            color: #475569;
        }

        .sa-2fa-reminder-close svg {
            width: 1rem;
            height: 1rem;
        }

        .sa-2fa-reminder-enter {
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .sa-2fa-reminder-enter-start {
            opacity: 0;
            transform: translateY(-8px) scale(0.98);
        }

        .sa-2fa-reminder-enter-end {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .dark .sa-2fa-reminder {
            border-color: rgba(251, 191, 36, 0.3);
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow:
                0 24px 48px -24px rgba(0, 0, 0, 0.85),
                0 2px 6px rgba(0, 0, 0, 0.4);
        }

        .dark .sa-2fa-reminder-copy strong {
            color: #f8fafc;
        }

        .dark .sa-2fa-reminder-copy p {
            color: #94a3b8;
        }

        .dark .sa-2fa-reminder-action {
            color: #fcd34d;
        }

        .dark .sa-2fa-reminder-action:hover {
            color: #fde68a;
        }

        .dark .sa-2fa-reminder-close {
            color: #64748b;
        }

        .dark .sa-2fa-reminder-close:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
        }

        @media (max-width: 1023px) {
            .sa-2fa-reminder {
                top: calc(4rem + 0.75rem);
                right: 0.75rem;
            }
        }
    </style>
@endif
