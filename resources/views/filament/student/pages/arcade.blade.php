<div class="arc-page arc-{{ $tier }} {{ $gameConfig ? 'is-playing' : '' }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap');

        .arc-page {
            --arc-ink: #1e1b4b;
            --arc-muted: #6b7280;
            --arc-purple: #7c3aed;
            --arc-purple-dark: #4c1d95;
            --arc-blue: #2563eb;
            --arc-sun: #f59e0b;
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', system-ui, sans-serif;
            color: var(--arc-ink);
            background:
                radial-gradient(circle at 8% 4%, rgba(196, 181, 253, .55), transparent 32%),
                radial-gradient(circle at 92% 8%, rgba(147, 197, 253, .5), transparent 30%),
                radial-gradient(circle at 50% 100%, rgba(253, 230, 138, .45), transparent 38%),
                linear-gradient(180deg, #faf5ff 0%, #eef2ff 55%, #f0fdfa 100%);
            padding-bottom: 3rem;
        }

        .arc-page * { box-sizing: border-box; }

        .arc-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1rem clamp(1rem, 4vw, 2.5rem);
            background: rgba(255, 255, 255, .78);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(124, 58, 237, .12);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .arc-topbar-left,
        .arc-topbar-right {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
        }

        .arc-back {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .6rem 1.1rem;
            border-radius: 999px;
            border: 2px solid #ddd6fe;
            background: #fff;
            color: var(--arc-purple-dark);
            font-weight: 800;
            font-size: .9rem;
            text-decoration: none;
            transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
        }

        .arc-back:hover {
            transform: translateX(-2px);
            border-color: var(--arc-purple);
            box-shadow: 0 6px 18px -8px rgba(124, 58, 237, .5);
        }

        .arc-brand {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 700;
            letter-spacing: .02em;
            color: var(--arc-purple-dark);
            font-size: 1.05rem;
        }

        .arc-time-pill {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: #fff;
            font-weight: 900;
            font-size: .92rem;
            box-shadow: 0 10px 24px -12px rgba(79, 70, 229, .9);
            white-space: nowrap;
        }

        .arc-time-pill.is-empty {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .arc-wrap {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .arc-hero {
            text-align: center;
            padding: clamp(2rem, 5vw, 3.25rem) 1rem 1.6rem;
        }

        .arc-hero-emoji {
            font-size: clamp(2.6rem, 6vw, 4rem);
            line-height: 1;
            filter: drop-shadow(0 10px 18px rgba(124, 58, 237, .28));
            animation: arc-bob 2.8s ease-in-out infinite;
        }

        .arc-hero h1 {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 700;
            font-size: clamp(1.9rem, 4.5vw, 3rem);
            margin: .7rem 0 .5rem;
            color: var(--arc-purple-dark);
            letter-spacing: -.01em;
        }

        .arc-hero p {
            margin: 0 auto;
            max-width: 640px;
            color: #5b5675;
            font-weight: 700;
            font-size: clamp(.98rem, 2vw, 1.12rem);
            line-height: 1.6;
        }

        .arc-alert {
            width: min(760px, 100%);
            margin: 0 auto 1.4rem;
            border-radius: 1.2rem;
            padding: 1rem 1.2rem;
            background: #fff7ed;
            border: 2px solid #fed7aa;
            color: #9a3412;
            font-weight: 800;
            line-height: 1.5;
            display: flex;
            gap: .65rem;
            align-items: flex-start;
        }

        .arc-alert a { color: #c2410c; }

        .arc-available {
            background: #fff;
            border: 4px solid #ede9fe;
            border-radius: 2rem;
            padding: clamp(1.25rem, 3vw, 2rem);
            box-shadow: 0 18px 50px -28px rgba(76, 29, 149, .55);
            margin-bottom: 2rem;
        }

        .arc-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.1rem;
        }

        .arc-section-head h2 {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 600;
            font-size: clamp(1.25rem, 3vw, 1.6rem);
            margin: 0;
            color: #4c1d95;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .arc-subject-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: #f5f3ff;
            color: #6d28d9;
            border-radius: 999px;
            padding: .3rem .75rem;
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: .02em;
            text-transform: uppercase;
        }

        .arc-feature {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 1.25rem;
            align-items: center;
            background: linear-gradient(135deg, #f5f3ff, #eff6ff);
            border: 2px solid #ddd6fe;
            border-radius: 1.5rem;
            padding: clamp(1.1rem, 2.5vw, 1.6rem);
        }

        .arc-feature-main {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .arc-feature-emoji {
            width: 68px;
            height: 68px;
            flex: 0 0 auto;
            border-radius: 1.2rem;
            display: grid;
            place-items: center;
            font-size: 2.2rem;
            background: #fff;
            box-shadow: 0 10px 22px -14px rgba(30, 27, 75, .55);
        }

        .arc-feature h3 {
            margin: 0 0 .3rem;
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: clamp(1.15rem, 2.6vw, 1.5rem);
            color: #312e81;
        }

        .arc-feature p {
            margin: 0 0 .65rem;
            color: #5b5675;
            font-weight: 700;
            line-height: 1.55;
            font-size: .95rem;
        }

        .arc-feature-meta {
            display: flex;
            gap: .45rem;
            flex-wrap: wrap;
            font-size: .78rem;
            font-weight: 900;
            color: #6d28d9;
        }

        .arc-feature-meta span {
            background: #fff;
            border: 1px solid #e9d5ff;
            border-radius: 999px;
            padding: .28rem .65rem;
        }

        .arc-play-btn,
        .arc-secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            border: 0;
            cursor: pointer;
            text-decoration: none;
            font-weight: 900;
            border-radius: 999px;
            transition: transform .15s ease, box-shadow .15s ease;
            white-space: nowrap;
        }

        .arc-play-btn {
            background: linear-gradient(180deg, #8b5cf6, #6d28d9);
            color: #fff;
            padding: .95rem 1.9rem;
            font-size: 1.05rem;
            box-shadow: 0 6px 0 #4c1d95, 0 16px 30px -14px rgba(76, 29, 149, .9);
        }

        .arc-play-btn:hover { transform: translateY(-2px); }
        .arc-play-btn:active { transform: translateY(4px); box-shadow: 0 2px 0 #4c1d95; }

        .arc-play-btn.is-disabled,
        .arc-play-btn[aria-disabled="true"] {
            background: #cbd5e1;
            color: #475569;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        .arc-secondary-btn {
            background: #fff;
            color: #4c1d95;
            border: 2px solid #ddd6fe;
            padding: .8rem 1.4rem;
            font-size: .95rem;
        }

        .arc-secondary-btn:hover { border-color: #a78bfa; transform: translateY(-1px); }

        .arc-catalog-title {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: 1.2rem;
            color: #4c1d95;
            margin: 0 0 1rem;
        }

        .arc-catalog-title .arc-count {
            font-family: 'Nunito', sans-serif;
            font-size: .78rem;
            background: #ede9fe;
            color: #6d28d9;
            border-radius: 999px;
            padding: .2rem .6rem;
            font-weight: 900;
        }

        .arc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1rem;
        }

        .arc-card {
            position: relative;
            background: #fff;
            border: 2px solid #eef2ff;
            border-radius: 1.4rem;
            padding: 1.1rem;
            display: flex;
            flex-direction: column;
            gap: .7rem;
            box-shadow: 0 10px 26px -22px rgba(30, 27, 75, .6);
            overflow: hidden;
        }

        .arc-card::before {
            content: '';
            position: absolute;
            inset: 0 0 auto;
            height: 5px;
            background: var(--arc-card-color, #7c3aed);
            opacity: .8;
        }

        .arc-card.is-locked { opacity: .78; background: #fbfbfe; }

        .arc-card-top {
            display: flex;
            align-items: center;
            gap: .65rem;
        }

        .arc-card-emoji {
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            font-size: 1.55rem;
            background: #f8fafc;
            border-radius: .9rem;
        }

        .arc-card h3 {
            margin: 0;
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: 1.02rem;
            line-height: 1.25;
            color: #312e81;
        }

        .arc-card-subject {
            margin: .15rem 0 0;
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .03em;
            text-transform: uppercase;
            color: #7c3aed;
        }

        .arc-card-blurb {
            margin: 0;
            font-size: .84rem;
            font-weight: 700;
            line-height: 1.5;
            color: #64748b;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .arc-card-foot {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            flex-wrap: wrap;
            font-size: .75rem;
            font-weight: 900;
            color: #64748b;
        }

        .arc-lock {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            color: #94a3b8;
        }

        .arc-best {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            color: #b45309;
        }

        .arc-mini-play {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .3rem;
            background: #f5f3ff;
            color: #6d28d9;
            border-radius: 999px;
            padding: .42rem .8rem;
            font-size: .78rem;
            font-weight: 900;
            text-decoration: none;
        }

        .arc-mini-play:hover { background: #ede9fe; }

        /* ── Game screen ───────────────────────────────────────────── */

        .arc-game-panel {
            background: #0b0a24;
            border-radius: 1.75rem;
            padding: clamp(.75rem, 2vw, 1.25rem);
            box-shadow: 0 26px 60px -30px rgba(11, 10, 36, .9);
            border: 4px solid rgba(167, 139, 250, .35);
            max-width: min(1180px, calc(100% - 2rem), calc((100dvh - 11.5rem) * 1.48));
            margin-inline: auto;
        }

        .arc-game-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            flex-wrap: wrap;
            color: #fff;
            padding: .2rem .3rem .8rem;
        }

        .arc-page.is-playing .arc-hero {
            padding: .9rem 1rem .75rem;
        }
        .arc-page.is-playing .arc-hero-emoji {
            font-size: 2rem;
        }
        .arc-page.is-playing .arc-hero h1 {
            font-size: clamp(1.25rem, 3.2vw, 1.8rem);
            margin: .35rem 0 .25rem;
        }
        .arc-page.is-playing .arc-hero p {
            font-size: .9rem;
            line-height: 1.4;
        }

        .arc-game-title {
            display: flex;
            align-items: center;
            gap: .55rem;
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .arc-game-chips {
            display: flex;
            gap: .4rem;
            flex-wrap: wrap;
            font-size: .75rem;
            font-weight: 900;
        }

        .arc-game-chips span {
            background: rgba(255, 255, 255, .12);
            color: #e0e7ff;
            border-radius: 999px;
            padding: .3rem .7rem;
        }

        .arc-fs-btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: linear-gradient(180deg, #fde047, #f59e0b);
            color: #422006;
            border: 2px solid #fef08a;
            border-radius: 999px;
            padding: .6rem 1.1rem;
            font: inherit;
            font-size: .9rem;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 4px 0 #b45309, 0 10px 20px -10px rgba(245, 158, 11, .95);
            position: relative;
            z-index: 20;
            pointer-events: auto;
        }
        .arc-fs-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
        }
        .arc-fs-btn:active {
            transform: translateY(2px);
            box-shadow: 0 2px 0 #b45309;
        }

        .arc-game-panel:fullscreen,
        .arc-game-panel:-webkit-full-screen,
        .arc-game-panel.is-fullscreen {
            width: 100vw;
            height: 100dvh;
            max-width: none;
            margin: 0;
            border-radius: 0;
            border: 0;
            padding: clamp(.5rem, 1.5vw, 1rem);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow: auto;
            background: #0b0a24;
            box-sizing: border-box;
        }
        .arc-game-panel.is-fullscreen {
            position: fixed;
            inset: 0;
            z-index: 9999;
        }
        .arc-game-panel:fullscreen .arc-game-top,
        .arc-game-panel:-webkit-full-screen .arc-game-top,
        .arc-game-panel.is-fullscreen .arc-game-top {
            padding: .1rem .2rem .45rem;
        }
        .arc-game-panel:fullscreen .arc-canvas-wrap,
        .arc-game-panel:-webkit-full-screen .arc-canvas-wrap,
        .arc-game-panel.is-fullscreen .arc-canvas-wrap {
            width: min(100%, calc((100dvh - 12rem) * 8 / 5));
            margin-inline: auto;
        }
        .arc-game-panel:fullscreen .arc-under,
        .arc-game-panel:-webkit-full-screen .arc-under,
        .arc-game-panel.is-fullscreen .arc-under {
            padding-top: .45rem;
        }

        .arc-stage {
            position: relative;
            border-radius: 1.2rem;
            overflow: hidden;
            background: #000;
        }

        .arc-hud {
            display: flex;
            gap: .4rem;
            justify-content: space-between;
            padding: .45rem .6rem;
            background: #0b0a24;
        }

        .arc-hud span {
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-weight: 900;
            border-radius: 999px;
            padding: .32rem .8rem;
            font-size: .82rem;
        }

        .arc-hud span:empty { display: none; }

        .arc-canvas-wrap {
            position: relative;
            line-height: 0;
            touch-action: none;
            width: min(100%, calc((100dvh - 16rem) * 8 / 5));
            margin-inline: auto;
        }

        .arc-canvas-wrap canvas {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 8 / 5;
            touch-action: none;
            background: #0b0a24;
        }

        .arc-goal {
            background: #0b0a24;
            color: #f8fafc;
            padding: .5rem .8rem .75rem;
            font-size: .86rem;
            font-weight: 700;
            text-align: center;
            line-height: 1.5;
        }

        .arc-goal:empty { display: none; }

        .arc-buttons {
            display: flex;
            gap: .55rem;
            justify-content: center;
            margin-top: .6rem;
            flex-wrap: wrap;
        }

        .arc-buttons:empty { display: none; }

        .arc-abtn {
            flex: 1 1 90px;
            max-width: 240px;
            height: 60px;
            border: 0;
            border-radius: 1rem;
            background: linear-gradient(180deg, #a78bfa, #7c3aed);
            color: #fff;
            font-size: 1.15rem;
            font-weight: 900;
            box-shadow: 0 5px 0 #4c1d95;
            touch-action: none;
            user-select: none;
            cursor: pointer;
        }

        .arc-abtn:active { transform: translateY(4px); box-shadow: 0 1px 0 #4c1d95; }

        .arc-overlay {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(11, 10, 36, .78);
            backdrop-filter: blur(3px);
            z-index: 5;
            line-height: 1.4;
        }

        .arc-overlay.is-visible { display: flex; }

        .arc-overlay.is-clear {
            background: transparent;
            backdrop-filter: none;
            pointer-events: none;
        }

        .arc-overlay-card {
            background: #fff;
            color: #1e1b4b;
            border-radius: 1.5rem;
            padding: clamp(1.1rem, 3vw, 1.6rem) clamp(1.2rem, 3vw, 2rem);
            text-align: center;
            max-width: 470px;
            width: 100%;
            box-shadow: 0 24px 60px -20px rgba(0, 0, 0, .65);
            animation: arc-zoom .3s cubic-bezier(.3, 1.6, .6, 1);
        }

        .arc-overlay-card .arc-over-emoji {
            font-size: 3rem;
            line-height: 1;
            margin-bottom: .35rem;
        }

        .arc-overlay-card .arc-over-sub {
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #7c3aed;
        }

        .arc-overlay-card h2 {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 600;
            font-size: 1.55rem;
            margin: .25rem 0 .55rem;
            color: #312e81;
        }

        .arc-overlay-card p {
            margin: .25rem 0 .7rem;
            font-weight: 700;
            color: #4b5563;
            font-size: .92rem;
            line-height: 1.5;
        }

        .arc-overlay-card .arc-over-score {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: 3.2rem;
            font-weight: 700;
            color: #f59e0b;
            line-height: 1;
            text-shadow: 0 3px 0 #b45309;
            margin: .35rem 0 .2rem;
        }

        .arc-overlay-card .arc-over-total {
            font-weight: 900;
            color: #4c1d95;
            margin-bottom: .8rem;
        }

        .arc-overlay-card .arc-over-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            border: 0;
            cursor: pointer;
            background: linear-gradient(180deg, #8b5cf6, #6d28d9);
            color: #fff;
            font-weight: 900;
            font-size: 1rem;
            padding: .8rem 1.6rem;
            border-radius: 999px;
            box-shadow: 0 5px 0 #4c1d95;
            margin-top: .3rem;
        }

        .arc-overlay-card .arc-over-btn:active { transform: translateY(4px); box-shadow: 0 1px 0 #4c1d95; }

        .arc-count {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: clamp(5rem, 18vw, 9rem);
            font-weight: 700;
            color: #fde047;
            text-shadow: 0 6px 0 #b45309, 0 0 46px #f97316;
            animation: arc-pop .5s ease;
        }

        .arc-banner {
            position: absolute;
            top: 14%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 6;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: #fff;
            font-weight: 900;
            font-size: clamp(.85rem, 2.4vw, 1.15rem);
            padding: .55rem 1.1rem;
            border-radius: 999px;
            box-shadow: 0 12px 30px -10px rgba(239, 68, 68, .9);
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity .18s ease, transform .18s ease;
        }

        .arc-banner.is-on {
            opacity: 1;
            transform: translateX(-50%) translateY(-4px) scale(1.04);
        }

        .arc-fact {
            display: flex;
            gap: .7rem;
            align-items: flex-start;
            background: #fffbeb;
            border: 2px solid #fde68a;
            border-radius: 1.2rem;
            padding: .9rem 1.1rem;
            color: #92400e;
            font-weight: 700;
            font-size: .9rem;
            line-height: 1.5;
            margin-top: 1rem;
        }

        .arc-under {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            flex-wrap: wrap;
            padding: .9rem .3rem .2rem;
            color: #c7d2fe;
            font-size: .82rem;
            font-weight: 800;
        }

        /* ── Result screen ─────────────────────────────────────────── */

        .arc-result {
            background: #fff;
            border: 4px solid #ede9fe;
            border-radius: 2rem;
            padding: clamp(1.4rem, 4vw, 2.4rem);
            text-align: center;
            box-shadow: 0 22px 60px -34px rgba(76, 29, 149, .6);
        }

        .arc-result-emoji { font-size: 3.4rem; line-height: 1; }
        .arc-result h2 {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 600;
            font-size: clamp(1.5rem, 4vw, 2.1rem);
            color: #4c1d95;
            margin: .4rem 0 .2rem;
        }
        .arc-result .arc-result-score {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-size: clamp(3rem, 9vw, 4.5rem);
            font-weight: 700;
            color: #f59e0b;
            line-height: 1;
            text-shadow: 0 4px 0 #b45309;
            margin: .4rem 0;
        }
        .arc-result .arc-new-best {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: #fef3c7;
            color: #92400e;
            border-radius: 999px;
            padding: .35rem .85rem;
            font-weight: 900;
            font-size: .8rem;
            margin-bottom: .5rem;
        }
        .arc-result-rounds {
            display: flex;
            justify-content: center;
            gap: .5rem;
            flex-wrap: wrap;
            margin: 1rem 0 1.2rem;
        }
        .arc-result-rounds span {
            background: #f5f3ff;
            border: 1px solid #ddd6fe;
            border-radius: .9rem;
            padding: .5rem .8rem;
            font-weight: 900;
            color: #5b21b6;
            font-size: .85rem;
        }
        .arc-result-info {
            display: flex;
            justify-content: center;
            gap: .5rem;
            flex-wrap: wrap;
            margin-bottom: 1.4rem;
        }
        .arc-result-info span {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: .42rem .9rem;
            font-weight: 800;
            color: #475569;
            font-size: .84rem;
        }
        .arc-result-actions {
            display: flex;
            justify-content: center;
            gap: .7rem;
            flex-wrap: wrap;
        }

        @keyframes arc-bob { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-8px) rotate(2deg); } }
        @keyframes arc-zoom { from { transform: scale(.6); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes arc-pop { 0% { transform: scale(.6); } 60% { transform: scale(1.15); } 100% { transform: scale(1); } }

        @media (max-width: 760px) {
            .arc-feature { grid-template-columns: 1fr; }
            .arc-feature .arc-play-btn { width: 100%; }
            .arc-feature-main { gap: .75rem; }
            .arc-feature-emoji { width: 56px; height: 56px; font-size: 1.8rem; }
            .arc-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: .7rem; }
            .arc-card { padding: .85rem; border-radius: 1.1rem; }
            .arc-card-emoji { width: 40px; height: 40px; font-size: 1.3rem; }
            .arc-card h3 { font-size: .92rem; }
            .arc-card-blurb { -webkit-line-clamp: 4; }
            .arc-topbar { padding: .75rem 1rem; }
            .arc-hero { padding-top: 1.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .arc-hero-emoji { animation: none; }
        }
    </style>

    <header class="arc-topbar">
        <div class="arc-topbar-left">
            <a href="{{ \App\Filament\Student\Pages\Dashboard::getUrl() }}" class="arc-back">
                <span>←</span>
                <span>Dashboard</span>
            </a>
            <span class="arc-brand">🎮 Soorya Arcade</span>
        </div>
        <div class="arc-topbar-right">
            <span class="arc-time-pill {{ $playtimeMinutes < 1 ? 'is-empty' : '' }}">
                <span>⏱</span>
                <span>{{ $playtimeMinutes }} {{ \Illuminate\Support\Str::plural('minute', $playtimeMinutes) }} play time</span>
            </span>
        </div>
    </header>

    <div class="arc-wrap">
        @if($gameConfig)
            @php
                $best = (int) ($bestScores[$gameConfig['key']] ?? 0);
            @endphp

            <div class="arc-hero" style="padding-bottom:1rem;">
                <div class="arc-hero-emoji">{{ $gameConfig['emoji'] }}</div>
                <h1>{{ $gameConfig['title'] }}</h1>
                <p>{{ $gameConfig['blurb'] }}</p>
            </div>

            <div class="arc-game-panel" id="arc-game-panel">
                <div class="arc-game-top">
                    <div class="arc-game-title">
                        <span>{{ $gameConfig['emoji'] }}</span>
                        <span>{{ $gameConfig['title'] }}</span>
                    </div>
                    <div class="arc-game-chips">
                        <span>🎯 {{ $gameConfig['rounds'] }} rounds</span>
                        <span>⏱ {{ $gameConfig['reserved_minutes'] }} min reserved</span>
                        @if($best > 0)
                            <span>🏆 Best {{ number_format($best) }}</span>
                        @endif
                        <button type="button" class="arc-fs-btn" id="arc-fs-btn" title="Toggle full screen">⛶ Full screen</button>
                    </div>
                </div>

                <div id="arcade-game-root"
                     data-config="{{ json_encode($gameConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
                     data-best="{{ $best }}">
                    <div class="arc-stage">
                        <div class="arc-hud">
                            <span id="arc-round-label">Round 1 / {{ $gameConfig['rounds'] }}</span>
                            <span id="arc-timer-label"></span>
                            <span id="arc-score-label">⭐ 0</span>
                        </div>

                        <div class="arc-canvas-wrap">
                            <canvas id="arc-canvas" aria-label="{{ $gameConfig['title'] }} game canvas"></canvas>
                            <div class="arc-overlay" id="arc-overlay"></div>
                            <div class="arc-banner" id="arc-banner"></div>
                        </div>

                        <div class="arc-goal" id="arc-goal"></div>
                    </div>

                    <div class="arc-buttons" id="arc-buttons"></div>

                    <div class="arc-under">
                        <span>🕹️ {{ $gameConfig['controls'] }}</span>
                        <span id="arc-save-status">Play time left: {{ $playtimeMinutes }} min</span>
                    </div>
                </div>
            </div>

            <div class="arc-fact">
                <span style="font-size:1.3rem;line-height:1;">💡</span>
                <span><strong>Did you know?</strong> {{ $gameConfig['fact'] }}</span>
            </div>
        @elseif($result)
            <div class="arc-hero" style="padding-bottom:1rem;">
                <div class="arc-hero-emoji">🏁</div>
                <h1>Great game!</h1>
                <p>Your score is saved. Keep learning and come back for another round!</p>
            </div>

            <div class="arc-result">
                <div class="arc-result-emoji">{{ $result['emoji'] }}</div>
                <h2>{{ $result['title'] }}</h2>

                @if($result['is_new_best'])
                    <div class="arc-new-best">🏆 New personal best!</div>
                @endif

                <div class="arc-result-score">{{ number_format($result['score']) }}</div>

                @if(! empty($result['rounds']))
                    <div class="arc-result-rounds">
                        @foreach($result['rounds'] as $index => $roundScore)
                            <span>Round {{ $index + 1 }}: {{ number_format((int) $roundScore) }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="arc-result-info">
                    <span>🏆 Best: {{ number_format($result['best']) }}</span>
                    <span>⏱ Used: {{ $result['used_minutes'] }} min</span>
                    <span>🎒 Play time left: {{ $result['playtime_minutes'] }} min</span>
                </div>

                <div class="arc-result-actions">
                    <a href="{{ \App\Filament\Student\Pages\Arcade::getUrl(['game' => $result['game_key']]) }}" class="arc-play-btn">
                        <span>▶</span>
                        <span>Play again</span>
                    </a>
                    <a href="{{ \App\Filament\Student\Pages\Arcade::getUrl() }}" class="arc-secondary-btn">
                        <span>🎮</span>
                        <span>All games</span>
                    </a>
                    <a href="{{ \App\Filament\Student\Pages\Dashboard::getUrl() }}" class="arc-secondary-btn">
                        <span>🏠</span>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        @else
            <div class="arc-hero">
                <div class="arc-hero-emoji">🎮</div>
                <h1>Play Zone</h1>
                <p>Pass a quiz to earn <strong>10 minutes</strong> of play time. The more quizzes you pass, the more you can play!</p>
            </div>

            @if($notice)
                <div class="arc-alert">
                    <span style="font-size:1.2rem;line-height:1;">⏳</span>
                    <span>{!! nl2br(e($notice)) !!}</span>
                </div>
            @endif

            @php
                $availableGames = collect($games)->where('available', true);
                $comingSoonGames = collect($games)->where('available', false);
            @endphp

            <section class="arc-available">
                <div class="arc-section-head">
                    <h2>🚀 Ready to play</h2>
                    <span class="arc-subject-chip">⏱ {{ $playtimeMinutes }} min available</span>
                </div>

                @foreach($availableGames as $game)
                    @php $gameBest = (int) ($bestScores[$game['key']] ?? 0); @endphp
                    <div class="arc-feature" style="--arc-card-color: {{ $game['color'] }};">
                        <div class="arc-feature-main">
                            <div class="arc-feature-emoji">{{ $game['emoji'] }}</div>
                            <div>
                                <h3>{{ $game['title'] }}</h3>
                                <p>{{ $game['blurb'] }}</p>
                                <div class="arc-feature-meta">
                                    <span>{{ $game['subject'] }}</span>
                                    <span>🎯 {{ $game['rounds'] }} rounds</span>
                                    <span>⏱ {{ $game['reserved_minutes'] }} min to play</span>
                                    @if($gameBest > 0)
                                        <span>🏆 Best {{ number_format($gameBest) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($playtimeMinutes >= $game['reserved_minutes'])
                            <a href="{{ \App\Filament\Student\Pages\Arcade::getUrl(['game' => $game['key']]) }}" class="arc-play-btn">
                                <span>▶</span>
                                <span>Play now</span>
                            </a>
                        @else
                            <span class="arc-play-btn is-disabled" aria-disabled="true">
                                <span>🔒</span>
                                <span>Earn {{ $game['reserved_minutes'] }} min</span>
                            </span>
                        @endif
                    </div>
                @endforeach
            </section>

            <h2 class="arc-catalog-title">
                <span>🗺️ Coming soon</span>
                <span class="arc-count">{{ $comingSoonGames->count() }} games</span>
            </h2>

            <div class="arc-grid">
                @foreach($comingSoonGames as $game)
                    <article class="arc-card is-locked" style="--arc-card-color: {{ $game['color'] }};">
                        <div class="arc-card-top">
                            <div class="arc-card-emoji">{{ $game['emoji'] }}</div>
                            <div>
                                <h3>{{ $game['title'] }}</h3>
                                <p class="arc-card-subject">{{ $game['subject'] }}</p>
                            </div>
                        </div>
                        <p class="arc-card-blurb">{{ $game['blurb'] }}</p>
                        <div class="arc-card-foot">
                            <span class="arc-lock">🔒 Coming soon</span>
                            <span>{{ $game['seconds'] }}s × {{ $game['rounds'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>

@if($gameConfig)
<script data-navigate-once>
(function () {
    'use strict';

    var root = document.getElementById('arcade-game-root');

    if (!root) {
        return;
    }

    var config;

    try {
        config = JSON.parse(root.getAttribute('data-config') || '{}');
    } catch (error) {
        return;
    }

    if (!config.key) {
        return;
    }

    /* ---------------------------------------------------------------
     |  Sound (WebAudio, no external files)
     | --------------------------------------------------------------- */
    var sfx = (function () {
        var ctx = null;

        function ac() {
            if (!ctx) {
                try {
                    ctx = new (window.AudioContext || window.webkitAudioContext)();
                } catch (error) {
                    ctx = null;
                }
            }

            if (ctx && ctx.state === 'suspended') {
                ctx.resume();
            }

            return ctx;
        }

        function tone(frequency, duration, type, volume, when) {
            var audio = ac();

            if (!audio) {
                return;
            }

            var start = audio.currentTime + (when || 0);
            var oscillator = audio.createOscillator();
            var gain = audio.createGain();

            oscillator.type = type || 'sine';
            oscillator.frequency.setValueAtTime(frequency, start);
            gain.gain.setValueAtTime(volume || .1, start);
            gain.gain.exponentialRampToValueAtTime(.0008, start + duration);
            oscillator.connect(gain);
            gain.connect(audio.destination);
            oscillator.start(start);
            oscillator.stop(start + duration + .02);
        }

        return {
            tap: function () { tone(520, .05, 'triangle', .07); },
            ok: function () { [523, 659].forEach(function (f, i) { tone(f, .15, 'triangle', .12, i * .08); }); },
            bad: function () { tone(200, .18, 'sawtooth', .07); tone(150, .25, 'sawtooth', .07, .12); },
            tick: function () { tone(1250, .04, 'square', .035); },
            coin: function () { tone(988, .07, 'square', .05); tone(1319, .18, 'square', .05, .07); },
            combo: function () { [659, 880, 1175, 1568].forEach(function (f, i) { tone(f, .12, 'square', .06, i * .05); }); },
            fanfare: function () { [523, 659, 784, 1047, 784, 1047, 1319].forEach(function (f, i) { tone(f, .24, 'triangle', .12, i * .11); }); },
            whoosh: function () { [300, 500, 800, 1200].forEach(function (f, i) { tone(f, .08, 'sine', .06, i * .03); }); }
        };
    })();

    /* ---------------------------------------------------------------
     |  Element data & the first game: Element Bubble Blaster
     | --------------------------------------------------------------- */
    var EL_ALL = 'H He Li Be B C N O F Ne Na Mg Al Si P S Cl Ar K Ca Sc Ti V Cr Mn Fe Co Ni Cu Zn Ga Ge As Se Br Kr Rb Sr Y Zr Nb Mo Tc Ru Rh Pd Ag Cd In Sn Sb Te I Xe Cs Ba La Ce Pr Nd Pm Sm Eu Gd Tb Dy Ho Er Tm Yb Lu Hf Ta W Re Os Ir Pt Au Hg Tl Pb Bi Po At Rn Fr Ra Ac Th Pa U Np Pu Am Cm Bk Cf Es Fm Md No Lr Rf Db Sg Bh Hs Mt Ds Rg Cn Nh Fl Mc Lv Ts Og'.split(' ');
    var EL_NAME = {
        H: 'Hydrogen', He: 'Helium', Li: 'Lithium', C: 'Carbon', N: 'Nitrogen', O: 'Oxygen', F: 'Fluorine',
        Ne: 'Neon', Na: 'Sodium', Mg: 'Magnesium', Al: 'Aluminium', Si: 'Silicon', P: 'Phosphorus',
        S: 'Sulfur', Cl: 'Chlorine', Ar: 'Argon', K: 'Potassium', Ca: 'Calcium', Ti: 'Titanium',
        Cr: 'Chromium', Fe: 'Iron', Ni: 'Nickel', Cu: 'Copper', Zn: 'Zinc', Br: 'Bromine',
        Kr: 'Krypton', Ag: 'Silver', Sn: 'Tin', I: 'Iodine', Xe: 'Xenon', Pt: 'Platinum',
        Au: 'Gold', Hg: 'Mercury', Pb: 'Lead', Rn: 'Radon', U: 'Uranium'
    };
    var NOBLE = ['He', 'Ne', 'Ar', 'Kr', 'Xe', 'Rn'];
    var METALS = ['Li', 'Na', 'K', 'Mg', 'Ca', 'Al', 'Ti', 'Cr', 'Fe', 'Ni', 'Cu', 'Zn', 'Ag', 'Sn', 'Pt', 'Au', 'Hg', 'Pb', 'U'];
    var NONMETALS = ['H', 'C', 'N', 'O', 'F', 'Cl', 'S', 'P', 'Br', 'I'];

    function fakeSym() {
        var upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        var lower = 'abcdefghijklmnopqrstuvwxyz';

        for (;;) {
            var symbol = Math.random() < .15
                ? upper[Math.floor(Math.random() * 26)]
                : upper[Math.floor(Math.random() * 26)] + lower[Math.floor(Math.random() * 26)];

            if (EL_ALL.indexOf(symbol) < 0) {
                return symbol;
            }
        }
    }

    function segDist(px, py, ax, ay, bx, by) {
        var dx = bx - ax;
        var dy = by - ay;
        var l = dx * dx + dy * dy;
        var t = l ? ((px - ax) * dx + (py - ay) * dy) / l : 0;
        t = Math.max(0, Math.min(1, t));
        return Math.hypot(px - ax - t * dx, py - ay - t * dy);
    }

    function isPrime(n) { if (n < 2) return false; for (var i = 2; i * i <= n; i++) { if (n % i === 0) return false; } return true; }

    var GAME_DEFS = {
        bubbles: {
            time: config.seconds || 40,
            goal: config.goal || 650,
            make: function (api, r) {
                var named = Object.keys(EL_NAME);
                var targets = r === 1 ? named : r === 2 ? NOBLE : METALS;
                // Round 1 is "spot the real element", so every non-target is a
                // fake symbol. Rounds 2 and 3 use real but wrong-category
                // elements alongside the fakes.
                var distractors = r === 1
                    ? []
                    : r === 2
                        ? named.filter(function (symbol) { return NOBLE.indexOf(symbol) < 0; })
                        : NONMETALS.concat(NOBLE);
                var why = r === 1 ? 'is NOT an element!' : r === 2 ? 'is not a noble gas' : 'is not a metal';

                api.goal([
                    '🎯 Shoot only <b>REAL element</b> symbols — fakes cost points!',
                    '🎯 Shoot only the <b>NOBLE GASES</b>: He · Ne · Ar · Kr · Xe · Rn',
                    '🎯 Shoot only the <b>METALS</b> — Na, K, Fe, Cu, Au…'
                ][r - 1]);

                var bubbles = [];
                var spawn = 0;
                var shots = [];
                var aim = -Math.PI / 2;

                return {
                    update: function (dt) {
                        spawn -= dt;

                        if (spawn <= 0) {
                            spawn = Math.max(.45, .95 - r * .12);
                            var target = Math.random() < .5;
                            var fake = !target && (r === 1 || Math.random() < .35);

                            bubbles.push({
                                x: api.rand(50, 750),
                                y: -40,
                                vy: api.rand(55, 85) + r * 22,
                                s: target ? api.pick(targets) : fake ? fakeSym() : api.pick(distractors),
                                t: target,
                                ph: Math.random() * 6,
                                r: 34
                            });
                        }

                        bubbles.forEach(function (bubble) {
                            bubble.y += bubble.vy * dt;
                            bubble.ph += dt * 2;
                        });

                        bubbles = bubbles.filter(function (bubble) { return bubble.y < 540; });
                        shots.forEach(function (shot) { shot.l -= dt; });
                        shots = shots.filter(function (shot) { return shot.l > 0; });
                    },
                    down: function (x, y) {
                        aim = Math.atan2(y - 470, x - 400);

                        var hit = null;
                        var bestDistance = 1e9;

                        bubbles.forEach(function (bubble) {
                            var bx = bubble.x + Math.sin(bubble.ph) * 10;
                            var distance = Math.hypot(x - bx, y - bubble.y);

                            if (distance < bubble.r + 12 && distance < bestDistance) {
                                bestDistance = distance;
                                hit = bubble;
                            }
                        });

                        shots.push({ x: x, y: y, l: .15 });
                        api.sfx.tap();

                        if (!hit) {
                            return;
                        }

                        bubbles.splice(bubbles.indexOf(hit), 1);

                        var hitX = hit.x + Math.sin(hit.ph) * 10;

                        if (hit.t) {
                            api.add(10, hitX, hit.y, hit.s + (EL_NAME[hit.s] ? ' = ' + EL_NAME[hit.s] : ''));
                            api.pop(hitX, hit.y, '#67e8f9', 18);
                        } else {
                            api.cut(15, hitX, hit.y, hit.s + ' ' + why);
                            api.pop(hitX, hit.y, '#f87171', 10);
                        }
                    },
                    draw: function (g) {
                        api.bg('#0f172a', '#1e3a8a');

                        g.strokeStyle = '#ffffff10';
                        for (var x = 0; x < 800; x += 40) {
                            g.beginPath();
                            g.moveTo(x, 0);
                            g.lineTo(x, 500);
                            g.stroke();
                        }

                        bubbles.forEach(function (bubble) {
                            var bx = bubble.x + Math.sin(bubble.ph) * 10;
                            var gradient = g.createRadialGradient(bx - 10, bubble.y - 12, 4, bx, bubble.y, bubble.r);
                            gradient.addColorStop(0, '#f0f9ff');
                            gradient.addColorStop(.45, '#7dd3fc');
                            gradient.addColorStop(1, '#0369a1');
                            g.globalAlpha = .92;
                            api.circle(bx, bubble.y, bubble.r, gradient);
                            g.globalAlpha = 1;
                            g.strokeStyle = '#e0f2fe';
                            g.lineWidth = 2;
                            g.beginPath();
                            g.arc(bx, bubble.y, bubble.r, 0, 6.28);
                            g.stroke();
                            api.text(bubble.s, bx, bubble.y + 1, 26, '#fff', 'center', '#0c4a6e');
                        });

                        shots.forEach(function (shot) {
                            g.strokeStyle = 'rgba(250,204,21,' + shot.l * 6 + ')';
                            g.lineWidth = 5;
                            g.beginPath();
                            g.moveTo(400, 470);
                            g.lineTo(shot.x, shot.y);
                            g.stroke();
                        });

                        g.save();
                        g.translate(400, 480);
                        g.rotate(aim + Math.PI / 2);
                        api.rrect(-12, -50, 24, 50, 6, '#94a3b8', '#1e293b', 3);
                        g.restore();
                        api.circle(400, 485, 30, '#475569');
                        api.emoji('🧪', 400, 482, 30);
                    }
                };
            }
        },
        lander: { time: 50, goal: 650, buttons: [{ k: "left", l: "◀" }, { k: "up", l: "🔥 THRUST" }, { k: "right", l: "▶" }], make(api, r) {
  api.goal(["🌙 Land gently on the yellow pad! Keep your speed <b style='color:#4ade80'>GREEN</b>.", "Smaller pad, farther away…", "Tiny pad and a sideways drift — expert landing!"][r - 1]);
  const pw = [170, 110, 80][r - 1];
  const padX = r === 1 ? 315 : r === 2 ? api.rand(480, 620) : api.pick([api.rand(80, 180), api.rand(560, 660)]), padY = 430;
  const pts = []; for (let x = 0; x <= 800; x += 40) pts.push([x, api.rand(385, 470)]);
  for (let i = pts.length - 1; i >= 0; i--) if (pts[i][0] >= padX && pts[i][0] <= padX + pw) pts.splice(i, 1);
  pts.push([padX, padY], [padX + pw, padY]); pts.sort((a, b) => a[0] - b[0]);
  const groundAt = x => { for (let i = 0; i < pts.length - 1; i++) { const [x1, y1] = pts[i], [x2, y2] = pts[i + 1]; if (x >= x1 && x <= x2) return x2 === x1 ? y1 : y1 + (y2 - y1) * (x - x1) / (x2 - x1); } return 470; };
  const stars = [...Array(70)].map(() => [Math.random() * 800, Math.random() * 380, Math.random() * 1.6 + .4]);
  const Lm = { x: r === 1 ? 400 : api.pick([140, 660]), y: 60, vx: 0, vy: 0, fuel: 100 }, drift = r === 3 ? api.pick([-9, 9]) : 0;
  let done = false, crashed = false, thr = false, pd = 0;
  return {
    update(dt) {
      if (done) return;
      thr = (api.held("up") || api.held("space") || pd === 1) && Lm.fuel > 0;
      let side = (api.held("left") || pd === 2) ? -1 : (api.held("right") || pd === 3) ? 1 : 0; if (Lm.fuel <= 0) side = 0;
      Lm.vy += (36 - (thr ? 92 : 0)) * dt; Lm.vx += (side * 45 + drift) * dt;
      if (thr) Lm.fuel -= 20 * dt; if (side) Lm.fuel -= 8 * dt; Lm.fuel = Math.max(0, Lm.fuel);
      Lm.x += Lm.vx * dt; Lm.y += Lm.vy * dt;
      if (Lm.x < 20) { Lm.x = 20; Lm.vx = 0; } if (Lm.x > 780) { Lm.x = 780; Lm.vx = 0; } if (Lm.y < 20) { Lm.y = 20; Lm.vy = Math.max(0, Lm.vy); }
      const gy = Math.min(groundAt(Lm.x - 16), groundAt(Lm.x + 16));
      if (Lm.y + 24 >= gy) {
        done = true; const onPad = Lm.x - 16 >= padX && Lm.x + 16 <= padX + pw, soft = Lm.vy < 55 && Math.abs(Lm.vx) < 35;
        if (onPad && soft) { Lm.y = padY - 24; api.add(100 + Math.round(Lm.fuel * 1.5) + Math.round(api.timeLeft * 2), Lm.x, Lm.y - 70, "THE EAGLE HAS LANDED!"); api.pop(Lm.x, Lm.y, "#fde047", 30); api.later(1000, () => api.end(0, "🌙 Perfect landing! Fuel left: " + Math.round(Lm.fuel) + "%")); }
        else { crashed = true; api.pop(Lm.x, Lm.y, "#f97316", 45); api.cut(0, Lm.x, Lm.y - 50, onPad ? "💥 Too fast!" : "💥 Missed the pad!"); api.later(1100, () => api.end(0, onPad ? "💥 Too fast — the landing legs crumpled! Try a gentler touchdown." : "💥 You missed the landing pad! Steer with ◀ ▶.")); }
      }
    },
    timeMsg: () => "⏱ Out of time — Mission Control called you home!",
    down(x) { pd = x < 220 ? 2 : x > 580 ? 3 : 1; }, up() { pd = 0; },
    draw(g) {
      api.bg("#020617", "#1e1b4b"); stars.forEach(s => api.circle(s[0], s[1], s[2], "#fff"));
      api.emoji("🌍", 720, 70, 54);
      g.beginPath(); g.moveTo(0, 500); pts.forEach(p => g.lineTo(p[0], p[1])); g.lineTo(800, 500); g.closePath(); g.fillStyle = "#6b7280"; g.fill(); g.strokeStyle = "#d1d5db"; g.lineWidth = 2; g.stroke();
      api.rrect(padX, padY - 4, pw, 8, 3, "#facc15"); api.circle(padX + 4, padY - 8, 4, Date.now() % 600 < 300 ? "#ef4444" : "#7f1d1d"); api.circle(padX + pw - 4, padY - 8, 4, Date.now() % 600 < 300 ? "#ef4444" : "#7f1d1d");
      if (!crashed) {
        g.save(); g.translate(Lm.x, Lm.y);
        if (thr && !done) { g.fillStyle = "#f97316"; g.beginPath(); g.moveTo(-8, 12); g.lineTo(8, 12); g.lineTo(0, 30 + Math.random() * 18); g.fill(); }
        g.strokeStyle = "#e5e7eb"; g.lineWidth = 3; g.beginPath(); g.moveTo(-10, 10); g.lineTo(-18, 24); g.moveTo(10, 10); g.lineTo(18, 24); g.stroke();
        api.rrect(-15, -6, 30, 18, 4, "#fbbf24", "#92400e", 2); api.rrect(-11, -22, 22, 18, 6, "#e5e7eb", "#475569", 2); api.circle(0, -13, 5, "#38bdf8");
        g.restore();
      }
      const safe = Lm.vy < 55 && Math.abs(Lm.vx) < 35;
      api.rrect(16, 70, 200, 70, 12, "#0008");
      api.text("Speed " + Math.round(Math.hypot(Lm.vx, Lm.vy)), 30, 92, 18, safe ? "#4ade80" : "#f87171", "left");
      api.text("Fuel", 30, 120, 16, "#fff", "left"); api.rrect(80, 112, 120, 14, 7, "#334155"); api.rrect(80, 112, 1.2 * Lm.fuel, 14, 7, Lm.fuel < 25 ? "#ef4444" : "#22c55e");
      if (drift) api.text("Drift " + (drift > 0 ? "→" : "←"), 690, 130, 18, "#fde047");
    }
  };
} },
        ninja: { time: 40, goal: 650, make(api, r) {
  const rule = [n => n % 2 === 0, n => n % 3 === 0, isPrime][r - 1];
  const not = ["is odd!", "is not a multiple of 3", "is not prime"][r - 1];
  api.goal("🔪 Swipe to slice only the <b>" + ["EVEN numbers", "MULTIPLES OF 3", "PRIME numbers"][r - 1] + "</b>!");
  const FR = ["🍉", "🍊", "🍎", "🍍", "🥥", "🍋", "🍑"];
  let F = [], H = [], sp = .3, trail = [], lp = null;
  const spawn = () => { const n = r === 3 ? api.ri(2, 40) : api.ri(1, r === 1 ? 20 : 36); F.push({ x: api.rand(120, 680), y: 540, vx: api.rand(-90, 90), vy: -api.rand(560, 680), n, e: api.pick(FR), r: 42, rot: 0, vr: api.rand(-2, 2) }); };
  return {
    update(dt) {
      sp -= dt; if (sp <= 0) { sp = api.rand(.6, 1) - r * .08; spawn(); if (Math.random() < .3 + r * .1) spawn(); }
      [F, H].forEach(A => A.forEach(f => { f.vy += 600 * dt; f.x += f.vx * dt; f.y += f.vy * dt; f.rot += f.vr * dt; }));
      F = F.filter(f => f.y < 600); H = H.filter(f => f.y < 600);
      trail.forEach(t => t.l -= dt * 3); trail = trail.filter(t => t.l > 0);
    },
    down(x, y) { lp = [x, y]; trail.push({ x, y, l: 1 }); },
    move(x, y, d) {
      if (!d || !lp) return; trail.push({ x, y, l: 1 });
      for (let i = F.length - 1; i >= 0; i--) {
        const f = F[i]; if (segDist(f.x, f.y, lp[0], lp[1], x, y) > f.r) continue;
        F.splice(i, 1); H.push(Object.assign({}, f, { vx: -130, vy: f.vy - 80, vr: -4, side: -1 }), Object.assign({}, f, { vx: 130, vy: f.vy - 80, vr: 4, side: 1 }));
        if (rule(f.n)) { api.add(10, f.x, f.y - 40, "✂ " + f.n); api.pop(f.x, f.y, "#fde047", 14); } else { api.cut(15, f.x, f.y - 40, f.n + " " + not); api.pop(f.x, f.y, "#f87171", 10); }
      }
      lp = [x, y];
    },
    up() { lp = null; },
    draw(g) {
      api.bg("#7c2d12", "#431407"); g.fillStyle = "#ffffff08"; for (let y = 0; y < 500; y += 50) g.fillRect(0, y, 800, 25);
      F.forEach(f => { api.emoji(f.e, f.x, f.y, 84, f.rot); api.text(String(f.n), f.x, f.y + 2, 38, "#fff", "center", "#000"); });
      H.forEach(h => { g.save(); g.translate(h.x, h.y); g.rotate(h.rot); g.beginPath(); g.rect(h.side < 0 ? -60 : 0, -60, 60, 120); g.clip(); api.emoji(h.e, 0, 0, 84); g.restore(); });
      if (trail.length > 1) { g.strokeStyle = "#fff"; g.lineCap = "round"; for (let i = 1; i < trail.length; i++) { g.globalAlpha = trail[i].l; g.lineWidth = 8 * trail[i].l; g.beginPath(); g.moveTo(trail[i - 1].x, trail[i - 1].y); g.lineTo(trail[i].x, trail[i].y); g.stroke(); } g.globalAlpha = 1; }
    }
  };
} },
        flyer: { time: 45, goal: 650, buttons: [{ k: "up", l: "⬆ LIFT" }], make(api, r) {
  const gapH = [200, 170, 150][r - 1], spd = [150, 170, 190][r - 1], target = [37, 100, 260][r - 1];
  api.goal(["✈️ Tap to keep the Wright Flyer up! Beat Orville’s first flight: <b>37 m</b>", "Fly through the gaps — aim for <b>100 m</b>!", "Wilbur flew <b>260 m</b> that same day — can you?"][r - 1]);
  let y = 220, vy = 0, dist = 0, cols = [], nextC = 320, crashed = false, beat = false, banked = 0, prop = 0;
  const flap = () => { if (crashed) return; vy = -230; api.sfx.tap(); };
  function crash() { crashed = true; api.pop(140, y, "#f97316", 30); api.cut(0, 160, y - 40, "💥 Crash!"); api.later(900, () => api.end(0, "💥 Crashed after " + Math.floor(dist) + " m" + (beat ? " — but you beat the record! 🏆" : ". Try again next round!"))); }
  return {
    update(dt) {
      prop += dt * 40; if (crashed) { vy += 600 * dt; y = Math.min(470, y + vy * dt); return; }
      vy += 520 * dt; y += vy * dt; const dx = spd * dt; dist += dx / 8;
      const m = Math.floor(dist); if (m > banked) { api.addQuiet(m - banked); banked = m; }
      if (!beat && dist >= target) { beat = true; api.add(50, 200, 120, "🏆 " + target + " m!"); banner("🏆 " + target + " m RECORD!"); }
      cols.forEach(c => { c.x -= dx; if (!c.p && c.x + c.w < 120) { c.p = true; api.add(5, 140, y - 30); } });
      nextC -= dx; if (nextC <= 0) { nextC = api.rand(240, 310); cols.push({ x: 820, gy: api.rand(60, 440 - gapH), w: 64, p: false }); }
      cols = cols.filter(c => c.x > -90);
      if (y > 448 || y < 8) return crash();
      for (const c of cols) if (140 + 22 > c.x && 140 - 22 < c.x + c.w && (y - 12 < c.gy || y + 12 > c.gy + gapH)) return crash();
    },
    timeMsg: () => "🛬 Safe landing after " + Math.floor(dist) + " m!" + (beat ? " Record beaten! 🏆" : ""),
    press(k) { if (k === "up" || k === "space") flap(); }, down() { flap(); },
    draw(g) {
      api.bg("#7dd3fc", "#e0f2fe");
      g.fillStyle = "#fde68a"; g.beginPath(); g.moveTo(0, 500); for (let x = 0; x <= 800; x += 20) g.lineTo(x, 465 + Math.sin((x + dist * 8) / 60) * 8); g.lineTo(800, 500); g.fill();
      cols.forEach(c => { api.rrect(c.x, -20, c.w, c.gy + 20, 18, "#475569", "#1e293b", 3); api.emoji("⛈️", c.x + c.w / 2, c.gy - 22, 34); api.rrect(c.x - 6, c.gy + gapH, c.w + 12, 520, 30, "#d97706", "#92400e", 3); api.emoji("🐦", c.x + c.w / 2, c.gy + gapH + 26, 26); });
      g.save(); g.translate(140, y); g.rotate(Math.max(-.4, Math.min(.6, vy / 600)));
      api.rrect(-34, -16, 68, 6, 2, "#f5f5f4", "#57534e", 2); api.rrect(-34, 4, 68, 6, 2, "#f5f5f4", "#57534e", 2);
      g.strokeStyle = "#57534e"; g.lineWidth = 2; [-26, 0, 26].forEach(x => { g.beginPath(); g.moveTo(x, -10); g.lineTo(x, 4); g.stroke(); });
      api.rrect(-6, -6, 30, 10, 3, "#a16207"); api.circle(-38, -3, 3, "#57534e");
      g.save(); g.translate(-40, -3); g.scale(1, Math.abs(Math.sin(prop))); api.rrect(-2, -14, 4, 28, 2, "#78350f"); g.restore();
      api.emoji("🧑", 6, -14, 18); g.restore();
      api.rrect(560, 14, 224, 40, 12, "#0007"); api.text(Math.floor(dist) + " m  /  " + target + " m", 672, 34, 22, beat ? "#fde047" : "#fff");
    }
  };
} },
        immune: { time: 40, goal: 650, make(api, r) {
  api.goal(["🦠 Tap the <b>GERMS</b> — never the red blood cells!", "Viruses split in two halfway — stop them early!", "Armoured germs 🛡 need <b>two taps</b>!"][r - 1]);
  let E = [], sp = 0;
  return {
    update(dt) {
      sp -= dt;
      if (sp <= 0) { sp = Math.max(.35, .8 - r * .12); const germ = Math.random() < .55; E.push({ x: -40, y: api.rand(110, 440), vx: api.rand(70, 110) + r * 20, germ, kind: germ ? (Math.random() < .5 ? "bac" : "vir") : "rbc", hp: germ && r === 3 && Math.random() < .4 ? 2 : 1, s: germ ? 30 : 34, rot: Math.random() * 6, split: false }); }
      const add = [];
      E.forEach(e => { e.x += e.vx * dt; e.rot += dt * (e.germ ? 2 : .6); if (r >= 2 && e.kind === "vir" && !e.split && e.x > 400) { e.split = true; e.s = 24; add.push(Object.assign({}, e, { y: e.y + 26, vx: e.vx * 1.1 })); e.y -= 20; } });
      E = E.concat(add).filter(e => { if (e.x > 840) { if (e.germ) api.cut(5, 740, e.y, "infection!"); return false; } return true; });
    },
    down(x, y) {
      for (let i = E.length - 1; i >= 0; i--) {
        const e = E[i]; if (Math.hypot(x - e.x, y - e.y) > e.s + 10) continue;
        if (!e.germ) { api.cut(15, e.x, e.y, "That’s a red blood cell!"); api.pop(e.x, e.y, "#ef4444", 8); E.splice(i, 1); }
        else { e.hp--; if (e.hp <= 0) { api.add(10, e.x, e.y); api.pop(e.x, e.y, "#86efac", 16); E.splice(i, 1); } else { api.sfx.tap(); api.pop(e.x, e.y, "#fff", 6); } }
        return;
      }
    },
    draw(g) {
      api.bg("#450a0a", "#7f1d1d"); api.rrect(0, 80, 800, 380, 0, "#991b1b"); g.fillStyle = "#7f1d1d"; g.fillRect(0, 70, 800, 14); g.fillRect(0, 456, 800, 14);
      E.forEach(e => {
        if (e.kind === "rbc") { api.circle(e.x, e.y, e.s, "#dc2626"); api.circle(e.x, e.y, e.s * .5, "#b91c1c"); g.strokeStyle = "#fca5a5"; g.lineWidth = 2; g.beginPath(); g.arc(e.x, e.y, e.s, 0, 6.28); g.stroke(); }
        else if (e.kind === "bac") api.emoji("🦠", e.x, e.y, e.s * 2.1, e.rot * .3);
        else { g.save(); g.translate(e.x, e.y); g.rotate(e.rot); g.strokeStyle = "#a3e635"; g.lineWidth = 4; for (let k = 0; k < 10; k++) { const a = k * .628; g.beginPath(); g.moveTo(Math.cos(a) * e.s * .7, Math.sin(a) * e.s * .7); g.lineTo(Math.cos(a) * e.s * 1.15, Math.sin(a) * e.s * 1.15); g.stroke(); api.circle(Math.cos(a) * e.s * 1.15, Math.sin(a) * e.s * 1.15, 4, "#d9f99d"); } api.circle(0, 0, e.s * .75, "#65a30d"); g.restore(); }
        if (e.hp > 1) { g.strokeStyle = "#e5e7eb"; g.lineWidth = 4; g.beginPath(); g.arc(e.x, e.y, e.s + 8, 0, 6.28); g.stroke(); }
      });
      api.emoji("🛡️", 760, 40, 34); api.text("Your body", 680, 40, 18, "#fecaca");
    }
  };
} }
    };

    var definition = GAME_DEFS[config.key];

    if (!definition) {
        return;
    }

    var level = {
        game: config.key,
        title: config.title,
        emoji: config.emoji,
        subject: config.subject,
        color: config.color || '#0ea5e9',
        how: config.blurb,
        controls: config.controls,
        fact: config.fact
    };

    /* ---------------------------------------------------------------
     |  DOM
     | --------------------------------------------------------------- */
    var canvas = root.querySelector('#arc-canvas');
    var context = canvas.getContext('2d');
    var overlay = root.querySelector('#arc-overlay');
    var bannerElement = root.querySelector('#arc-banner');
    var goalElement = root.querySelector('#arc-goal');
    var buttonsElement = root.querySelector('#arc-buttons');
    var roundLabel = root.querySelector('#arc-round-label');
    var timerLabel = root.querySelector('#arc-timer-label');
    var scoreLabel = root.querySelector('#arc-score-label');
    var saveStatus = root.querySelector('#arc-save-status');
    var panel = document.getElementById('arc-game-panel');
    var fsBtn = document.getElementById('arc-fs-btn');

    var round = 0;
    var total = 0;
    var roundScore = 0;
    var totalRounds = parseInt(config.rounds, 10) || 3;
    var combo = 0;
    var game = null;
    var state = 'intro';
    var timeLeft = 0;
    var frame = 0;
    var last = performance.now();
    var flash = 0;
    var shakeTime = 0;
    var particles = [];
    var floats = [];
    var held = {};
    var roundScores = [];
    var pointerDown = false;
    var playSeconds = 0;
    var bannerTimeout = null;

    function fit() {
        var width = canvas.clientWidth || 800;
        var dpr = window.devicePixelRatio || 1;
        var scale = width / 800;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(width * 5 / 8 * dpr);
        context.setTransform(scale * dpr, 0, 0, scale * dpr, 0, 0);
    }

    var forceCssFullscreen = false;

    function nativeFullscreenElement() {
        return document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement || null;
    }

    function isFullscreen() {
        return nativeFullscreenElement() === panel || forceCssFullscreen;
    }

    function updateFsButton() {
        if (!fsBtn) {
            return;
        }

        fsBtn.textContent = isFullscreen() ? '✕ Exit full screen' : '⛶ Full screen';
        fsBtn.setAttribute('aria-pressed', isFullscreen() ? 'true' : 'false');
    }

    function applyFullscreenState(active) {
        forceCssFullscreen = !!active;

        if (panel) {
            panel.classList.toggle('is-fullscreen', !!active);
        }

        updateFsButton();
        fit();
        setTimeout(fit, 60);
        setTimeout(fit, 250);
    }

    function syncFullscreen() {
        if (!panel) {
            return;
        }

        var native = nativeFullscreenElement();

        if (native === panel) {
            panel.classList.add('is-fullscreen');
            forceCssFullscreen = false;
            updateFsButton();
            fit();
            setTimeout(fit, 60);
            setTimeout(fit, 220);
            return;
        }

        // Native fullscreen ended (for example via ESC). If we are not in
        // CSS-fallback mode, leave fullscreen completely.
        if (!native && !forceCssFullscreen) {
            panel.classList.remove('is-fullscreen');
            updateFsButton();
            fit();
            setTimeout(fit, 60);
        }
    }

    function requestFullscreen() {
        if (!panel) {
            return;
        }

        // Always show the CSS fullscreen immediately so the button works
        // even when native fullscreen is unavailable or denied.
        applyFullscreenState(true);

        if (nativeFullscreenElement() === panel) {
            return;
        }

        var request = panel.requestFullscreen || panel.webkitRequestFullscreen || panel.msRequestFullscreen;

        if (!request) {
            return;
        }

        try {
            var result = request.call(panel);

            if (result && typeof result.then === 'function') {
                result.catch(function () {
                    // Native fullscreen was blocked; keep the CSS fallback.
                    applyFullscreenState(true);
                });
            }
        } catch (error) {
            // Keep the CSS fallback.
        }
    }

    function toggleFullscreen() {
        if (!panel) {
            return;
        }

        if (nativeFullscreenElement() === panel) {
            var exit = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;

            applyFullscreenState(false);

            if (exit) {
                try {
                    var result = exit.call(document);
                    if (result && typeof result.catch === 'function') {
                        result.catch(function () {});
                    }
                } catch (error) {}
            }

            return;
        }

        if (forceCssFullscreen) {
            applyFullscreenState(false);
            return;
        }

        requestFullscreen();
    }

    function floatText(text, x, y, color) {
        floats.push({ t: text, x: x || 400, y: y || 250, c: color, l: 1.1 });
    }

    function banner(text) {
        bannerElement.textContent = text;
        bannerElement.classList.add('is-on');
        clearTimeout(bannerTimeout);
        bannerTimeout = setTimeout(function () {
            bannerElement.classList.remove('is-on');
        }, 1300);
    }

    function confetti(count) {
        var colors = ['#f59e0b', '#ef4444', '#22c55e', '#3b82f6', '#a855f7', '#fde047', '#ec4899'];
        var stage = root.querySelector('.arc-stage');

        if (!stage) {
            return;
        }

        for (var i = 0; i < (count || 40); i++) {
            var piece = document.createElement('i');
            piece.style.position = 'absolute';
            piece.style.zIndex = '7';
            piece.style.pointerEvents = 'none';
            piece.style.width = (6 + Math.random() * 6) + 'px';
            piece.style.height = (8 + Math.random() * 8) + 'px';
            piece.style.left = (Math.random() * 100) + '%';
            piece.style.top = '-16px';
            piece.style.background = colors[i % colors.length];
            piece.style.borderRadius = '2px';
            piece.style.transition = 'transform ' + (1.6 + Math.random() * 1.2) + 's linear, opacity 1.4s linear';
            stage.appendChild(piece);

            (function (element) {
                requestAnimationFrame(function () {
                    element.style.transform = 'translate(' + ((Math.random() - .5) * 160) + 'px, ' + (stage.clientHeight + 80) + 'px) rotate(' + (Math.random() * 720) + 'deg)';
                    element.style.opacity = '0';
                });
                setTimeout(function () { element.remove(); }, 3200);
            })(piece);
        }
    }

    var api = {
        W: 800,
        H: 500,
        sfx: sfx,
        g: context,
        get round() { return round; },
        get timeLeft() { return timeLeft; },
        get combo() { return combo; },
        rand: function (a, b) { return a + Math.random() * (b - a); },
        ri: function (a, b) { return Math.floor(a + Math.random() * (b - a + 1)); },
        pick: function (list) { return list[Math.floor(Math.random() * list.length)]; },
        shuffle: function (list) {
            var copy = list.slice();
            for (var i = copy.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var swap = copy[i];
                copy[i] = copy[j];
                copy[j] = swap;
            }
            return copy;
        },
        held: function (key) { return !!held[key]; },
        add: function (n, x, y, label) {
            combo++;
            var multiplier = Math.min(3, 1 + Math.floor(combo / 5) * .5);
            var value = Math.round(n * multiplier);
            roundScore += value;
            floatText('+' + value + (label ? '  ' + label : ''), x, y, '#fde047');
            sfx.coin();

            if (combo >= 5 && combo % 5 === 0) {
                banner('🔥 COMBO ×' + multiplier);
                sfx.combo();
            }

            updateHud();
            return value;
        },
        addQuiet: function (n) { roundScore += n; updateHud(); },
        cut: function (n, x, y, label) {
            combo = 0;
            roundScore = Math.max(0, roundScore - n);
            floatText((n ? '−' + n + '  ' : '') + (label || ''), x, y, '#fca5a5');
            sfx.bad();
            flash = .22;
            shakeTime = .25;
            updateHud();
        },
        miss: function (label, x, y) { combo = 0; floatText(label, x, y, '#e5e7eb'); sfx.ok(); updateHud(); },
        note: function (text, x, y, color) { floatText(text, x, y, color || '#fff'); },
        pop: function (x, y, color, count) {
            for (var i = 0; i < (count || 14); i++) {
                var angle = Math.random() * 6.283;
                var speed = 60 + Math.random() * 200;
                particles.push({
                    x: x, y: y,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,
                    l: .5 + Math.random() * .5,
                    c: color || '#fde047',
                    r: 2 + Math.random() * 4
                });
            }
        },
        goal: function (html) { goalElement.innerHTML = html; },
        end: function (bonus, message) {
            if (state !== 'play') {
                return;
            }

            if (bonus) {
                roundScore += bonus;
            }

            endRound(message || '', bonus);
        },
        emoji: function (emoji, x, y, size, rotation, flip) {
            context.save();
            context.translate(x, y);
            if (rotation) { context.rotate(rotation); }
            if (flip) { context.scale(-1, 1); }
            context.font = Math.round(size) + "px 'Segoe UI Emoji','Apple Color Emoji','Noto Color Emoji',sans-serif";
            context.fillStyle = '#000';
            context.textAlign = 'center';
            context.textBaseline = 'middle';
            context.fillText(emoji, 0, size * .06);
            context.restore();
        },
        text: function (text, x, y, size, color, align, stroke) {
            context.font = "800 " + Math.round(size) + "px 'Trebuchet MS',system-ui,sans-serif";
            context.textAlign = align || 'center';
            context.textBaseline = 'middle';
            if (stroke) {
                context.lineWidth = Math.max(3, size / 6);
                context.strokeStyle = stroke;
                context.lineJoin = 'round';
                context.strokeText(text, x, y);
            }
            context.fillStyle = color || '#fff';
            context.fillText(text, x, y);
        },
        circle: function (x, y, radius, color) {
            context.beginPath();
            context.arc(x, y, radius, 0, 6.2832);
            context.fillStyle = color;
            context.fill();
        },
        rrect: function (x, y, width, height, radius, color, stroke, lineWidth) {
            context.beginPath();
            context.moveTo(x + radius, y);
            context.arcTo(x + width, y, x + width, y + height, radius);
            context.arcTo(x + width, y + height, x, y + height, radius);
            context.arcTo(x, y + height, x, y, radius);
            context.arcTo(x, y, x + width, y, radius);
            context.closePath();
            if (color) { context.fillStyle = color; context.fill(); }
            if (stroke) { context.strokeStyle = stroke; context.lineWidth = lineWidth || 2; context.stroke(); }
        },
        bg: function (from, to) {
            var gradient = context.createLinearGradient(0, 0, 0, 500);
            gradient.addColorStop(0, from);
            gradient.addColorStop(1, to);
            context.fillStyle = gradient;
            context.fillRect(0, 0, 800, 500);
        },
        later: function (ms, callback) { setTimeout(callback, ms); }
    };

    function updateHud() {
        roundLabel.textContent = 'Round ' + Math.max(1, round) + ' / ' + totalRounds;
        timerLabel.textContent = '⏱ ' + Math.ceil(timeLeft);
        scoreLabel.textContent = '⭐ ' + (total + roundScore);
    }

    function showOverlay(html, clear) {
        overlay.classList.add('is-visible');
        overlay.classList.toggle('is-clear', !!clear);
        overlay.innerHTML = html;
    }

    function hideOverlay() {
        overlay.classList.remove('is-visible');
        overlay.classList.remove('is-clear');
        overlay.innerHTML = '';
    }

    function intro() {
        state = 'intro';
        showOverlay(
            '<div class="arc-overlay-card">' +
                '<div class="arc-over-emoji">' + level.emoji + '</div>' +
                '<div class="arc-over-sub">' + level.subject + '</div>' +
                '<h2>' + level.title + '</h2>' +
                '<p>' + level.how + '</p>' +
                '<p style="font-size:.84rem;color:#6b7280;">🎮 ' + level.controls + '</p>' +
                '<button type="button" class="arc-over-btn" id="arc-play">▶ PLAY</button>' +
            '</div>'
        );

        root.querySelector('#arc-play').addEventListener('click', function () {
            sfx.whoosh();
            requestFullscreen();
            startRound();
        });
    }

    function startRound() {
        round++;
        roundScore = 0;
        combo = 0;
        particles = [];
        floats = [];
        held = {};
        timeLeft = definition.time;
        game = definition.make(api, round) || {};
        updateHud();
        countdown(3);
    }

    function countdown(number) {
        state = 'count';
        showOverlay(
            '<div class="arc-count">' + (number > 0 ? number : 'GO!') + '</div>',
            true
        );

        if (number > 0) {
            sfx.tick();
            setTimeout(function () { countdown(number - 1); }, 650);
        } else {
            sfx.combo();
            setTimeout(function () {
                hideOverlay();
                state = 'play';
                last = performance.now();
            }, 450);
        }
    }

    function endRound(message, bonus) {
        state = 'between';
        total += roundScore;
        roundScores.push(roundScore);
        updateHud();

        var isFinal = round >= totalRounds;
        sfx.fanfare();
        confetti(isFinal ? 80 : 36);

        showOverlay(
            '<div class="arc-overlay-card">' +
                '<div class="arc-over-sub">Round ' + round + (isFinal ? ' · Final' : '') + ' complete</div>' +
                (message ? '<p>' + message + '</p>' : '') +
                '<div class="arc-over-score">+' + roundScore + '</div>' +
                '<div class="arc-over-total">Total ⭐ ' + total + '</div>' +
                '<button type="button" class="arc-over-btn" id="arc-next">' + (isFinal ? '🏁 Finish' : '▶ Round ' + (round + 1)) + '</button>' +
            '</div>'
        );

        root.querySelector('#arc-next').addEventListener('click', function () {
            if (isFinal) {
                finish();
            } else {
                startRound();
            }
        });
    }

    function finish() {
        state = 'done';
        cancelAnimationFrame(frame);
        cleanup();

        showOverlay(
            '<div class="arc-overlay-card">' +
                '<div class="arc-over-emoji">🏁</div>' +
                '<h2>Saving your score…</h2>' +
                '<p>Great playing! Hold on a moment.</p>' +
            '</div>'
        );

        if (saveStatus) {
            saveStatus.textContent = 'Saving score…';
        }

        var componentElement = root.closest('[wire\\:id]');
        var wire = componentElement && window.Livewire
            ? window.Livewire.find(componentElement.getAttribute('wire:id'))
            : null;

        if (!wire || typeof wire.completeGame !== 'function') {
            showSaveError('We could not save your score automatically.');
            return;
        }

        try {
            var request = wire.completeGame(total, roundScores, Math.round(playSeconds));

            if (request && typeof request.catch === 'function') {
                request.catch(function () {
                    showSaveError('We could not save your score. Check your connection and try again.');
                });
            }
        } catch (error) {
            showSaveError('We could not save your score. Please try again.');
        }

        setTimeout(function () {
            if (document.body.contains(root) && state === 'done') {
                showSaveError('Saving is taking longer than expected.');
            }
        }, 10000);
    }

    function showSaveError(message) {
        if (saveStatus) {
            saveStatus.textContent = message;
        }

        showOverlay(
            '<div class="arc-overlay-card">' +
                '<div class="arc-over-emoji">😕</div>' +
                '<h2>Score not saved</h2>' +
                '<p>' + message + '</p>' +
                '<p>Your total score was <strong>' + total + '</strong>.</p>' +
                '<a class="arc-over-btn" href="' + (config.index_url || '/student/arcade') + '">Back to Arcade</a>' +
            '</div>'
        );
    }

    function loop(now) {
        var dt = Math.min(.05, (now - last) / 1000);
        last = now;

        if (state === 'play') {
            timeLeft -= dt;
            playSeconds += dt;

            if (timeLeft <= 0) {
                timeLeft = 0;
                var message = game && game.timeMsg ? game.timeMsg() : '⏱ Time’s up!';
                endRound(message, 0);
            }

            if (state === 'play' && game && game.update) {
                game.update(dt);
            }

            if (Math.random() < .2) {
                updateHud();
            }
        }

        context.save();

        if (shakeTime > 0) {
            shakeTime -= dt;
            context.translate((Math.random() - .5) * 12, (Math.random() - .5) * 12);
        }

        if (game && game.draw) {
            game.draw(context);
        } else {
            api.bg(level.color, '#0b0a24');
            api.emoji(level.emoji, 400, 250, 160);
        }

        particles.forEach(function (particle) {
            particle.l -= dt;
            particle.x += particle.vx * dt;
            particle.y += particle.vy * dt;
            particle.vy += 300 * dt;
            context.globalAlpha = Math.max(0, Math.min(1, particle.l * 2));
            api.circle(particle.x, particle.y, particle.r, particle.c);
        });

        particles = particles.filter(function (particle) { return particle.l > 0; });
        context.globalAlpha = 1;

        floats.forEach(function (floating) {
            floating.l -= dt;
            floating.y -= 45 * dt;
            context.globalAlpha = Math.max(0, Math.min(1, floating.l * 1.5));
            api.text(floating.t, Math.max(90, Math.min(710, floating.x)), floating.y, 24, floating.c, 'center', '#000a');
        });

        floats = floats.filter(function (floating) { return floating.l > 0; });
        context.globalAlpha = 1;

        if (flash > 0) {
            flash -= dt;
            context.fillStyle = 'rgba(239,68,68,' + Math.max(0, flash) + ')';
            context.fillRect(0, 0, 800, 500);
        }

        context.restore();
        frame = requestAnimationFrame(loop);
    }

    function pointerPosition(event) {
        var rect = canvas.getBoundingClientRect();
        return [
            (event.clientX - rect.left) / rect.width * 800,
            (event.clientY - rect.top) / rect.height * 500
        ];
    }

    function onPointerDown(event) {
        event.preventDefault();

        try {
            canvas.setPointerCapture(event.pointerId);
        } catch (error) {}

        pointerDown = true;
        var position = pointerPosition(event);

        if (state === 'play' && game && game.down) {
            game.down(position[0], position[1]);
        }
    }

    function onPointerMove(event) {
        var position = pointerPosition(event);

        if (state === 'play' && game && game.move) {
            game.move(position[0], position[1], pointerDown);
        }
    }

    function onPointerUp(event) {
        if (!pointerDown) {
            return;
        }

        pointerDown = false;
        var position = pointerPosition(event);

        if (state === 'play' && game && game.up) {
            game.up(position[0], position[1]);
        }
    }

    var keyMap = {
        ArrowLeft: 'left', a: 'left', A: 'left',
        ArrowRight: 'right', d: 'right', D: 'right',
        ArrowUp: 'up', w: 'up', W: 'up',
        ArrowDown: 'down', s: 'down', S: 'down',
        ' ': 'space', Enter: 'space'
    };

    function onKeyDown(event) {
        var key = keyMap[event.key];

        if (!key) {
            return;
        }

        event.preventDefault();

        if (event.repeat || held[key]) {
            return;
        }

        held[key] = true;

        if (state === 'play' && game && game.press) {
            game.press(key);
        }
    }

    function onKeyUp(event) {
        var key = keyMap[event.key];

        if (!key) {
            return;
        }

        held[key] = false;

        if (state === 'play' && game && game.release) {
            game.release(key);
        }
    }

    function onResize() {
        fit();
    }

    function handleFsToggle(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        toggleFullscreen();
    }

    if (fsBtn) {
        fsBtn.addEventListener('click', handleFsToggle);
        fsBtn.addEventListener('pointerup', function (event) {
            // Extra fallback for touch devices where click can be swallowed.
            if (event.pointerType !== 'mouse') {
                handleFsToggle(event);
            }
        });
    }

    document.addEventListener('click', function (event) {
        var button = event.target && event.target.closest ? event.target.closest('#arc-fs-btn') : null;
        if (button) {
            handleFsToggle(event);
        }
    });

    document.addEventListener('fullscreenchange', syncFullscreen);
    document.addEventListener('webkitfullscreenchange', syncFullscreen);
    document.addEventListener('msfullscreenchange', syncFullscreen);
    document.addEventListener('fullscreenerror', function () { applyFullscreenState(true); });
    document.addEventListener('webkitfullscreenerror', function () { applyFullscreenState(true); });
    document.addEventListener('keydown', function (event) {
        if ((event.key === 'Escape' || event.key === 'Esc') && forceCssFullscreen && !nativeFullscreenElement()) {
            event.preventDefault();
            applyFullscreenState(false);
        }
    });
    updateFsButton();

    function cleanup() {
        document.removeEventListener('keydown', onKeyDown);
        document.removeEventListener('keyup', onKeyUp);
        window.removeEventListener('resize', onResize);
    }

    canvas.addEventListener('pointerdown', onPointerDown);
    canvas.addEventListener('pointermove', onPointerMove);
    canvas.addEventListener('pointerup', onPointerUp);
    canvas.addEventListener('pointercancel', onPointerUp);
    document.addEventListener('keydown', onKeyDown);
    document.addEventListener('keyup', onKeyUp);
    window.addEventListener('resize', onResize);

    fit();
    setTimeout(fit, 60);
    updateHud();

    if (definition.buttons && definition.buttons.length) {
        buttonsElement.innerHTML = definition.buttons.map(function (button) {
            return '<button type="button" class="arc-abtn" data-key="' + button.k + '">' + button.l + '</button>';
        }).join('');

        buttonsElement.querySelectorAll('.arc-abtn').forEach(function (button) {
            var key = button.getAttribute('data-key');

            button.addEventListener('pointerdown', function (event) {
                event.preventDefault();
                held[key] = true;

                if (state === 'play' && game && game.press) {
                    game.press(key);
                }
            });

            var release = function () {
                if (!held[key]) {
                    return;
                }

                held[key] = false;

                if (state === 'play' && game && game.release) {
                    game.release(key);
                }
            };

            button.addEventListener('pointerup', release);
            button.addEventListener('pointerleave', release);
            button.addEventListener('pointercancel', release);
        });
    }

    intro();
    frame = requestAnimationFrame(loop);
})();
</script>
@endif
