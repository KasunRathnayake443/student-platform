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

            @if($comingSoonGames->isNotEmpty())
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
        var held = null;

        function stopHeld() {
            if (!held) {
                return;
            }

            try {
                held.gain.gain.setTargetAtTime(0, held.audio.currentTime, .015);
                held.oscillator.stop(held.audio.currentTime + .1);
            } catch (error) {
                // The audio context may already be closed — nothing to clean up.
            }

            held = null;
        }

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
            whoosh: function () { [300, 500, 800, 1200].forEach(function (f, i) { tone(f, .08, 'sine', .06, i * .03); }); },
            hold: function (on, frequency) {
                if (!on) {
                    stopHeld();
                    return;
                }

                if (held) {
                    return;
                }

                var audio = ac();

                if (!audio) {
                    return;
                }

                var oscillator = audio.createOscillator();
                var gain = audio.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.value = frequency || 650;
                gain.gain.value = .1;
                oscillator.connect(gain);
                gain.connect(audio.destination);
                oscillator.start();

                held = { oscillator: oscillator, gain: gain, audio: audio };
            }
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
                var roundPlans = [
                    { goal: '🎯 Shoot only <b>REAL element</b> symbols — fakes cost points!', targets: named, distractors: [], why: 'is NOT an element!', fakeOnly: true },
                    { goal: '🎯 Shoot only the <b>NOBLE GASES</b>: He · Ne · Ar · Kr · Xe · Rn', targets: NOBLE, distractors: named.filter(function (symbol) { return NOBLE.indexOf(symbol) < 0; }), why: 'is not a noble gas' },
                    { goal: '🎯 Shoot only the <b>METALS</b> — Na, K, Fe, Cu, Au…', targets: METALS, distractors: NONMETALS.concat(NOBLE), why: 'is not a metal' },
                    { goal: '🎯 Shoot only <b>NON-METALS</b>: H · C · N · O · S · Cl…', targets: NONMETALS, distractors: METALS.concat(NOBLE), why: 'is not a non-metal' },
                    { goal: '⚡ Faster! Shoot only <b>REAL elements</b> — fake symbols are back!', targets: named, distractors: [], why: 'is NOT an element!', fakeOnly: true },
                    { goal: '⚡ Faster! Shoot only the <b>NOBLE GASES</b>.', targets: NOBLE, distractors: named.filter(function (symbol) { return NOBLE.indexOf(symbol) < 0; }), why: 'is not a noble gas' },
                    { goal: '⚡ Faster! Shoot only the <b>METALS</b>.', targets: METALS, distractors: NONMETALS.concat(NOBLE), why: 'is not a metal' },
                    { goal: '⚡ Faster! Shoot only the <b>NON-METALS</b>.', targets: NONMETALS, distractors: METALS.concat(NOBLE), why: 'is not a non-metal' },
                    { goal: '🔥 Expert! Shoot only <b>REAL elements</b> — don’t get tricked!', targets: named, distractors: [], why: 'is NOT an element!', fakeOnly: true },
                    { goal: '🔥 Expert! Shoot only the <b>NOBLE GASES</b>.', targets: NOBLE, distractors: named.filter(function (symbol) { return NOBLE.indexOf(symbol) < 0; }), why: 'is not a noble gas' },
                    { goal: '🔥 Expert! Shoot only the <b>METALS</b>.', targets: METALS, distractors: NONMETALS.concat(NOBLE), why: 'is not a metal' },
                    { goal: '🔥 Expert! Shoot only the <b>NON-METALS</b>.', targets: NONMETALS, distractors: METALS.concat(NOBLE), why: 'is not a non-metal' },
                    { goal: '🏆 Master round! Shoot only <b>REAL elements</b> — fastest bubbles yet!', targets: named, distractors: [], why: 'is NOT an element!', fakeOnly: true }
                ];
                var plan = roundPlans[Math.max(0, Math.min(roundPlans.length - 1, r - 1))];
                var targets = plan.targets;
                var distractors = plan.distractors;
                var why = plan.why;

                api.goal(plan.goal);

                var bubbles = [];
                var spawn = 0;
                var shots = [];
                var aim = -Math.PI / 2;
                var speedBoost = Math.min(8, r - 1) * 6;

                return {
                    update: function (dt) {
                        spawn -= dt;

                        if (spawn <= 0) {
                            spawn = Math.max(.28, .95 - Math.min(r, 10) * .07);
                            var target = Math.random() < (r > 8 ? .45 : .5);
                            var fake = !target && (plan.fakeOnly || Math.random() < .35);
                            var symbol = target
                                ? api.pick(targets)
                                : fake || distractors.length === 0
                                    ? fakeSym()
                                    : api.pick(distractors);

                            bubbles.push({
                                x: api.rand(50, 750),
                                y: -40,
                                vy: api.rand(55, 85) + Math.min(r, 10) * 18 + speedBoost,
                                s: symbol,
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
  const plans = [
    { pw: 170, pad: "center", drift: 0, msg: "🌙 Land gently on the yellow pad! Keep your speed <b style='color:#4ade80'>GREEN</b>." },
    { pw: 155, pad: "right", drift: 0, msg: "🌙 A smaller pad, a little farther away…" },
    { pw: 140, pad: "edge", drift: 0, msg: "🌙 Tiny pad — pick your spot and ease down!" },
    { pw: 130, pad: "any", drift: 5, msg: "🌙 The pad can be anywhere now — look before you burn!" },
    { pw: 120, pad: "any", drift: 6, msg: "⚡ A gentle side drift has begun. Correct for it!" },
    { pw: 112, pad: "any", drift: 8, msg: "⚡ Narrower pad and a stronger drift." },
    { pw: 104, pad: "edge", drift: 10, msg: "⚡ Edge landing! The pad hugs the crater rim." },
    { pw: 96, pad: "any", drift: 12, msg: "⚡ Gusty drift — fight the sideways pull." },
    { pw: 90, pad: "any", drift: 14, msg: "🔥 Expert! Pinpoint pad, tricky drift." },
    { pw: 84, pad: "edge", drift: 16, msg: "🔥 Tiny pad on the edge — precision needed!" },
    { pw: 78, pad: "any", drift: 18, msg: "🔥 Strong crosswind! Stay calm and steer." },
    { pw: 70, pad: "edge", drift: 20, msg: "🔥 Almost there — the smallest pad yet!" },
    { pw: 62, pad: "any", drift: 22, msg: "🏆 Master landing! Bring Eagle home on the smallest pad." }
  ];
  const plan = plans[Math.max(0, Math.min(plans.length - 1, r - 1))], pw = plan.pw, padY = 430;
  const padX = plan.pad === "center" ? (800 - pw) / 2 : plan.pad === "right" ? api.rand(480, 620) : plan.pad === "edge" ? api.pick([api.rand(80, 180), api.rand(560, 660)]) : api.rand(60, 740 - pw);
  api.goal(plan.msg);
  const pts = []; for (let x = 0; x <= 800; x += 40) pts.push([x, api.rand(385, 470)]);
  for (let i = pts.length - 1; i >= 0; i--) if (pts[i][0] >= padX && pts[i][0] <= padX + pw) pts.splice(i, 1);
  pts.push([padX, padY], [padX + pw, padY]); pts.sort((a, b) => a[0] - b[0]);
  const groundAt = x => { for (let i = 0; i < pts.length - 1; i++) { const [x1, y1] = pts[i], [x2, y2] = pts[i + 1]; if (x >= x1 && x <= x2) return x2 === x1 ? y1 : y1 + (y2 - y1) * (x - x1) / (x2 - x1); } return 470; };
  const stars = [...Array(70)].map(() => [Math.random() * 800, Math.random() * 380, Math.random() * 1.6 + .4]);
  const Lm = { x: r === 1 ? 400 : api.pick([140, 660]), y: 60, vx: 0, vy: 0, fuel: 100 }, drift = plan.drift ? api.pick([-plan.drift, plan.drift]) : 0;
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
} },

        stacker: { time: 60, goal: 650, buttons: [{ k: "space", l: "⬇ DROP" }], make(api, r) {
          const target = [10, 14, 18][r - 1], BH = 24;
          api.goal("🔺 Tap to drop each stone block. Line it up perfectly! Build <b>" + target + "</b> layers.");
          let layers = [{ x: 200, w: 400 }], cur = null, spd = [170, 220, 270][r - 1], fall = [], over = false, cam = 0;
          const yOf = i => 470 - i * BH;
          const next = () => { const p = layers[layers.length - 1], left = Math.random() < .5; cur = { x: left ? 0 : 800 - p.w, w: p.w, dir: left ? 1 : -1 }; };
          next();
          function drop() {
            if (over || !cur) return;
            const p = layers[layers.length - 1], l = Math.max(cur.x, p.x), rr = Math.min(cur.x + cur.w, p.x + p.w), ov = rr - l, y = yOf(layers.length);
            if (ov <= 0) { over = true; fall.push({ x: cur.x, w: cur.w, y, vy: 0 }); cur = null; api.cut(0, 400, y - 60, "The block fell!"); api.later(900, () => api.end(0, "🪨 The stone slipped off! You built " + (layers.length - 1) + " layers.")); return; }
            if (Math.abs(cur.x - p.x) <= 6) { layers.push({ x: p.x, w: p.w }); api.add(15, p.x + p.w / 2, y - 40 + cam, "PERFECT!"); api.pop(p.x + p.w / 2, y + cam, "#fde047", 12); }
            else { if (cur.x < p.x) fall.push({ x: cur.x, w: p.x - cur.x, y, vy: 0 }); else fall.push({ x: rr, w: cur.x + cur.w - rr, y, vy: 0 }); layers.push({ x: l, w: ov }); api.add(10, l + ov / 2, y - 40 + cam); }
            if (layers.length - 1 >= target) { cur = null; over = true; api.later(600, () => api.end(50, "🏆 Pyramid complete! +50 bonus")); return; }
            spd += 12; next();
          }
          return {
            update(dt) {
              if (cur) { cur.x += cur.dir * spd * dt; if (cur.x < 0) { cur.x = 0; cur.dir = 1; } if (cur.x + cur.w > 800) { cur.x = 800 - cur.w; cur.dir = -1; } }
              fall.forEach(f => { f.vy += 900 * dt; f.y += f.vy * dt; }); fall = fall.filter(f => f.y < 700);
              cam += (Math.max(0, (layers.length - 11) * BH) - cam) * Math.min(1, dt * 5);
            },
            timeMsg: () => "⏱ Time! You built " + (layers.length - 1) + " layers.",
            press(k) { if (k === "space" || k === "down") drop(); }, down() { drop(); },
            draw(g) {
              api.bg("#fb923c", "#fde68a"); api.circle(660, 90, 46, "#fef3c7");
              g.save(); g.translate(0, cam);
              g.fillStyle = "#d97706"; g.fillRect(0, 494, 800, 300);
              const sh = i => ["#f5d08a", "#e9bd6c", "#f1c97a"][i % 3];
              layers.forEach((L2, i) => api.rrect(L2.x, yOf(i), L2.w, BH - 1, 3, sh(i), "#a16207", 1.5));
              if (cur) api.rrect(cur.x, yOf(layers.length), cur.w, BH - 1, 3, "#fde68a", "#92400e", 2);
              fall.forEach(f => api.rrect(f.x, f.y, f.w, BH - 1, 3, "#e9bd6c", "#a16207", 1));
              g.restore();
              api.emoji("🐪", 80, 460, 50);
              api.rrect(16, 14, 190, 40, 12, "#0006"); api.text("Layers: " + (layers.length - 1) + " / " + target, 110, 34, 20, "#fff");
            }
          };
        } },

        circuit: { time: 60, goal: 550, make(api, r) {
          const n = [4, 5, 6][r - 1], cs = Math.floor(380 / n), ox = 400 - n * cs / 2, oy = 70 + (380 - n * cs) / 2;
          api.goal("💡 Tap tiles to rotate the wires. Connect the battery 🔋 to the bulb 💡!");
          const NB = 1, EB = 2, SB = 4, WB = 8, opp = b => ({ 1: 4, 4: 1, 2: 8, 8: 2 })[b], rot = m => ((m << 1) | (m >> 3)) & 15;
          const sr = api.ri(0, n - 1), tr = api.ri(0, n - 1), vis = new Set(); let path = null;
          (function dfs(x, y, acc) { vis.add(x + "," + y); acc.push([x, y]); if (x === n - 1 && y === tr) { path = acc.slice(); return; } for (const [dx, dy] of api.shuffle([[1, 0], [0, 1], [0, -1], [-1, 0]])) { const nx = x + dx, ny = y + dy; if (nx >= 0 && ny >= 0 && nx < n && ny < n && !vis.has(nx + "," + ny)) dfs(nx, ny, acc); if (path) return; } acc.pop(); })(0, sr, []);
          const M = [...Array(n)].map(() => Array(n).fill(0)), A = [...Array(n)].map(() => Array(n).fill(0)), onPath = new Set(path.map(p => p.join(",")));
          const bit = (dx, dy) => dx === 1 ? EB : dx === -1 ? WB : dy === 1 ? SB : NB;
          path.forEach(([x, y], i) => { if (i === 0) M[y][x] |= WB; else { const [px, py] = path[i - 1], b = bit(x - px, y - py); M[py][px] |= b; M[y][x] |= opp(b); } if (i === path.length - 1) M[y][x] |= EB; });
          for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) { if (!M[y][x]) M[y][x] = api.pick([5, 10, 3, 6, 12, 9, 7, 14, 13, 11]); const k = api.ri(1, 3); for (let i = 0; i < k; i++) M[y][x] = rot(M[y][x]); }
          function lit() { const S = new Set(); if (!(M[sr][0] & WB)) return S; const q = [[0, sr]]; S.add("0," + sr); while (q.length) { const [x, y] = q.shift(); for (const [b, dx, dy] of [[NB, 0, -1], [EB, 1, 0], [SB, 0, 1], [WB, -1, 0]]) { if (!(M[y][x] & b)) continue; const nx = x + dx, ny = y + dy; if (nx < 0 || ny < 0 || nx >= n || ny >= n || !(M[ny][nx] & opp(b))) continue; const k = nx + "," + ny; if (!S.has(k)) { S.add(k); q.push([nx, ny]); } } } return S; }
          const isDone = S => S.has((n - 1) + "," + tr) && (M[tr][n - 1] & EB);
          let S = lit(); if (isDone(S)) { const [x, y] = path[0]; M[y][x] = rot(M[y][x]); S = lit(); }
          let solved = false;
          return {
            update(dt) { for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) A[y][x] *= Math.pow(.0001, dt); },
            down(x, y) {
              if (solved) return; const cx = Math.floor((x - ox) / cs), cy = Math.floor((y - oy) / cs); if (cx < 0 || cy < 0 || cx >= n || cy >= n) return;
              M[cy][cx] = rot(M[cy][cx]); A[cy][cx] -= Math.PI / 2; api.sfx.tap(); S = lit();
              if (isDone(S)) { solved = true; api.add(60 + Math.round(api.timeLeft * 2), ox + n * cs + 40, oy + tr * cs, "LIGHTS ON!"); api.pop(ox + n * cs + 40, oy + tr * cs + cs / 2, "#fde047", 30); api.later(1000, () => api.end(0, "💡 Circuit complete — the bulb is shining!")); }
            },
            timeMsg: () => "⏱ Time! The circuit wasn’t finished.",
            draw(g) {
              api.bg("#0f172a", "#1e293b"); api.rrect(ox - 12, oy - 12, n * cs + 24, n * cs + 24, 16, "#334155");
              for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) {
                const cx = ox + x * cs + cs / 2, cy = oy + y * cs + cs / 2, on = S.has(x + "," + y);
                api.rrect(ox + x * cs + 3, oy + y * cs + 3, cs - 6, cs - 6, 8, "#1e293b", "#475569", 1.5);
                g.save(); g.translate(cx, cy); g.rotate(A[y][x]); g.strokeStyle = on ? (solved ? "#fde047" : "#facc15") : "#64748b"; g.lineWidth = cs * .16; g.lineCap = "round";
                if (on) { g.shadowColor = "#facc15"; g.shadowBlur = 12; }
                [[NB, 0, -1], [EB, 1, 0], [SB, 0, 1], [WB, -1, 0]].forEach(([b, dx, dy]) => { if (M[y][x] & b) { g.beginPath(); g.moveTo(0, 0); g.lineTo(dx * cs / 2, dy * cs / 2); g.stroke(); } });
                g.shadowBlur = 0; api.circle(0, 0, cs * .1, on ? "#fde047" : "#94a3b8"); g.restore();
              }
              api.emoji("🔋", ox - 42, oy + sr * cs + cs / 2, 46);
              if (solved) { const gr = g.createRadialGradient(ox + n * cs + 42, oy + tr * cs + cs / 2, 5, ox + n * cs + 42, oy + tr * cs + cs / 2, 110); gr.addColorStop(0, "#fde047cc"); gr.addColorStop(1, "#fde04700"); g.fillStyle = gr; g.fillRect(0, 0, 800, 500); }
              api.emoji("💡", ox + n * cs + 42, oy + tr * cs + cs / 2, 50);
            }
          };
        } },

        runner: { time: 45, goal: 650, buttons: [{ k: "left", l: "◀" }, { k: "right", l: "▶" }], make(api, r) {
          api.goal(["🏃 Run through the gate with the RIGHT answer! Tables 2–5", "Tables 6–9 — getting faster!", "Mixed tables up to 12 — full speed!"][r - 1]);
          const LX = [220, 400, 580]; let lane = 1, px = 400, speed = 170 + r * 35, scroll = 0, q = null, gate = null, gap = 0;
          function newQ() {
            const a = r === 1 ? api.ri(2, 5) : r === 2 ? api.ri(6, 9) : api.ri(2, 12), b = api.ri(2, r === 3 ? 12 : 10), ans = a * b, o = new Set([ans]);
            while (o.size < 3) { const w = api.pick([ans + a, ans - a, ans + b, ans - b, ans + 1, ans - 1, ans + 10, ans - 10]); if (w > 0) o.add(w); }
            q = { a, b, ans }; gate = { y: -70, vals: api.shuffle([...o]), done: false };
          }
          newQ();
          const press = k => { if (k === "left") lane = Math.max(0, lane - 1); if (k === "right") lane = Math.min(2, lane + 1); api.sfx.tap(); };
          return {
            update(dt) {
              px += (LX[lane] - px) * Math.min(1, dt * 14); scroll = (scroll + speed * dt) % 80;
              if (gate) {
                gate.y += speed * dt;
                if (gate.y >= 390 && !gate.done) { gate.done = true; const v = gate.vals[lane]; if (v === q.ans) { api.add(10, px, 330, q.a + "×" + q.b + "=" + q.ans); api.pop(px, 400, "#4ade80", 12); speed += 8; } else api.cut(10, px, 330, q.a + "×" + q.b + " = " + q.ans); }
                if (gate.y > 560) { gate = null; gap = .35; }
              } else { gap -= dt; if (gap <= 0) newQ(); }
            },
            press, down(x) { press(x < px ? "left" : "right"); },
            draw(g) {
              api.bg("#166534", "#14532d"); api.rrect(120, -10, 560, 520, 0, "#57534e");
              g.fillStyle = "#fafaf9"; [310, 490].forEach(x => { for (let y = -80 + scroll; y < 520; y += 80) g.fillRect(x - 3, y, 6, 40); });
              api.emoji("🌳", 60, (scroll * 2) % 500, 50); api.emoji("🌴", 740, (scroll * 2 + 250) % 500, 50);
              if (gate && !gate.done) gate.vals.forEach((v, i) => { api.rrect(LX[i] - 70, gate.y - 34, 140, 60, 14, "#2563eb", "#fff", 4); api.text(String(v), LX[i], gate.y - 3, 34, "#fff"); });
              api.emoji("🏃", px, 420, 70, 0, true);
              if (q) { api.rrect(250, 14, 300, 64, 18, "#fff", "#1e1b4b", 4); api.text(q.a + " × " + q.b + " = ?", 400, 47, 38, "#1e1b4b"); }
            }
          };
        } },

        sling: { time: 50, goal: 550, make(api, r) {
          api.goal(["🚀 Drag back from the probe, then let go. Let gravity curve you into the target!", "Two planets — bend around them!", "Three planets and a small target. Navigate like Voyager!"][r - 1]);
          const P = [
            [{ x: 400, y: 250, r: 40, m: 9e4, c: "#f59e0b", n: "Jupiter" }],
            [{ x: 330, y: 190, r: 34, m: 7e4, c: "#fbbf24", n: "Saturn" }, { x: 520, y: 330, r: 30, m: 6e4, c: "#6366f1", n: "Neptune" }],
            [{ x: 300, y: 300, r: 28, m: 6e4, c: "#ef4444", n: "Mars" }, { x: 470, y: 170, r: 36, m: 8e4, c: "#f59e0b", n: "Jupiter" }, { x: 570, y: 370, r: 28, m: 6e4, c: "#67e8f9", n: "Uranus" }]][r - 1];
          const T = [{ x: 700, y: 120, r: 40 }, { x: 720, y: 420, r: 34 }, { x: 720, y: 250, r: 28 }][r - 1], S = { x: 80, y: r === 2 ? 120 : 400 };
          const stars = [...Array(60)].map(() => [Math.random() * 800, Math.random() * 500, Math.random() * 1.5 + .3]);
          let p, drag = null, tries = 0, trail = [], won = false;
          const reset = () => { p = { x: S.x, y: S.y, vx: 0, vy: 0, fly: false }; trail = []; }; reset();
          const acc = (x, y) => { let ax = 0, ay = 0; P.forEach(q => { const dx = q.x - x, dy = q.y - y, d2 = Math.max(dx * dx + dy * dy, 400), d = Math.sqrt(d2), a = q.m / d2; ax += a * dx / d; ay += a * dy / d; }); return [ax, ay]; };
          const step = (o, dt) => { const [ax, ay] = acc(o.x, o.y); o.vx += ax * dt; o.vy += ay * dt; o.x += o.vx * dt; o.y += o.vy * dt; };
          const launchV = () => { const vx = (p.x - drag[0]) * 3, vy = (p.y - drag[1]) * 3, s = Math.hypot(vx, vy), k = Math.min(1, 460 / (s || 1)); return [vx * k, vy * k, s]; };
          function crash(msg) { tries++; api.cut(10, p.x, p.y, msg); api.pop(p.x, p.y, "#f97316", 20); reset(); }
          return {
            update(dt) {
              if (!p.fly || won) return;
              for (let i = 0; i < 4; i++) {
                step(p, dt / 4);
                for (const q of P) if (Math.hypot(p.x - q.x, p.y - q.y) < q.r) return crash("Crashed into " + q.n + "!");
                if (Math.hypot(p.x - T.x, p.y - T.y) < T.r) { won = true; api.add(Math.max(40, 120 - tries * 25), T.x, T.y - 60, "ARRIVED!"); api.pop(T.x, T.y, "#a78bfa", 30); api.later(900, () => api.end(0, "🛰️ Mission success in " + (tries + 1) + " launch" + (tries ? "es" : "") + "!")); return; }
                if (p.x < -60 || p.x > 860 || p.y < -60 || p.y > 560) return crash("Lost in deep space!");
              }
              trail.push([p.x, p.y]); if (trail.length > 240) trail.shift();
            },
            down(x, y) { if (!p.fly && !won && Math.hypot(x - p.x, y - p.y) < 90) drag = [x, y]; },
            move(x, y) { if (drag) drag = [x, y]; },
            up() { if (!drag) return; const [vx, vy, s] = launchV(); drag = null; if (s < 40) return; p.vx = vx; p.vy = vy; p.fly = true; api.sfx.whoosh(); },
            timeMsg: () => "⏱ Out of time — the launch window closed!",
            draw(g) {
              api.bg("#020617", "#172554"); stars.forEach(s => api.circle(s[0], s[1], s[2], "#fff"));
              const tg = g.createRadialGradient(T.x, T.y, 4, T.x, T.y, T.r * 1.6); tg.addColorStop(0, "#c4b5fdaa"); tg.addColorStop(1, "#c4b5fd00"); g.fillStyle = tg; g.fillRect(T.x - 80, T.y - 80, 160, 160);
              g.strokeStyle = "#a78bfa"; g.lineWidth = 3; g.setLineDash([6, 6]); g.beginPath(); g.arc(T.x, T.y, T.r, 0, 6.28); g.stroke(); g.setLineDash([]); api.emoji("🎯", T.x, T.y, 34);
              P.forEach(q => { const gr = g.createRadialGradient(q.x - q.r / 3, q.y - q.r / 3, 2, q.x, q.y, q.r); gr.addColorStop(0, "#fff"); gr.addColorStop(.3, q.c); gr.addColorStop(1, "#000"); api.circle(q.x, q.y, q.r, gr); g.strokeStyle = "#ffffff18"; g.beginPath(); g.arc(q.x, q.y, q.r * 2.2, 0, 6.28); g.stroke(); api.text(q.n, q.x, q.y + q.r + 16, 14, "#cbd5e1"); });
              if (trail.length > 1) { g.strokeStyle = "#38bdf8"; g.lineWidth = 2; g.beginPath(); g.moveTo(trail[0][0], trail[0][1]); trail.forEach(t => g.lineTo(t[0], t[1])); g.stroke(); }
              if (drag) {
                const [vx, vy] = launchV(); g.strokeStyle = "#fde047"; g.lineWidth = 3; g.beginPath(); g.moveTo(p.x, p.y); g.lineTo(drag[0], drag[1]); g.stroke();
                const s = { x: p.x, y: p.y, vx, vy }; g.fillStyle = "#fde047"; for (let i = 0; i < 26; i++) { for (let k = 0; k < 3; k++) step(s, .01); if (i % 2 === 0) api.circle(s.x, s.y, 2.5, "#fde047"); }
              }
              api.emoji("🛰️", p.x, p.y, 34);
              if (!p.fly && !drag) { g.strokeStyle = "#ffffff55"; g.setLineDash([4, 4]); g.beginPath(); g.arc(p.x, p.y, 40, 0, 6.28); g.stroke(); g.setLineDash([]); }
              api.text("Launches: " + (tries + (p.fly ? 1 : 0)), 90, 30, 18, "#cbd5e1");
            }
          };
        } },

        floatsink: { time: 40, goal: 600, buttons: [{ k: "up", l: "⬆ FLOATS" }, { k: "down", l: "⬇ SINKS" }], make(api, r) {
          const FS = [
            [["🪵", "Wood", 1], ["🪨", "Rock", 0], ["🍎", "Apple", 1], ["🔑", "Key", 0], ["🧽", "Sponge", 1], ["🪙", "Coin", 0], ["🦆", "Rubber duck", 1], ["⚓", "Anchor", 0], ["🪶", "Feather", 1], ["🥄", "Metal spoon", 0]],
            [["🧊", "Ice", 1, "Ice is lighter than the same amount of water"], ["🥚", "Raw egg", 0, "A fresh egg sinks in plain water"], ["🔩", "Bolt", 0], ["🏐", "Ball", 1], ["✏️", "Wooden pencil", 1], ["🧱", "Brick", 0]],
            [["🍊", "Orange (with peel)", 1, "Air pockets in the peel help it float"], ["🚢", "Steel ship", 1, "Its hollow shape pushes aside lots of water!"], ["🥥", "Coconut", 1], ["💍", "Gold ring", 0], ["🪣", "Empty bucket", 1, "Full of air!"], ["🔨", "Hammer", 0]]];

          const pool = FS.slice(0, r).flat(); api.goal(["🌊 Will it <b>FLOAT</b> or <b>SINK</b>? Swipe ⬆ or ⬇ (or use the buttons) before it reaches the end!", "New objects — think carefully!", "Tricky ones! Remember Archimedes 🛁"][r - 1]);
          let Q = [], sp = 0, tank = [], sy = 0;
          const spd = [110, 140, 165][r - 1];
          function decide(up) {
            const it = Q.filter(i => !i.dec).sort((a, b) => b.x - a.x)[0]; if (!it) return;
            it.dec = true; const ok = (up ? 1 : 0) === it.f;
            if (ok) { api.add(10, it.x, 120, it.n + (it.f ? " floats!" : " sinks!")); } else api.cut(12, it.x, 120, it.n + (it.f ? " FLOATS" : " SINKS"));
            if (it.why) api.note("💡 " + it.why, 400, 250, "#bfdbfe");
            tank.push({ e: it.e, x: it.x, y: 175, f: it.f, ph: Math.random() * 6 }); if (tank.length > 14) tank.shift();
          }
          const Ld = up => { decide(up); api.sfx.tap(); };
          return {
            update(dt) {
              sp -= dt; if (sp <= 0) { sp = [1.7, 1.4, 1.15][r - 1]; const t = api.pick(pool); Q.push({ e: t[0], n: t[1], f: t[2], why: t[3], x: -40, dec: false }); }
              Q.forEach(i => i.x += spd * dt);
              Q = Q.filter(i => { if (i.dec) return false; if (i.x > 780) { api.cut(5, 700, 120, "Too slow!"); tank.push({ e: i.e, x: 760, y: 175, f: i.f, ph: 0 }); return false; } return true; });
              tank.forEach(t => { t.ph += dt * 3; const ty = t.f ? 300 : 448; t.y += (ty - t.y) * Math.min(1, dt * (t.f ? 3 : 1.5)); });
            },
            press(k) { if (k === "up") Ld(true); if (k === "down") Ld(false); },
            down(x, y) { sy = y; }, up(x, y) { const d = y - sy; if (Math.abs(d) > 25) Ld(d < 0); else Ld(y < 250); },
            draw(g) {
              api.bg("#e0f2fe", "#bae6fd");
              api.rrect(0, 150, 800, 26, 0, "#334155"); for (let x = 0; x < 800; x += 30) api.circle(x + ((Date.now() / 8) % 30), 163, 7, "#64748b");
              Q.forEach(i => { api.emoji(i.e, i.x, 118, 56); api.text(i.n, i.x, 80, 15, "#1e3a8a"); });
              const wg = g.createLinearGradient(0, 290, 0, 490); wg.addColorStop(0, "#38bdf8cc"); wg.addColorStop(1, "#0c4a6ecc");
              api.rrect(30, 230, 740, 260, 16, null, "#64748b", 6); g.fillStyle = wg; g.fillRect(33, 295, 734, 192);
              g.strokeStyle = "#e0f2fe"; g.lineWidth = 3; g.beginPath(); for (let x = 33; x < 767; x += 10) g.lineTo(x, 295 + Math.sin(x / 30 + Date.now() / 300) * 3); g.stroke();
              tank.forEach(t => api.emoji(t.e, t.x, t.y + (t.f ? Math.sin(t.ph) * 4 : 0), 44));
              api.text("⬆ FLOAT", 90, 205, 20, "#0369a1"); api.text("⬇ SINK", 710, 205, 20, "#7f1d1d");
            }
          };
        } },

        ocean: { time: 45, goal: 650, make(api, r) {
          const SEA = [["•", 6], ["🦐", 12], ["🐟", 18], ["🐠", 26], ["🐡", 34], ["🐙", 46], ["🦈", 64]];

          api.goal(["🐟 Eat creatures SMALLER than you, avoid BIGGER ones. Grow up the food chain!", "More predators are hunting…", "Shark waters! Can you become the top predator?"][r - 1]);
          const me = { x: 400, y: 250, s: 14, inv: 0, face: 1 }; let tx = 400, ty = 250, E = [], sp = 0, apex = false;
          const bub = [...Array(25)].map(() => [Math.random() * 800, Math.random() * 500, Math.random() * 3 + 1]);
          return {
            update(dt) {
              if (api.held("left")) tx = me.x - 80; if (api.held("right")) tx = me.x + 80; if (api.held("up")) ty = me.y - 80; if (api.held("down")) ty = me.y + 80;
              const dx = tx - me.x, dy = ty - me.y, d = Math.hypot(dx, dy), v = Math.max(120, 240 - me.s * 1.4);
              if (d > 4) { me.x += dx / d * Math.min(d, v * dt); me.y += dy / d * Math.min(d, v * dt); if (Math.abs(dx) > 3) me.face = dx > 0 ? 1 : -1; }
              me.x = Math.max(20, Math.min(780, me.x)); me.y = Math.max(20, Math.min(480, me.y)); me.inv -= dt;
              sp -= dt;
              if (sp <= 0) { sp = Math.max(.25, .6 - r * .08); const big = Math.random() < .22 + r * .07; let c = SEA.filter(t => big ? t[1] > me.s * 1.15 : t[1] < me.s * .95); if (!c.length) c = SEA; const t = api.pick(c), lf = Math.random() < .5; E.push({ e: t[0], s: t[1] * api.rand(.9, 1.1), x: lf ? -70 : 870, y: api.rand(50, 460), vx: (lf ? 1 : -1) * api.rand(50, 110) * (t[1] > 40 ? .8 : 1) }); }
              E.forEach(e => e.x += e.vx * dt); E = E.filter(e => e.x > -110 && e.x < 910);
              for (let i = E.length - 1; i >= 0; i--) {
                const e = E[i]; if (Math.hypot(e.x - me.x, e.y - me.y) > me.s + e.s * .55) continue;
                if (me.s > e.s * 1.1) { me.s = Math.min(80, Math.sqrt(me.s * me.s + e.s * e.s * .35)); api.add(Math.round(5 + e.s / 3), e.x, e.y); E.splice(i, 1); if (me.s >= 60 && !apex) { apex = true; api.add(50, me.x, me.y - 70, "🦈 TOP PREDATOR!"); banner("🦈 TOP PREDATOR!"); } }
                else if (e.s > me.s * 1.1 && me.inv <= 0) { api.cut(20, me.x, me.y - 40, "Eaten by a bigger fish!"); me.s = Math.max(14, me.s * .7); me.inv = 1.5; }
              }
            },
            move(x, y) { tx = x; ty = y; }, down(x, y) { tx = x; ty = y; },
            draw(g) {
              api.bg("#0891b2", "#082f49"); g.fillStyle = "#ffffff0d"; for (let i = 0; i < 5; i++) { g.beginPath(); g.moveTo(100 + i * 160, 0); g.lineTo(160 + i * 160, 0); g.lineTo(60 + i * 160, 500); g.lineTo(20 + i * 160, 500); g.fill(); }
              bub.forEach(b => { b[1] -= .6; if (b[1] < 0) b[1] = 500; g.strokeStyle = "#ffffff44"; g.beginPath(); g.arc(b[0], b[1], b[2], 0, 6.28); g.stroke(); });
              E.forEach(e => { if (e.e === "•") api.circle(e.x, e.y, e.s, "#86efac"); else api.emoji(e.e, e.x, e.y, e.s * 2.1, 0, e.vx > 0); if (e.s > me.s * 1.1) { g.strokeStyle = "#ef444488"; g.lineWidth = 3; g.beginPath(); g.arc(e.x, e.y, e.s + 6, 0, 6.28); g.stroke(); } });
              if (!(me.inv > 0 && Math.floor(me.inv * 10) % 2)) { g.strokeStyle = "#fde047"; g.lineWidth = 3; g.beginPath(); g.arc(me.x, me.y, me.s + 6, 0, 6.28); g.stroke(); api.emoji("🐠", me.x, me.y, me.s * 2.2, 0, me.face > 0); }
              api.rrect(14, 450, 330, 38, 12, "#0007"); api.text("Size", 46, 469, 16, "#fff"); SEA.slice(1).forEach((t, i) => { g.globalAlpha = me.s > t[1] * 1.1 ? 1 : .3; api.emoji(t[0], 96 + i * 44, 469, 26); }); g.globalAlpha = 1;
            }
          };
        } },

        trebuchet: { time: 60, goal: 450, make(api, r) {
          const O = { x: 110, y: 410 }, wind = r === 3 ? api.pick([-45, -25, 25, 45]) : 0, MAX = 5;
          api.goal(["🎃 Drag back to aim, let go to launch! Land the pumpkin in the cart.", "Smaller cart — check your angle!", "Wind is blowing " + (wind > 0 ? "→" : "←") + " — adjust your aim!"][r - 1]);
          let shots = 0, proj = null, drag = null, tgt;
          const newT = () => { tgt = { x: api.rand(r === 1 ? 430 : 380, 740), w: [100, 76, 56][r - 1] }; }; newT();
          const vel = () => { const dx = O.x - drag[0], dy = O.y - drag[1], len = Math.min(160, Math.hypot(dx, dy)); if (len < 15) return null; const a = Math.atan2(dy, dx), s = len * 3.3; return [Math.cos(a) * s, Math.sin(a) * s, a, len]; };
          function landed() { proj = null; shots++; if (shots >= MAX) api.later(700, () => api.end(0, "🎯 All 5 pumpkins launched!")); else newT(); }
          return {
            update(dt) {
              if (!proj) return; proj.vx += wind * dt; proj.vy += 300 * dt; proj.x += proj.vx * dt; proj.y += proj.vy * dt; proj.rot += dt * 8; proj.tr.push([proj.x, proj.y]);
              if (proj.y >= 438) { const d = Math.abs(proj.x - tgt.x); if (d <= tgt.w / 2) { const bull = d < 12; api.add(bull ? 30 : 20, proj.x, 370, bull ? "BULLSEYE!" : "In the cart!"); api.pop(proj.x, 430, "#f97316", 22); } else api.miss(d < tgt.w / 2 + 45 ? "So close!" : "Missed!", proj.x, 390); landed(); }
              else if (proj && (proj.x > 860 || proj.x < -60)) { api.miss("Out of range!", 400, 300); landed(); }
            },
            down(x, y) { if (!proj && shots < MAX) drag = [x, y]; }, move(x, y) { if (drag) drag = [x, y]; },
            up() { if (!drag) return; const v = vel(); drag = null; if (!v) return; proj = { x: O.x, y: O.y, vx: v[0], vy: v[1], rot: 0, tr: [] }; api.sfx.whoosh(); },
            timeMsg: () => "⏱ Time! You launched " + shots + " pumpkins.",
            draw(g) {
              api.bg("#93c5fd", "#dbeafe"); api.rrect(-10, 440, 820, 80, 0, "#65a30d"); api.emoji("🏰", 760, 380, 70);
              g.strokeStyle = "#78350f"; g.lineWidth = 8; g.beginPath(); g.moveTo(80, 440); g.lineTo(110, 380); g.lineTo(140, 440); g.stroke();
              const v = drag && vel(); g.save(); g.translate(110, 385); g.rotate(v ? v[2] + Math.PI : -0.6); api.rrect(-8, -4, 80, 8, 3, "#92400e"); g.restore();
              api.rrect(tgt.x - tgt.w / 2, 420, tgt.w, 22, 6, "#a16207", "#713f12", 3); api.circle(tgt.x - tgt.w / 2 + 10, 444, 8, "#422006"); api.circle(tgt.x + tgt.w / 2 - 10, 444, 8, "#422006"); api.circle(tgt.x, 418, 4, "#ef4444");
              if (v) { const deg = Math.round(-v[2] * 180 / Math.PI); api.rrect(150, 300, 180, 56, 12, "#0007"); api.text("Angle " + deg + "°", 240, 318, 20, "#fde047"); api.text("Power " + Math.round(v[3] / 1.6) + "%", 240, 342, 18, "#fff"); const s = { x: O.x, y: O.y, vx: v[0], vy: v[1] }; for (let i = 0; i < 12; i++) { s.vx += wind * .03; s.vy += 300 * .03; s.x += s.vx * .03; s.y += s.vy * .03; api.circle(s.x, s.y, 3, "#fde047"); } }
              if (proj) { g.strokeStyle = "#f9731655"; g.lineWidth = 3; g.beginPath(); proj.tr.forEach((t, i) => i ? g.lineTo(t[0], t[1]) : g.moveTo(t[0], t[1])); g.stroke(); api.emoji("🎃", proj.x, proj.y, 30, proj.rot); } else if (shots < MAX) api.emoji("🎃", O.x, O.y - 30, 26);
              api.text("Pumpkins: " + "🎃".repeat(MAX - shots), 20, 30, 20, "#1e3a8a", "left");
              if (wind) api.text("Wind " + (wind > 0 ? "→→" : "←←"), 690, 30, 20, "#1e3a8a");
            }
          };
        } },

        monsoon: { time: 45, goal: 550, make(api, r) {
          const nF = r === 1 ? 2 : 3; let tank = r === 3 ? 75 : 40, t = 0, acc = 0, ovf = 0, drops = [];
          const F = [...Array(nF)].map(() => ({ m: 50, open: false }));
          api.goal(["🌧️ Tap a gate 🚪 to open/close it. Keep the paddy fields <b style='color:#4ade80'>GREEN</b> — and don’t let the tank overflow!", "Three fields to manage now!", "☀️ Dry season — very little rain. Save every drop!"][r - 1]);
          const fx = i => 400 + i * 135 + (nF === 2 ? 60 : 0);
          return {
            update(dt) {
              t += dt; const rain = Math.max(0, (r === 3 ? .18 : 1) * (Math.sin(t * .8) + .55 + (Math.sin(t * 2.3) > .9 ? 1.2 : 0)));
              tank += rain * 15 * dt - .5 * dt;
              F.forEach(f => { if (f.open && tank > 0) { const fl = Math.min(tank, 11 * dt); tank -= fl; f.m += fl * 2.3; } f.m -= (r === 3 ? 4.5 : 4) * dt; f.m = Math.max(0, Math.min(100, f.m)); });
              if (tank > 100) { tank = 90; if (ovf <= 0) { api.cut(15, 160, 140, "Overflow! The dam is damaged"); ovf = 2; } } ovf -= dt; tank = Math.max(0, tank);
              F.forEach((f, i) => { if (f.m >= 40 && f.m <= 80) { acc += dt * 2; if (Math.random() < dt * .4) api.note("+🌾", fx(i), 280, "#bbf7d0"); } });
              if (acc >= 1) { api.addQuiet(Math.floor(acc)); acc -= Math.floor(acc); }
              for (let i = 0; i < rain * 3; i++) drops.push([api.rand(20, 780), api.rand(40, 80)]); drops.forEach(d => d[1] += 500 * dt); drops = drops.filter(d => d[1] < 470).slice(-300);
            },
            down(x, y) { F.forEach((f, i) => { if (Math.abs(x - fx(i)) < 62 && y > 190 && y < 460) { f.open = !f.open; api.sfx.tap(); } }); },
            draw(g) {
              const dark = r === 3 ? .1 : .5; api.bg(r === 3 ? "#fcd34d" : "#64748b", r === 3 ? "#fde68a" : "#cbd5e1");
              if (r === 3) api.circle(700, 60, 40, "#fbbf24");
              for (let i = 0; i < 6; i++) { g.globalAlpha = dark + .3; api.emoji("☁️", 70 + i * 135, 50, 70); } g.globalAlpha = 1;
              g.strokeStyle = "#1d4ed8aa"; g.lineWidth = 2; drops.forEach(d => { g.beginPath(); g.moveTo(d[0], d[1]); g.lineTo(d[0] - 2, d[1] + 10); g.stroke(); });
              api.rrect(-10, 440, 820, 80, 0, "#a16207");
              api.rrect(40, 160, 220, 280, 12, "#78350f"); api.rrect(52, 172, 196, 256, 8, "#e5e7eb");
              const h = 256 * tank / 100; g.fillStyle = tank > 90 ? "#ef4444" : "#2563eb"; g.fillRect(52, 428 - h, 196, h); api.text("Tank " + Math.round(tank) + "%", 150, 145, 20, "#1e293b");
              g.fillStyle = "#3b82f6"; g.fillRect(260, 404, fx(nF - 1) - 200, 12);
              F.forEach((f, i) => {
                const x = fx(i), c = f.m < 40 ? "#a16207" : f.m > 80 ? "#2563eb" : "#16a34a";
                api.rrect(x - 58, 300, 116, 96, 10, c, "#422006", 3);
                api.emoji(f.m < 40 ? "🥀" : f.m > 80 ? "🌊" : "🌾", x, 345, 40);
                api.rrect(x - 50, 278, 100, 10, 5, "#0004"); api.rrect(x - 50, 278, f.m, 10, 5, "#fff");
                api.rrect(x - 26, 206, 52, 58, 8, f.open ? "#22c55e" : "#7f1d1d", "#fff", 3); api.text(f.open ? "OPEN" : "SHUT", x, 235, 14, "#fff");
              });
            }
          };
        } },

        planets: { time: 45, goal: 600, buttons: [{ k: "left", l: "◀" }, { k: "right", l: "▶" }], make(api, r) {
          const PLANETS = [["Mercury", "#a8a29e", 14], ["Venus", "#fcd34d", 19], ["Earth", "#3b82f6", 20], ["Mars", "#ef4444", 16], ["Jupiter", "#f59e0b", 32], ["Saturn", "#fde68a", 28], ["Uranus", "#67e8f9", 24], ["Neptune", "#6366f1", 23]];

          const N = r === 1 ? 4 : 8; let need = 0, bx = 400, F = [], sp = 0, fin = false;
          api.goal(["🪐 Catch the planets in order from the Sun: Mercury → Venus → Earth → Mars", "🪐 Catch ALL 8 planets in order from the Sun!", "🪐 All 8 in order — dodge the asteroids ☄️!"][r - 1]);
          const stars = [...Array(60)].map(() => [Math.random() * 800, Math.random() * 500]);
          return {
            update(dt) {
              if (api.held("left")) bx -= 430 * dt; if (api.held("right")) bx += 430 * dt; bx = Math.max(60, Math.min(740, bx));
              sp -= dt;
              if (sp <= 0 && !fin) { sp = Math.max(.45, .85 - r * .1); if (r === 3 && Math.random() < .25) F.push({ ast: true, x: api.rand(40, 760), y: -30, vy: api.rand(170, 230) }); else F.push({ i: Math.random() < .4 ? need : api.ri(0, 7), x: api.rand(40, 760), y: -30, vy: api.rand(110, 150) + r * 20 }); }
              F.forEach(f => f.y += f.vy * dt);
              for (let k = F.length - 1; k >= 0; k--) {
                const f = F[k];
                if (!fin && f.y > 430 && f.y < 470 && Math.abs(f.x - bx) < 70) {
                  F.splice(k, 1);
                  if (f.ast) api.cut(8, f.x, 380, "Asteroid!");
                  else if (f.i === need) { api.add(10, f.x, 380, PLANETS[f.i][0] + " ✓"); api.pop(f.x, 440, PLANETS[f.i][1], 14); need++; if (need >= N) { fin = true; api.later(500, () => api.end(40, "☀️ Solar system complete! +40")); } }
                  else api.cut(8, f.x, 380, "Next is " + PLANETS[need][0]);
                } else if (f.y > 540) F.splice(k, 1);
              }
            },
            move(x) { bx = x; }, down(x) { bx = x; },
            draw(g) {
              api.bg("#020617", "#1e1b4b"); stars.forEach(s => api.circle(s[0], s[1], 1, "#fff"));
              const sg = g.createRadialGradient(0, 0, 10, 0, 0, 160); sg.addColorStop(0, "#fde047"); sg.addColorStop(.4, "#f97316aa"); sg.addColorStop(1, "#f9731600"); g.fillStyle = sg; g.fillRect(0, 0, 200, 200);
              F.forEach(f => { if (f.ast) { api.emoji("☄️", f.x, f.y, 40); return; } const P2 = PLANETS[f.i]; api.circle(f.x, f.y, P2[2], P2[1]); if (P2[0] === "Saturn") { g.strokeStyle = "#fef3c7"; g.lineWidth = 3; g.beginPath(); g.ellipse(f.x, f.y, P2[2] * 1.7, P2[2] * .5, -.3, 0, 6.28); g.stroke(); } api.text(P2[0], f.x, f.y + P2[2] + 14, 14, "#e5e7eb"); });
              g.fillStyle = "#a78bfa"; g.beginPath(); g.ellipse(bx, 455, 70, 18, 0, 0, 6.28); g.fill(); api.emoji("🛸", bx, 438, 44);
              for (let i = 0; i < N; i++) { const P2 = PLANETS[i], x = 400 - (N - 1) * 42 + i * 84; api.circle(x, 470 - 430, 13, i < need ? P2[1] : "#334155"); api.text(P2[0].slice(0, 3), x, 64, 11, i === need ? "#fde047" : "#cbd5e1"); }
            }
          };
        } },

        morse: { time: 50, goal: 550, buttons: [{ k: "space", l: "📡 HOLD = DASH · TAP = DOT" }], make(api, r) {
          const MORSE = { A: ".-", B: "-...", C: "-.-.", D: "-..", E: ".", F: "..-.", G: "--.", H: "....", I: "..", J: ".---", K: "-.-", L: ".-..", M: "--", N: "-.", O: "---", P: ".--.", Q: "--.-", R: ".-.", S: "...", T: "-", U: "..-", V: "...-", W: ".--", X: "-..-", Y: "-.--", Z: "--.." };

          const W = [["SOS", "HI", "TEA", "GO"], ["SRI", "CODE", "SHIP", "STAR"], ["HELLO", "MORSE", "LANKA", "RADIO"]][r - 1];
          let wi = 0, li = 0, si = 0, pT = null, lamp = 0;
          api.goal("📡 Quick tap = DOT ● · Hold down = DASH ▬ · Send every letter!");
          const word = () => W[wi % W.length];
          const start = () => { if (pT !== null) return; pT = performance.now(); api.sfx.hold(true, 650); lamp = 1; };
          function stop() {
            if (pT === null) return; const d = (performance.now() - pT) / 1000; pT = null; api.sfx.hold(false);
            const sym = d < .22 ? "." : "-", code = MORSE[word()[li]];
            if (sym === code[si]) { si++; api.sfx.tap(); if (si >= code.length) { si = 0; api.add(10, 400, 160, word()[li] + " ✓"); li++; if (li >= word().length) { api.add(20, 400, 110, word() + " SENT!"); api.pop(400, 120, "#fde047", 24); li = 0; wi++; } } }
            else { api.cut(5, 400, 200, sym === "." ? "That was a DOT — hold longer!" : "That was a DASH — tap quicker!"); si = 0; }
          }
          return {
            press(k) { if (k === "space" || k === "up") start(); }, release(k) { if (k === "space" || k === "up") stop(); },
            down() { start(); }, up() { stop(); },
            update(dt) { if (pT === null) lamp = Math.max(0, lamp - dt * 4); },
            draw(g) {
              api.bg("#451a03", "#78350f"); g.fillStyle = "#ffffff08"; for (let y = 0; y < 500; y += 22) g.fillRect(0, y, 800, 2);
              const w = word(), lw = 70, sx = 400 - (w.length - 1) * lw / 2;
              for (let i = 0; i < w.length; i++) { api.rrect(sx + i * lw - 30, 30, 60, 70, 10, i < li ? "#16a34a" : i === li ? "#fde68a" : "#fef3c7", "#78350f", 3); api.text(w[i], sx + i * lw, 66, 40, "#1c1917"); api.text(MORSE[w[i]].replace(/\./g, "●").replace(/-/g, "▬"), sx + i * lw, 116, 15, i === li ? "#fde047" : "#fcd34d99"); }
              const code = MORSE[w[li]], cw = 62, cx = 400 - (code.length - 1) * cw / 2;
              for (let i = 0; i < code.length; i++) { const c = i < si ? "#4ade80" : "#fff7ed"; if (code[i] === ".") api.circle(cx + i * cw, 200, 16, c); else api.rrect(cx + i * cw - 26, 188, 52, 24, 12, c); }
              const gl = g.createRadialGradient(660, 330, 5, 660, 330, 90); gl.addColorStop(0, "rgba(253,224,71," + lamp + ")"); gl.addColorStop(1, "rgba(253,224,71,0)"); g.fillStyle = gl; g.fillRect(560, 230, 200, 200);
              api.circle(660, 330, 26, lamp > .1 ? "#fde047" : "#57534e"); api.text("LAMP", 660, 375, 14, "#fde68a");
              api.rrect(230, 400, 300, 40, 10, "#1c1917"); g.save(); g.translate(260, 395); g.rotate(pT !== null ? .08 : 0); api.rrect(0, -14, 230, 16, 6, "#d97706", "#78350f", 2); api.circle(230, -8, 18, "#1c1917"); g.restore();
              api.text(pT !== null ? "▬ holding…" : "tap or hold", 380, 470, 18, "#fde68a");
            }
          };
        } },

        lever: { time: 75, goal: 450, make(api, r) {
          const U = 62, CX = 400, AY = 300;
          const PZ = r === 1 ? [{ rock: [60, -2], f: 0, mv: [{ e: "🧒", m: 30, x: 1 }] }, { rock: [90, -1], f: 0, mv: [{ e: "🧒", m: 30, x: 1 }] }, { rock: [75, -2], f: 0, mv: [{ e: "🧒", m: 30, x: 2 }] }]
            : r === 2 ? [{ rock: [120, -5], f: 0, fd: true, mv: [{ e: "🧒", m: 30, x: 5, fixed: true }] }, { rock: [90, -5], f: 0, fd: true, mv: [{ e: "🧒", m: 30, x: 5, fixed: true }] }, { rock: [270, -5], f: 0, fd: true, mv: [{ e: "🧒", m: 30, x: 5, fixed: true }] }]
            : [{ rock: [45, -4], f: 0, mv: [{ e: "🧒", m: 30, x: 1 }, { e: "🐕", m: 15, x: .5 }] }, { rock: [60, -3], f: 0, mv: [{ e: "🧒", m: 30, x: 1 }, { e: "🐕", m: 15, x: .5 }] }, { rock: [75, -3], f: 0, mv: [{ e: "🧒", m: 30, x: 2 }, { e: "🐕", m: 15, x: 1 }] }];
          api.goal(["⚖️ Drag the child 🧒 along the plank to <b>balance</b> the rock!", "⚖️ The child can’t move — drag the <b>pivot ▲</b> to balance it!", "⚖️ Two helpers! Drag the child and the dog to balance."][r - 1]);
          let pi = 0, Z, drag = null, ang = 0, hold = 0, wait = 0;
          const load = () => { Z = JSON.parse(JSON.stringify(PZ[pi])); hold = 0; }; load();
          const torque = () => Z.rock[0] * (Z.rock[1] - Z.f) + Z.mv.reduce((s, o) => s + o.m * (o.x - Z.f), 0);
          const snap = v => Math.round(v * 2) / 2;
          return {
            update(dt) {
              const T = torque(); ang += (Math.max(-.28, Math.min(.28, T * .0012)) - ang) * Math.min(1, dt * 6);
              if (wait > 0) { wait -= dt; if (wait <= 0) { pi++; if (pi >= PZ.length) api.end(30, "⚖️ All 3 balanced! You think like Archimedes. +30"); else load(); } return; }
              if (Math.abs(T) < 1e-6 && !drag) { hold += dt; if (hold > .7) { api.add(30 + Math.round(api.timeLeft / 3), CX, 150, "BALANCED!"); api.pop(CX + Z.f * U, AY, "#fde047", 26); wait = 1; } } else hold = 0;
            },
            down(x, y) {
              const u = (x - CX) / U; let best = null, bd = .9;
              Z.mv.forEach(o => { if (!o.fixed && Math.abs(o.x - u) < bd && y < AY + 20) { bd = Math.abs(o.x - u); best = o; } });
              if (Z.fd && Math.abs(Z.f - u) < 1 && y > AY - 30) best = "f";
              drag = best;
            },
            move(x) { if (!drag) return; const u = snap((x - CX) / U); if (drag === "f") Z.f = Math.max(-4.5, Math.min(4.5, u)); else drag.x = Math.max(-5, Math.min(5, u)); },
            up() { if (drag) api.sfx.tap(); drag = null; },
            draw(g) {
              api.bg("#fef3c7", "#fde68a"); api.rrect(-10, 360, 820, 160, 0, "#a3a3a3"); api.emoji("🏛️", 700, 120, 80);
              const fx = CX + Z.f * U; g.fillStyle = "#57534e"; g.beginPath(); g.moveTo(fx, AY); g.lineTo(fx - 34, 362); g.lineTo(fx + 34, 362); g.closePath(); g.fill(); if (Z.fd) api.text("▲ drag me", fx, 385, 14, "#1c1917");
              g.save(); g.translate(fx, AY); g.rotate(ang);
              api.rrect((-5 - Z.f) * U - 20, -14, 10 * U + 40, 14, 4, "#a16207", "#713f12", 2);
              for (let u = -5; u <= 5; u++) { const px = (u - Z.f) * U; g.fillStyle = "#713f12"; g.fillRect(px - 1, -14, 2, 14); api.text(Math.abs(u - Z.f) + "m", px, 10, 12, "#422006"); }
              const rx = (Z.rock[1] - Z.f) * U; api.emoji("🪨", rx, -46, 64); api.text(Z.rock[0] + " kg", rx, -88, 18, "#1c1917", "center", "#fff");
              Z.mv.forEach(o => { const ox = (o.x - Z.f) * U; api.emoji(o.e, ox, -38, 50); api.text(o.m + " kg", ox, -76, 16, o.fixed ? "#6b7280" : "#1d4ed8", "center", "#fff"); });
              g.restore();
              const T = torque(), Lt = Math.abs(Z.rock[0] * (Z.rock[1] - Z.f)) * (Z.rock[1] < Z.f ? 1 : 0) + Z.mv.reduce((s, o) => s + (o.x < Z.f ? o.m * (Z.f - o.x) : 0), 0), Rt = Lt + T;
              api.rrect(20, 16, 330, 70, 14, "#fff", "#a16207", 2); api.text("Turning force (kg × m)", 185, 34, 15, "#713f12");
              api.text("⟲ " + Lt, 100, 62, 26, "#b91c1c"); api.text(Math.abs(T) < 1e-6 ? "=" : T < 0 ? ">" : "<", 185, 62, 28, "#1c1917"); api.text(Rt + " ⟳", 270, 62, 26, "#1d4ed8");
              api.text("Puzzle " + Math.min(pi + 1, 3) + " / 3", 700, 30, 18, "#713f12");
              if (hold > 0) api.text("Hold it… ✓", CX, 190, 26, "#16a34a");
            }
          };
        } },

        pizza: { time: 50, goal: 550, buttons: [{ k: "space", l: "🛎 SERVE" }], make(api, r) {
          const C = { x: 270, y: 265, R: 175 }; let n, num, den, sel, pat, patMax, cust;
          api.goal(["🍕 Tap slices to add toppings, then 🛎 SERVE the fraction the customer asks for!", "Careful — the pizza has MORE slices than the order’s bottom number!", "12-slice pizzas! Find the equivalent fraction fast."][r - 1]);
          function order() {
            if (r === 1) { den = api.pick([2, 3, 4, 6, 8]); n = den; } else if (r === 2) { const o = api.pick([[2, 8], [4, 8], [2, 6], [3, 6], [2, 4]]); den = o[0]; n = o[1]; } else { den = api.pick([2, 3, 4, 6]); n = 12; }
            num = api.ri(1, den - 1); sel = new Set(); patMax = [10, 10, 9][r - 1]; pat = patMax; cust = api.pick(["👩", "👨", "👧", "👦", "👵", "👴"]);
          }
          order();
          function serve() { if (sel.size * den === num * n) { api.add(15 + Math.round(pat * 2), 630, 170, "Yum! " + num + "/" + den); api.pop(C.x, C.y, "#fde047", 22); order(); } else api.cut(10, 630, 170, "That’s " + sel.size + "/" + n + ", not " + num + "/" + den); }
          return {
            update(dt) { pat -= dt; if (pat <= 0) { api.cut(5, 630, 170, "Customer left 😢"); order(); } },
            press(k) { if (k === "space") serve(); },
            down(x, y) {
              if (x > 540 && y > 360) return serve();
              const dx = x - C.x, dy = y - C.y; if (Math.hypot(dx, dy) > C.R) return;
              let a = Math.atan2(dy, dx) + Math.PI / 2; if (a < 0) a += Math.PI * 2; const i = Math.floor(a / (Math.PI * 2 / n)) % n;
              if (sel.has(i)) sel.delete(i); else sel.add(i); api.sfx.tap();
            },
            draw(g) {
              api.bg("#fef2f2", "#fecaca"); g.fillStyle = "#fca5a522"; for (let x = 0; x < 800; x += 40) for (let y = 0; y < 500; y += 40) if ((x + y) / 40 % 2 === 0) g.fillRect(x, y, 40, 40);
              api.circle(C.x, C.y, C.R + 12, "#d97706"); api.circle(C.x, C.y, C.R, "#fde68a");
              const st = Math.PI * 2 / n;
              for (let i = 0; i < n; i++) {
                const a0 = -Math.PI / 2 + i * st;
                if (sel.has(i)) { g.fillStyle = "#ef4444"; g.beginPath(); g.moveTo(C.x, C.y); g.arc(C.x, C.y, C.R, a0, a0 + st); g.closePath(); g.fill(); const am = a0 + st / 2; [.4, .7].forEach(k => api.circle(C.x + Math.cos(am) * C.R * k, C.y + Math.sin(am) * C.R * k, 12, "#991b1b")); }
                g.strokeStyle = "#92400e"; g.lineWidth = 3; g.beginPath(); g.moveTo(C.x, C.y); g.lineTo(C.x + Math.cos(a0) * C.R, C.y + Math.sin(a0) * C.R); g.stroke();
              }
              api.rrect(500, 40, 270, 280, 20, "#fff", "#1e1b4b", 3); api.emoji(cust, 560, 110, 70);
              api.text(String(num), 690, 85, 46, "#1e1b4b"); g.fillStyle = "#1e1b4b"; g.fillRect(660, 112, 60, 5); api.text(String(den), 690, 142, 46, "#1e1b4b");
              api.text("of a pizza, please!", 635, 200, 18, "#475569");
              api.rrect(530, 240, 210, 18, 9, "#e5e7eb"); api.rrect(530, 240, 210 * Math.max(0, pat) / patMax, 18, 9, pat < 3 ? "#ef4444" : "#22c55e"); api.text("patience", 635, 280, 14, "#6b7280");
              api.text("Selected: " + sel.size + " / " + n, 635, 300, 18, "#1e1b4b");
              api.rrect(560, 380, 200, 90, 20, "#facc15", "#a16207", 4); api.emoji("🛎️", 610, 425, 46); api.text("SERVE", 695, 425, 26, "#422006");
            }
          };
        } },

        ice: { time: 50, goal: 450, buttons: [{ k: "left", l: "◀" }, { k: "up", l: "▲" }, { k: "down", l: "▼" }, { k: "right", l: "▶" }], make(api, r) {
          const RY = i => 42 + i * 83;
          api.goal(["🧊 Hop across the moving ice to reach Elephant Island 🏝️! Don’t fall in!", "Faster ice — time your jumps!", "Smaller floes and strong currents!"][r - 1]);
          const lanes = [1, 2, 3, 4].map(i => { const dir = i % 2 ? 1 : -1, spd = api.rand(40, 70) + r * 18, cnt = [3, 3, 2][r - 1], w = [200, 170, 150][r - 1], fl = []; for (let k = 0; k < cnt; k++) fl.push({ x: k * (1000 / cnt) + api.rand(0, 60), w: w + api.rand(-20, 30) }); return { row: i, dir, spd, fl }; });
          let px = 400, row = 5, made = 0, dead = 0;
          const reset = () => { px = 400; row = 5; };
          const on = () => { const ln = lanes[row - 1]; return ln.fl.some(f => { const x = ((f.x % 1000) + 1000) % 1000 - 100; return px > x + 8 && px < x + f.w - 8; }); };
          function check() { if (row >= 1 && row <= 4 && !on()) { dead = .5; api.cut(5, px, RY(row) - 30, "Splash! 🥶"); api.pop(px, RY(row), "#7dd3fc", 18); reset(); } }
          function hop(dx, dy) {
            if (dead > 0) return; row = Math.max(0, Math.min(5, row + dy)); px = Math.max(40, Math.min(760, px + dx * 80)); api.sfx.tap();
            if (row === 0) { made++; api.add(30, px, 60, "Elephant Island! 🏝️"); api.pop(px, 40, "#4ade80", 20); reset(); return; }
            check();
          }
          return {
            update(dt) {
              dead -= dt; lanes.forEach(l => l.fl.forEach(f => f.x += l.dir * l.spd * dt));
              if (row >= 1 && row <= 4) { const l = lanes[row - 1]; px += l.dir * l.spd * dt; if (px < 10 || px > 790) { api.cut(5, 400, RY(row) - 30, "Swept away!"); reset(); } else check(); }
            },
            press(k) { if (k === "up") hop(0, -1); if (k === "down") hop(0, 1); if (k === "left") hop(-1, 0); if (k === "right") hop(1, 0); },
            down(x, y) { const dx = x - px, dy = y - RY(row); if (Math.abs(dy) > Math.abs(dx)) hop(0, dy < 0 ? -1 : 1); else hop(dx < 0 ? -1 : 1, 0); },
            draw(g) {
              api.bg("#0c4a6e", "#082f49");
              api.rrect(0, 0, 800, 82, 0, "#65a30d"); api.emoji("🏝️", 120, 42, 50); api.emoji("🏝️", 680, 42, 50); api.text("ELEPHANT ISLAND", 400, 42, 26, "#fff", "center", "#14532d");
              g.strokeStyle = "#ffffff18"; for (let y = 90; y < 410; y += 20) { g.beginPath(); for (let x = 0; x <= 800; x += 20) g.lineTo(x, y + Math.sin(x / 40 + Date.now() / 500 + y) * 3); g.stroke(); }
              lanes.forEach(l => l.fl.forEach(f => { const x = ((f.x % 1000) + 1000) % 1000 - 100; api.rrect(x, RY(l.row) - 30, f.w, 60, 22, "#f0f9ff", "#bae6fd", 3); api.rrect(x + 10, RY(l.row) - 24, f.w - 20, 12, 6, "#ffffffcc"); }));
              api.rrect(0, 418, 800, 82, 0, "#e0f2fe"); api.emoji("⛵", 90, 455, 46); api.text("Shackleton’s camp", 230, 458, 18, "#0c4a6e");
              if (dead <= 0) api.emoji('🧑', px, RY(row), 46);
              api.rrect(600, 430, 184, 50, 14, "#0c4a6e"); api.text("Crossings: " + made, 692, 455, 20, "#fff");
            }
          };
        } },

        bee: { time: 40, goal: 550, make(api, r) {
          const SP = r === 1 ? ["🌸", "🌼"] : ["🌸", "🌼", "🌺"];
          api.goal(["🐝 Fly to a flower to collect pollen, then visit ANOTHER flower of the SAME kind to pollinate it!", "A spider web 🕸️ is drifting around — avoid it!", "Two hungry spiders! Pollinate as many as you can."][r - 1]);
          const bee = { x: 400, y: 260, face: 1 }; let tx = 400, ty = 260, carry = null, lastF = null, F = [], S = [], stun = 0;
          const addF = () => { let x, y, ok, k = 0; do { x = api.rand(60, 740); y = api.rand(110, 460); ok = F.every(f => Math.hypot(f.x - x, f.y - y) > 90); k++; } while (!ok && k < 30); F.push({ x, y, e: api.pick(SP), fruit: 0 }); };
          for (let i = 0; i < 7; i++) addF();
          for (let i = 0; i < r - 1; i++) S.push({ x: api.rand(100, 700), y: api.rand(120, 420), vx: api.pick([-1, 1]) * api.rand(60, 90), vy: api.pick([-1, 1]) * api.rand(50, 80) });
          return {
            update(dt) {
              if (api.held("left")) tx = bee.x - 80; if (api.held("right")) tx = bee.x + 80; if (api.held("up")) ty = bee.y - 80; if (api.held("down")) ty = bee.y + 80;
              if (stun > 0) stun -= dt; else { const dx = tx - bee.x, dy = ty - bee.y, d = Math.hypot(dx, dy); if (d > 3) { bee.x += dx / d * Math.min(d, 280 * dt); bee.y += dy / d * Math.min(d, 280 * dt); if (Math.abs(dx) > 3) bee.face = dx > 0 ? 1 : -1; } }
              S.forEach(s => { s.x += s.vx * dt; s.y += s.vy * dt; if (s.x < 60 || s.x > 740) s.vx *= -1; if (s.y < 100 || s.y > 460) s.vy *= -1; if (stun <= 0 && Math.hypot(s.x - bee.x, s.y - bee.y) < 44) { stun = 1.2; api.cut(10, bee.x, bee.y - 40, "Stuck in a web!"); } });
              for (let i = F.length - 1; i >= 0; i--) {
                const f = F[i];
                if (f.fruit > 0) { f.fruit -= dt; if (f.fruit <= 0) { F.splice(i, 1); addF(); } continue; }
                if (f === lastF || Math.hypot(f.x - bee.x, f.y - bee.y) > 36) continue;
                if (carry && carry === f.e) { api.add(15, f.x, f.y - 40, "Pollinated!"); api.pop(f.x, f.y, "#fde047", 16); f.fruit = 2.2; carry = null; lastF = null; continue; }
                if (carry && carry !== f.e) api.cut(5, f.x, f.y - 40, "Different flower kind!"); else api.note("+ pollen", f.x, f.y - 40, "#fde68a");
                carry = f.e; lastF = f; api.sfx.tap();
              }
            },
            move(x, y) { tx = x; ty = y; }, down(x, y) { tx = x; ty = y; },
            draw(g) {
              api.bg("#bbf7d0", "#4ade80"); g.fillStyle = "#16a34a33"; for (let x = 0; x < 800; x += 24) { g.beginPath(); g.moveTo(x, 500); g.lineTo(x + 6, 470); g.lineTo(x + 12, 500); g.fill(); }
              F.forEach(f => api.emoji(f.fruit > 0 ? "🍓" : f.e, f.x, f.y, f.fruit > 0 ? 40 : 52));
              S.forEach(s => { api.emoji("🕸️", s.x, s.y, 60); api.emoji("🕷️", s.x, s.y, 26); });
              g.save(); if (stun > 0) g.globalAlpha = .5; api.emoji("🐝", bee.x, bee.y + Math.sin(Date.now() / 90) * 3, 46, 0, bee.face > 0); g.restore();
              if (carry) { api.rrect(14, 14, 190, 44, 12, "#0006"); api.text("Carrying pollen:", 92, 36, 16, "#fff"); api.emoji(carry, 180, 36, 30); }
            }
          };
        } },

        memory: { time: 60, goal: 600, make(api, r) {
          const INVENTORS = [["Bell", "📞", "Telephone"], ["Edison", "💡", "Light bulb"], ["Wright", "✈️", "Aeroplane"], ["Watt", "⚙️", "Steam engine"], ["Benz", "🚗", "Petrol car"], ["Marconi", "📻", "Radio"], ["Gutenberg", "📖", "Printing press"], ["Berners-Lee", "🌐", "World Wide Web"], ["Baird", "📺", "Television"], ["Fleming", "💊", "Penicillin"], ["Morse", "📡", "Morse code"], ["Newton", "🍎", "Laws of motion"]];

          const pairs = [6, 8, 10][r - 1], cols = [4, 4, 5][r - 1], rows = pairs * 2 / cols;
          api.goal("🧠 Flip two cards. Match each <b>inventor</b> with their <b>invention</b>!");
          const sel = api.shuffle(INVENTORS).slice(0, pairs);
          const C = api.shuffle(sel.flatMap((p, i) => [{ i, who: true, p }, { i, who: false, p }])).map(c => Object.assign(c, { open: false, done: false, flip: 0 }));
          const gap = 10, cw = Math.min(150, (760 - (cols - 1) * gap) / cols), ch = Math.min(100, (410 - (rows - 1) * gap) / rows), ox = 400 - (cols * cw + (cols - 1) * gap) / 2, oy = 70;
          let open = [], lock = 0, matched = 0;
          const pos = k => [ox + (k % cols) * (cw + gap), oy + Math.floor(k / cols) * (ch + gap)];
          return {
            update(dt) { C.forEach(c => { c.flip += (((c.open || c.done) ? 1 : 0) - c.flip) * Math.min(1, dt * 12); }); if (lock > 0) { lock -= dt; if (lock <= 0) { open.forEach(c => c.open = false); open = []; } } },
            down(x, y) {
              if (lock > 0) return; const k = C.findIndex((c, i) => { const [cx, cy] = pos(i); return x > cx && x < cx + cw && y > cy && y < cy + ch; }); if (k < 0) return;
              const c = C[k]; if (c.open || c.done) return; c.open = true; open.push(c); api.sfx.tap();
              if (open.length === 2) {
                const [a, b] = open;
                if (a.i === b.i) { a.done = b.done = true; open = []; matched++; const [cx, cy] = pos(k); api.add(20, cx + cw / 2, cy, a.p[0] + " → " + a.p[2]); api.pop(cx + cw / 2, cy + ch / 2, "#4ade80", 14); if (matched === pairs) { const b2 = Math.round(api.timeLeft * 2); api.later(600, () => api.end(b2, "🧠 All matched! Time bonus +" + b2)); } }
                else lock = .8;
              }
            },
            timeMsg: () => "⏱ Time! You matched " + matched + " of " + pairs + " pairs.",
            draw(g) {
              api.bg("#312e81", "#1e1b4b");
              C.forEach((c, i) => {
                const [x, y] = pos(i), s = Math.abs(c.flip * 2 - 1), front = c.flip > .5;
                g.save(); g.translate(x + cw / 2, y + ch / 2); g.scale(Math.max(.02, s), 1);
                if (!front) { api.rrect(-cw / 2, -ch / 2, cw, ch, 12, "#7c3aed", "#c4b5fd", 3); api.text("?", 0, 2, 40, "#ede9fe"); }
                else { api.rrect(-cw / 2, -ch / 2, cw, ch, 12, c.done ? "#dcfce7" : "#fff", c.done ? "#16a34a" : "#a78bfa", 3); if (c.who) { api.emoji("🧑‍🔬", 0, -ch * .15, ch * .38); api.text(c.p[0], 0, ch * .3, Math.min(20, cw / 6), "#1e1b4b"); } else { api.emoji(c.p[1], 0, -ch * .15, ch * .38); api.text(c.p[2], 0, ch * .3, Math.min(16, cw / 8), "#1e1b4b"); } }
                g.restore();
              });
              api.text("Pairs: " + matched + " / " + pairs, 400, 40, 22, "#e0e7ff");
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
        sfx.hold(false);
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
