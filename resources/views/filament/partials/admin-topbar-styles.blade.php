<style>
    /* Super admin topbar — modern glass header */
    .fi-topbar {
        position: relative;
        min-height: 4.25rem;
        padding-inline: clamp(0.9rem, 2vw, 1.5rem);
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(250, 250, 249, 0.84) 100%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        backdrop-filter: blur(18px) saturate(150%);
        border-bottom: 1px solid rgba(15, 23, 42, 0.07);
        box-shadow: 0 18px 34px -32px rgba(15, 23, 42, 0.6);
    }

    .fi-topbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 1px;
        background: linear-gradient(
            90deg,
            transparent 0%,
            rgba(245, 158, 11, 0.5) 22%,
            rgba(251, 191, 36, 0.18) 55%,
            transparent 100%
        );
        pointer-events: none;
    }

    .dark .fi-topbar {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(2, 6, 23, 0.9) 100%);
        border-bottom-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 22px 42px -34px rgba(0, 0, 0, 0.95);
    }

    .fi-topbar .fi-topbar-start {
        gap: 0.4rem;
    }

    .fi-topbar .fi-topbar-start .fi-logo {
        margin-inline-start: 0.3rem;
        letter-spacing: -0.02em;
    }

    .fi-topbar .fi-topbar-end {
        gap: 0.55rem;
    }

    .fi-topbar .fi-icon-btn {
        border-radius: 0.75rem;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
    }

    .fi-topbar .fi-icon-btn:hover {
        transform: translateY(-1px);
    }

    .fi-topbar .fi-user-menu-trigger {
        gap: 0.5rem;
        padding: 0.3rem 0.55rem 0.3rem 0.3rem;
        border-radius: 9999px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: rgba(255, 255, 255, 0.7);
        transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .fi-topbar .fi-user-menu-trigger:hover {
        border-color: rgba(245, 158, 11, 0.45);
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 8px 18px -12px rgba(15, 23, 42, 0.45);
    }

    .dark .fi-topbar .fi-user-menu-trigger {
        border-color: rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.05);
    }

    .dark .fi-topbar .fi-user-menu-trigger:hover {
        border-color: rgba(251, 191, 36, 0.4);
        background: rgba(255, 255, 255, 0.1);
    }

    .fi-topbar .fi-user-menu-trigger-text {
        font-weight: 600;
    }

    /* Role pill shown next to the brand */
    .sa-topbar-role {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-inline-start: 0.35rem;
        padding: 0.26rem 0.6rem;
        border-radius: 9999px;
        border: 1px solid rgba(245, 158, 11, 0.28);
        background: linear-gradient(180deg, rgba(251, 191, 36, 0.16) 0%, rgba(245, 158, 11, 0.1) 100%);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #b45309;
        white-space: nowrap;
    }

    .sa-topbar-role::before {
        content: "";
        width: 0.4rem;
        height: 0.4rem;
        border-radius: 9999px;
        background: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
        flex-shrink: 0;
    }

    .dark .sa-topbar-role {
        border-color: rgba(251, 191, 36, 0.32);
        background: linear-gradient(180deg, rgba(251, 191, 36, 0.16) 0%, rgba(245, 158, 11, 0.08) 100%);
        color: #fcd34d;
    }

    @media (max-width: 1023px) {
        .fi-topbar {
            min-height: 4rem;
        }

        .sa-topbar-role {
            display: none;
        }
    }

    @media (max-width: 420px) {
        .fi-topbar .fi-user-menu-trigger-text {
            display: none;
        }

        .fi-topbar .fi-user-menu-trigger {
            padding: 0.25rem;
        }
    }
</style>
