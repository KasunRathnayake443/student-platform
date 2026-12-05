@php
    $user = auth()->user();
    $twoFactorEnabled = filled($user?->getAppAuthenticationSecret());
@endphp

<x-filament-panels::page>
    <div class="sa-profile">
        <section class="sa-profile-banner">
            <div class="sa-profile-banner-glow"></div>
            <div class="sa-profile-banner-orbit"></div>

            <div class="sa-profile-avatar">
                {{ $user?->initials() ?: 'SA' }}
            </div>

            <div class="sa-profile-identity">
                <span class="sa-profile-eyebrow">Super Administrator</span>
                <h2>{{ $user?->name }}</h2>
                <p>{{ $user?->email }}</p>

                <div class="sa-profile-chips">
                    <span class="sa-profile-chip">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        Member since {{ $user?->created_at?->format('M Y') ?? '—' }}
                    </span>

                    <span @class(['sa-profile-chip', 'sa-profile-chip--on' => $twoFactorEnabled, 'sa-profile-chip--off' => ! $twoFactorEnabled])>
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        {{ $twoFactorEnabled ? 'Two-factor authentication on' : 'Two-factor authentication off' }}
                    </span>
                </div>
            </div>
        </section>

        <div class="sa-profile-grid">
            <aside class="sa-profile-aside">
                <div class="sa-profile-card">
                    <div class="sa-profile-card-title">
                        <x-filament::icon icon="heroicon-o-identification" class="h-4 w-4" />
                        Account at a glance
                    </div>

                    <div class="sa-profile-detail">
                        <span>Full name</span>
                        <strong>{{ $user?->name }}</strong>
                    </div>

                    <div class="sa-profile-detail">
                        <span>Email address</span>
                        <strong>{{ $user?->email }}</strong>
                    </div>

                    <div class="sa-profile-detail">
                        <span>Account type</span>
                        <strong>Super Admin</strong>
                    </div>

                    <div class="sa-profile-detail">
                        <span>Last updated</span>
                        <strong>{{ $user?->updated_at?->diffForHumans() ?? '—' }}</strong>
                    </div>
                </div>

                <div @class(['sa-profile-card', 'sa-profile-card--security' => $twoFactorEnabled])>
                    <div class="sa-profile-card-title">
                        <x-filament::icon icon="heroicon-o-shield-check" class="h-4 w-4" />
                        Login protection
                    </div>

                    <div class="sa-security-status">
                        <span @class(['sa-security-dot', 'is-on' => $twoFactorEnabled])></span>
                        <div>
                            <strong>{{ $twoFactorEnabled ? 'Protected with 2FA' : '2FA is not enabled' }}</strong>
                            <p>
                                {{ $twoFactorEnabled
                                    ? 'A verification code from your authenticator app is required each time you sign in.'
                                    : 'Add an extra layer of security to your account by enabling two-factor authentication below.' }}
                            </p>
                        </div>
                    </div>

                    <div class="sa-security-note">
                        <x-filament::icon icon="heroicon-o-information-circle" class="h-4 w-4" />
                        Use the Authenticator app section below to enable or manage two-factor authentication.
                    </div>
                </div>
            </aside>

            <div class="sa-profile-main">
                {{ $this->content }}
            </div>
        </div>
    </div>

    <style>
        .sa-profile {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .sa-profile-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 1.4rem;
            padding: 1.75rem 2rem;
            border-radius: 1.25rem;
            background:
                radial-gradient(600px 300px at 110% -40%, rgba(251, 191, 36, 0.35) 0%, transparent 60%),
                linear-gradient(135deg, #1e293b 0%, #0f172a 55%, #020617 100%);
            color: #ffffff;
            box-shadow: 0 18px 40px -20px rgba(15, 23, 42, 0.55);
        }

        .sa-profile-banner-glow {
            position: absolute;
            width: 280px;
            height: 280px;
            right: -100px;
            bottom: -160px;
            border-radius: 9999px;
            background: #f59e0b;
            filter: blur(90px);
            opacity: 0.35;
            pointer-events: none;
        }

        .sa-profile-banner-orbit {
            position: absolute;
            width: 340px;
            height: 340px;
            right: -120px;
            top: -170px;
            border: 2px dashed rgba(255, 255, 255, 0.14);
            border-radius: 9999px;
            pointer-events: none;
        }

        .sa-profile-avatar {
            position: relative;
            z-index: 1;
            width: 88px;
            height: 88px;
            border-radius: 1.35rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #0f172a;
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 55%, #f59e0b 100%);
            box-shadow: 0 12px 26px -8px rgba(245, 158, 11, 0.55);
        }

        .sa-profile-identity {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .sa-profile-eyebrow {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #fbbf24;
        }

        .sa-profile-identity h2 {
            margin: 0.3rem 0 0;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .sa-profile-identity > p {
            margin: 0.15rem 0 0;
            font-size: 0.9rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.7);
            word-break: break-word;
        }

        .sa-profile-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.9rem;
        }

        .sa-profile-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.7rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.08);
            font-size: 0.72rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.85);
        }

        .sa-profile-chip--on {
            border-color: rgba(52, 211, 153, 0.4);
            background: rgba(16, 185, 129, 0.16);
            color: #a7f3d0;
        }

        .sa-profile-chip--off {
            border-color: rgba(251, 191, 36, 0.4);
            background: rgba(245, 158, 11, 0.14);
            color: #fde68a;
        }

        .sa-profile-grid {
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 1.25rem;
            align-items: start;
        }

        @media (max-width: 1023px) {
            .sa-profile-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 640px) {
            .sa-profile-banner {
                flex-direction: column;
                align-items: flex-start;
                padding: 1.5rem;
            }
        }

        .sa-profile-aside {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .sa-profile-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.1rem 1.2rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .sa-profile-card--security {
            border-color: #a7f3d0;
            background: linear-gradient(180deg, #f0fdf9 0%, #ffffff 100%);
        }

        .sa-profile-card-title {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 0.9rem;
        }

        .sa-profile-detail {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            padding: 0.6rem 0;
            border-top: 1px solid #f1f5f9;
        }

        .sa-profile-detail:first-of-type {
            border-top: 0;
            padding-top: 0;
        }

        .sa-profile-detail span {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #94a3b8;
        }

        .sa-profile-detail strong {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1e293b;
            word-break: break-word;
        }

        .sa-security-status {
            display: flex;
            gap: 0.7rem;
            align-items: flex-start;
        }

        .sa-security-dot {
            width: 0.6rem;
            height: 0.6rem;
            margin-top: 0.32rem;
            border-radius: 9999px;
            background: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.16);
            flex-shrink: 0;
        }

        .sa-security-dot.is-on {
            background: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.16);
        }

        .sa-security-status strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 800;
            color: #0f172a;
        }

        .sa-security-status p {
            margin: 0.2rem 0 0;
            font-size: 0.78rem;
            line-height: 1.55;
            font-weight: 500;
            color: #64748b;
        }

        .sa-security-note {
            display: flex;
            align-items: flex-start;
            gap: 0.4rem;
            margin-top: 0.9rem;
            padding-top: 0.8rem;
            border-top: 1px solid #d1fae5;
            font-size: 0.72rem;
            font-weight: 600;
            color: #047857;
        }

        .sa-security-note svg {
            flex-shrink: 0;
            margin-top: 0.05rem;
        }

        .sa-profile-main {
            min-width: 0;
        }

        .dark .sa-profile-card {
            background: #0f172a;
            border-color: #1e293b;
        }

        .dark .sa-profile-card--security {
            border-color: #065f46;
            background: linear-gradient(180deg, #052e2b 0%, #0f172a 100%);
        }

        .dark .sa-profile-detail {
            border-top-color: #1e293b;
        }

        .dark .sa-profile-detail strong,
        .dark .sa-security-status strong {
            color: #e2e8f0;
        }

        .dark .sa-profile-detail span {
            color: #64748b;
        }

        .dark .sa-security-status p {
            color: #94a3b8;
        }

        .dark .sa-security-note {
            border-top-color: #064e3b;
            color: #6ee7b7;
        }
    </style>
</x-filament-panels::page>
