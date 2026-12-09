{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#F3F6F2">

    <title>@hasSection('title')@yield('title') | Selaras @else{{ $title ?? 'Selaras' }}@endif</title>

    {{-- Terapkan tema sebelum CSS dimuat untuk mencegah flash --}}
    <script>
        (function() {
            try {
                var theme = localStorage.getItem('mc-theme') || 'system';
                var isDark = theme === 'dark' ||
                    (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* =====================================================
           1. DESIGN TOKENS - LIGHT MODE
        ===================================================== */
        :root {
            color-scheme: light;

            --mc-bg: #F3F6F2;
            --mc-surface: #FFFFFF;
            --mc-surface-2: #F6F9F6;

            --mc-ink: #1E3832;
            --mc-muted: #3F5A54;
            --mc-faint: #8CA097;

            --mc-line: #E1E9E3;
            --mc-line-strong: #C9D6CF;

            --mc-primary: #5B9A83;
            --mc-primary-deep: #2F6F62;
            --mc-soft: #E4F0E9;

            --mc-deep: #1E3832;
            --mc-btn: #1E3832;
            --mc-btn-hover: #2F6F62;
            --mc-accent: #2F6F62;

            --mc-sun: #E8B25C;
            --mc-sun-soft: #FDF3DE;
            --mc-sun-line: #F0D9A9;
            --mc-sun-ink: #8A5A0B;

            --mc-clay: #B4443C;
            --mc-clay-soft: #FBF1F0;
            --mc-clay-line: #EBCBC7;

            --mc-sky: #477C9B;
            --mc-sky-soft: #EAF2F7;

            --mc-side-text: #E6F0E9;

            --mc-glass: rgba(255, 255, 255, .94);
            --mc-bg-glass: rgba(243, 246, 242, .86);
        }

        /* =====================================================
           2. DARK MODE
        ===================================================== */
        [data-theme="dark"] {
            color-scheme: dark;

            --mc-bg: #0F1A17;
            --mc-surface: #16231F;
            --mc-surface-2: #1B2B26;

            --mc-ink: #E7F0EB;
            --mc-muted: #A9BDB5;
            --mc-faint: #8AA097;

            --mc-line: #27382F;
            --mc-line-strong: #35493F;

            --mc-primary: #6BC0AA;
            --mc-primary-deep: #A5DCCB;
            --mc-soft: #1F3A32;

            --mc-deep: #0B1512;
            --mc-btn: #2F6F62;
            --mc-btn-hover: #3B8575;
            --mc-accent: #2F6F62;

            --mc-sun: #E8B25C;
            --mc-sun-soft: #3A2E17;
            --mc-sun-line: #5A4620;
            --mc-sun-ink: #F0CB86;

            --mc-clay: #E49A8E;
            --mc-clay-soft: #3A2420;
            --mc-clay-line: #5A3A34;

            --mc-sky: #8DB8D6;
            --mc-sky-soft: #1C2B36;

            --mc-side-text: #E7F0EB;

            --mc-glass: rgba(22, 35, 31, .94);
            --mc-bg-glass: rgba(15, 26, 23, .86);
        }

        /* =====================================================
           3. GLOBAL
        ===================================================== */
        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--mc-bg);
            color: var(--mc-ink);
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -webkit-tap-highlight-color: transparent;
        }

        h1,
        h2,
        h3 {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.01em;
        }

        ::selection {
            background: var(--mc-soft);
            color: var(--mc-ink);
        }

        /* =====================================================
           4. TEXT
        ===================================================== */
        .mc-muted {
            color: var(--mc-muted);
        }

        .mc-faint {
            color: var(--mc-faint);
        }

        .mc-sans {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: 0;
        }

        .mc-eyebrow {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--mc-faint);
        }

        .mc-link-soft {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            min-height: 2.5rem;
            color: var(--mc-primary);
            font-size: .875rem;
            font-weight: 600;
            border-radius: .75rem;
            transition: color .2s;
        }

        .mc-link-soft:hover {
            color: var(--mc-ink);
        }

        /* =====================================================
           5. CARDS
        ===================================================== */
        .mc-card {
            background: var(--mc-surface);
            border: 1px solid var(--mc-line);
            border-radius: 1.5rem;
            box-shadow: 0 1px 2px rgba(30, 56, 50, .03),
                0 14px 32px -24px rgba(30, 56, 50, .18);
        }

        .mc-hero {
            background: linear-gradient(150deg, var(--mc-deep) 0%, var(--mc-btn) 100%);
            color: #FFFFFF;
            border-radius: 1.5rem;
        }

        .mc-tile,
        .mc-panel {
            background: var(--mc-surface-2);
            border: 1px solid var(--mc-line);
            border-radius: 1.125rem;
            padding: 1rem 1.125rem;
        }

        .mc-divider {
            border-color: var(--mc-line);
        }

        .mc-row {
            transition: background .2s, border-color .2s;
        }

        .mc-row:hover {
            background: var(--mc-surface-2);
        }

        .mc-empty {
            border: 1px dashed var(--mc-line-strong);
            border-radius: 1.25rem;
            text-align: center;
            padding: 2.5rem 1.25rem;
        }

        .mc-empty-icon {
            width: 3rem;
            height: 3rem;
            margin: 0 auto .75rem;
            border-radius: 9999px;
            background: var(--mc-soft);
            color: var(--mc-primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =====================================================
           6. BUTTONS
        ===================================================== */
        .mc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            min-height: 2.75rem;
            padding: .6rem 1.25rem;
            border-radius: 9999px;
            font-size: .875rem;
            font-weight: 600;
            line-height: 1.2;
            text-align: center;
            transition: background .2s, color .2s, border-color .2s;
        }

        .mc-btn-sm {
            min-height: 2.5rem;
            padding: .45rem 1rem;
            font-size: .8125rem;
        }

        .mc-btn-primary {
            background: var(--mc-btn);
            color: #FFFFFF;
        }

        .mc-btn-primary:hover {
            background: var(--mc-btn-hover);
        }

        .mc-btn-soft {
            background: var(--mc-soft);
            color: var(--mc-primary-deep);
        }

        .mc-btn-soft:hover {
            background: var(--mc-surface-2);
        }

        .mc-btn-ghost {
            border: 1px solid var(--mc-line-strong);
            color: var(--mc-muted);
            background: var(--mc-surface);
        }

        .mc-btn-ghost:hover {
            background: var(--mc-surface-2);
            color: var(--mc-ink);
        }

        .mc-btn-danger {
            border: 1px solid var(--mc-clay-line);
            color: var(--mc-clay);
            background: var(--mc-surface);
        }

        .mc-btn-danger:hover {
            background: var(--mc-clay-soft);
        }

        .mc-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-height: 2.5rem;
            padding: .4rem 1rem .4rem .75rem;
            border-radius: 9999px;
            background: var(--mc-surface);
            border: 1px solid var(--mc-line);
            color: var(--mc-ink);
            font-size: .875rem;
            font-weight: 600;
            transition: background .2s, border-color .2s, color .2s;
        }

        .mc-back:hover {
            background: var(--mc-soft);
            border-color: var(--mc-primary);
            color: var(--mc-primary);
        }

        /* =====================================================
           7. FORM
        ===================================================== */
        .mc-label,
        .mc-field-label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            color: var(--mc-muted);
            margin-bottom: .5rem;
        }

        .mc-input {
            width: 100%;
            min-height: 2.75rem;
            padding: .75rem 1rem;
            border: 1px solid var(--mc-line-strong);
            border-radius: 1rem;
            background: var(--mc-surface);
            color: var(--mc-ink);
            font-size: 1rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .mc-input::placeholder {
            color: var(--mc-faint);
        }

        .mc-input:focus {
            outline: none;
            border-color: var(--mc-primary);
            box-shadow: 0 0 0 4px var(--mc-soft);
        }

        .mc-chip {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .mc-chip input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .mc-chip span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 3rem;
            padding: .5rem .75rem;
            border: 1px solid var(--mc-line-strong);
            border-radius: 1rem;
            background: var(--mc-surface);
            color: var(--mc-muted);
            font-size: .9375rem;
            font-weight: 600;
            text-align: center;
            transition: background .2s, border-color .2s, color .2s;
        }

        .mc-chip:hover span {
            background: var(--mc-surface-2);
        }

        .mc-chip input:checked+span {
            background: var(--mc-accent);
            border-color: var(--mc-accent);
            color: #FFFFFF;
        }

        .mc-chip input:focus-visible+span {
            outline: 3px solid var(--mc-sun);
            outline-offset: 2px;
        }

        /* =====================================================
           8. BADGES
        ===================================================== */
        .mc-badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            border-radius: 9999px;
            padding: .25rem .7rem;
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .mc-b-high {
            background: var(--mc-clay-soft);
            color: var(--mc-clay);
        }

        .mc-b-med {
            background: var(--mc-sun-soft);
            color: var(--mc-sun-ink);
        }

        .mc-b-low {
            background: var(--mc-soft);
            color: var(--mc-primary);
        }

        .mc-b-progress {
            background: var(--mc-sky-soft);
            color: var(--mc-sky);
        }

        .mc-b-todo {
            background: var(--mc-surface-2);
            color: var(--mc-muted);
        }

        /* =====================================================
           9. MODAL
        ===================================================== */
        .mc-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 200;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(3px);
        }

        .mc-modal.is-open {
            display: flex;
        }

        .mc-sheet {
            width: 100%;
            max-width: 28rem;
            max-height: 90vh;
            overflow-y: auto;
            background: var(--mc-surface);
            color: var(--mc-ink);
            border-radius: 1.75rem;
            box-shadow: 0 28px 60px -24px rgba(0, 0, 0, .4);
        }

        /* =====================================================
           10. ACCESSIBILITY
        ===================================================== */
        a:focus-visible,
        button:focus-visible,
        select:focus-visible,
        summary:focus-visible {
            outline: 3px solid var(--mc-sun);
            outline-offset: 2px;
        }

        .mc-input:focus-visible {
            outline: none;
        }

        /* =====================================================
           11. ANIMATION
        ===================================================== */
        @keyframes mc-rise {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .mc-enter {
            animation: mc-rise .5s ease both;
        }

        /* =====================================================
           12. SIDEBAR
        ===================================================== */
        .mc-sidebar {
            background: var(--mc-deep);
            color: var(--mc-side-text);
            width: 18rem;
            max-width: 85vw;
            overflow: hidden;
            transform: translateX(-100%);
            transition: transform .3s ease;
        }

        .mc-sidebar.mc-open {
            transform: none;
        }

        @media (min-width: 1024px) {
            .mc-sidebar {
                transform: none;
            }

            .mc-main {
                margin-left: 18rem;
            }
        }

        .mc-sidebar .mc-logo {
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .mc-nav-label {
            color: var(--mc-side-text);
            opacity: .7;
        }

        .mc-link {
            color: var(--mc-side-text);
            border-radius: 9999px;
            transition: background .2s, color .2s;
        }

        .mc-link:hover {
            background: rgba(255, 255, 255, .08);
            color: #FFFFFF;
        }

        .mc-link.mc-active {
            background: var(--mc-surface-2);
            color: var(--mc-ink);
        }

        .mc-link.mc-active::after {
            content: "";
            margin-left: auto;
            width: .5rem;
            height: .5rem;
            border-radius: 9999px;
            background: var(--mc-sun);
        }

        .mc-side-foot {
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        /* =====================================================
           13. BREATHING ANIMATION
        ===================================================== */
        .mc-breath {
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            border-radius: 9999px;
            background: radial-gradient(circle at 35% 35%, #F7D08F, var(--mc-sun));
            box-shadow: 0 0 0 6px rgba(232, 178, 92, .16);
            animation: mc-breathe 8s ease-in-out infinite;
        }

        @keyframes mc-breathe {

            0%,
            100% {
                transform: scale(.72);
                opacity: .75;
            }

            50% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* =====================================================
           14. HEADER
        ===================================================== */
        .mc-header {
            background: var(--mc-bg-glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--mc-line);
        }

        .mc-avatar {
            background: var(--mc-accent);
            color: #FFFFFF;
        }

        /* =====================================================
           15. BOTTOM NAVIGATION
        ===================================================== */
        .mc-bottom {
            background: var(--mc-glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid var(--mc-line);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        .mc-tab {
            color: var(--mc-muted);
        }

        .mc-tab .mc-pill {
            width: 3.5rem;
            height: 2rem;
            border-radius: 9999px;
            transition: background .2s;
        }

        .mc-tab.mc-active {
            color: var(--mc-primary);
            font-weight: 600;
        }

        .mc-tab.mc-active .mc-pill {
            background: var(--mc-soft);
        }

        /* =====================================================
           16. TOAST
        ===================================================== */
        .mc-toast {
            background: var(--mc-surface);
            color: var(--mc-ink);
            border-color: var(--mc-line);
            border-left: 4px solid var(--mc-primary);
        }

        /* =====================================================
           17. REDUCED MOTION
        ===================================================== */
        @media (prefers-reduced-motion: reduce) {

            .mc-breath,
            .mc-enter {
                animation: none;
            }

            .mc-sidebar,
            html {
                transition: none;
                scroll-behavior: auto;
            }
        }


        /* =========================================
   DARK MODE - GLOBAL COMPONENT FIX
========================================= */

        :root {
            --mc-bg: #F3F6F2;
            --mc-surface: #FFFFFF;
            --mc-ink: #243B33;
            --mc-muted: #657A70;
            --mc-faint: #8CA097;
            --mc-line: #E1EAE3;
            --mc-line-strong: #C9D6CF;
            --mc-primary: #3F806F;
            --mc-primary-deep: #285B4E;
            --mc-soft: #EAF3ED;
            --mc-sun: #E9B95E;
            --mc-sun-soft: #FDF3DE;
            --mc-sun-line: #EBD9AD;
            --mc-sun-ink: #8A5A0B;
            --mc-clay: #B4443C;
            --mc-clay-soft: #FBF1F0;
            --mc-clay-line: #E8C9C5;
            --mc-sky: #668EAC;
            --mc-sky-soft: #EDF4F8;
            --mc-deep: #1E3832;
            --mc-btn: #1E3832;
            --mc-btn-hover: #2F6F62;
            --mc-accent: #2F6F62;
            --mc-glass: rgba(255, 255, 255, .94);
            --mc-bg-glass: rgba(243, 246, 242, .86);
        }

        [data-theme="dark"] {
            --mc-bg: #0F1A17;
            --mc-surface: #16231F;
            --mc-surface-2: #1B2B26;
            --mc-ink: #E7F0EB;
            --mc-muted: #A9BDB5;
            --mc-faint: #8AA097;
            --mc-line: #27382F;
            --mc-line-strong: #35493F;
            --mc-primary: #6BC0AA;
            --mc-primary-deep: #A5DCCB;
            --mc-soft: #1F3A32;
            --mc-sun: #E9B95E;
            --mc-sun-soft: #3A2E17;
            --mc-sun-line: #5A4620;
            --mc-sun-ink: #F0CB86;
            --mc-clay: #E49A8E;
            --mc-clay-soft: #3A2420;
            --mc-clay-line: #5A3A34;
            --mc-sky: #8DB8D6;
            --mc-sky-soft: #1C2B36;
            --mc-deep: #0B1512;
            --mc-btn: #2F6F62;
            --mc-btn-hover: #3B8575;
            --mc-accent: #2F6F62;
            --mc-glass: rgba(22, 35, 31, .94);
            --mc-bg-glass: rgba(15, 26, 23, .86);
        }

        /* Komponen umum */
        body {
            background: var(--mc-bg);
            color: var(--mc-ink);
        }

        .mc-card,
        .mc-panel {
            background: var(--mc-surface);
            color: var(--mc-ink);
            border-color: var(--mc-line);
        }

        .mc-row:hover {
            background: var(--mc-surface-2);
        }

        .mc-btn-primary {
            background: var(--mc-btn);
            color: #FFFFFF;
        }

        .mc-btn-primary:hover {
            background: var(--mc-btn-hover);
        }

        .mc-btn-soft {
            background: var(--mc-soft);
            color: var(--mc-primary-deep);
        }

        .mc-btn-soft:hover {
            background: var(--mc-line);
        }

        .mc-btn-ghost {
            background: var(--mc-surface);
            color: var(--mc-muted);
            border-color: var(--mc-line-strong);
        }

        .mc-btn-ghost:hover {
            background: var(--mc-surface-2);
            color: var(--mc-ink);
        }

        .mc-btn-danger {
            background: var(--mc-surface);
            color: var(--mc-clay);
            border-color: var(--mc-clay-line);
        }

        .mc-btn-danger:hover {
            background: var(--mc-clay-soft);
        }

        .mc-back {
            background: var(--mc-surface);
            color: var(--mc-ink);
            border-color: var(--mc-line);
        }

        .mc-header {
            background: var(--mc-bg-glass);
        }

        .mc-bottom {
            background: var(--mc-glass);
        }

        .mc-toast {
            background: var(--mc-surface);
            color: var(--mc-ink);
        }

        .mc-empty {
            color: var(--mc-ink);
        }

        /* Input dan elemen form */
        .mc-input,
        input,
        select,
        textarea {
            color: var(--mc-ink);
        }

        .mc-input,
        input:not([type="checkbox"]):not([type="radio"]),
        select,
        textarea {
            background-color: var(--mc-surface);
            border-color: var(--mc-line-strong);
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--mc-faint);
        }

        /* Transisi tema */
        body,
        .mc-card,
        .mc-panel,
        .mc-row,
        .mc-btn,
        .mc-header,
        .mc-bottom {
            transition:
                background-color .2s ease,
                border-color .2s ease,
                color .2s ease;
        }
    </style>
</head>

<body>

    @php
    // Sapaan sesuai jam (mengikuti timezone di config/app.php)
    $mcHour = now()->hour;

    if ($mcHour >= 4 && $mcHour < 11) {
        $mcGreeting='Selamat pagi' ;
        $mcReminder='Mulai dengan satu langkah kecil.' ;
        } elseif ($mcHour>= 11 && $mcHour < 18) {
            $mcGreeting='Selamat siang' ;
            $mcReminder='Jangan lupa jeda sejenak.' ;
            } else {
            $mcGreeting='Selamat malam' ;
            $mcReminder='Kamu sudah melakukan yang terbaik.' ;
            }

            // [route, pola aktif, label, nama ikon]
            $mcMenu=[
            ['dashboard', 'dashboard' , 'Beranda' , 'home' ],
            ['calendar', 'calendar*' , 'Kalender' , 'calendar' ],
            ['tasks.index', 'tasks.*' , 'Tugas' , 'tasks' ],
            ['insights', 'insights' , 'Insight' , 'insights' ],
            ['settings', 'settings' , 'Pengaturan' , 'settings' ],
            ];
            @endphp

            {{-- OVERLAY (HP dan tablet) --}}
            <div id="mc-overlay"
            class="hidden fixed inset-0 z-40 lg:hidden"
            style="background: rgba(0,0,0,.55);">
            </div>

            {{-- SIDEBAR --}}
            <aside id="mc-sidebar"
                class="mc-sidebar fixed top-0 left-0 z-50 h-screen flex flex-col"
                aria-label="Menu utama">

                {{-- LOGO --}}
                <div class="mc-logo h-[4.5rem] px-6 shrink-0 flex items-center justify-between">

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">

                        <div class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center"
                            style="background: var(--mc-sun); color: var(--mc-deep);">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                class="w-6 h-6"
                                aria-hidden="true">
                                <path fill="currentColor"
                                    d="M20 4C11 4 5 8.5 5 15.5c0 1.1.2 2 .6 2.9C6.6 14.2 9.6 10.6 14 8.5 10.8 11 8.4 14.4 7.6 19.3c.9.4 1.9.6 2.9.6C17 19.9 20 13 20 4z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="font-semibold text-xl leading-none text-white"
                                style="font-family: 'Fraunces', Georgia, serif;">
                                Selaras
                            </p>

                            <p class="text-[11px] mt-1 leading-tight"
                                style="color: var(--mc-side-text);">
                                Rencanakan harimu, jaga dirimu.
                            </p>
                        </div>

                    </a>

                    <button type="button"
                        id="mc-close"
                        class="lg:hidden w-11 h-11 rounded-full flex items-center justify-center text-white shrink-0"
                        aria-label="Tutup menu">
                        <x-icon name="close" size="w-5 h-5" />
                    </button>

                </div>

                {{-- NAVIGASI --}}
                <nav class="flex-1 min-h-0 px-4 py-6">

                    <p class="mc-nav-label px-4 mb-3 text-[11px] font-semibold uppercase tracking-wider">
                        Menu
                    </p>

                    @foreach ($mcMenu as [$mcRoute, $mcMatch, $mcLabel, $mcIcon])
                    <a href="{{ route($mcRoute) }}"
                        @if (request()->routeIs($mcMatch)) aria-current="page" @endif
                        class="mc-link flex items-center gap-3 px-4 py-3 mb-1 text-sm font-medium {{ request()->routeIs($mcMatch) ? 'mc-active' : '' }}">

                        <x-icon :name="$mcIcon" size="w-5 h-5" />

                        <span>{{ $mcLabel }}</span>
                    </a>
                    @endforeach

                </nav>

                {{-- SAPAAN HARIAN --}}
                <div class="mx-4 mb-3 shrink-0 rounded-3xl p-4 flex items-center gap-4"
                    style="background: rgba(255,255,255,.06);">

                    <div class="mc-breath" aria-hidden="true"></div>

                    <div class="min-w-0">
                        <p class="text-xs" style="color: var(--mc-side-text);">
                            {{ $mcGreeting }}
                        </p>

                        <p class="text-sm leading-snug text-white mt-0.5">
                            {{ $mcReminder }}
                        </p>
                    </div>

                </div>

                {{-- KELUAR --}}
                <div class="mc-side-foot shrink-0 p-4">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="mc-link w-full flex items-center gap-3 px-4 py-3 text-sm font-medium">

                            <x-icon name="logout" size="w-5 h-5" />

                            <span>Keluar</span>
                        </button>
                    </form>

                </div>

            </aside>

            {{-- AREA UTAMA --}}
            <div class="mc-main min-h-screen">

                {{-- HEADER --}}
                <header class="mc-header h-[4.5rem] flex items-center gap-3 px-4 sm:px-6 lg:px-10 sticky top-0 z-30">

                    <button type="button"
                        id="mc-open"
                        class="lg:hidden -ml-2 w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                        aria-label="Buka menu">
                        <x-icon name="menu" size="w-6 h-6" />
                    </button>

                    <div class="min-w-0 flex-1">

                        <p class="text-lg sm:text-xl font-semibold truncate"
                            style="font-family: 'Fraunces', Georgia, serif; color: var(--mc-ink);">

                            @hasSection('page-title')
                            @yield('page-title')
                            @else
                            {{ $title ?? 'Selaras' }}
                            @endif
                        </p>

                        <p class="text-xs sm:text-sm mt-0.5 truncate mc-muted">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </p>

                    </div>

                    <div class="flex items-center gap-3 shrink-0 min-w-0">

                        <div class="hidden sm:block min-w-0 text-right">

                            <p class="text-sm font-semibold truncate max-w-[12rem]"
                                style="color: var(--mc-ink);">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs truncate max-w-[12rem] mc-muted">
                                {{ auth()->user()->email }}
                            </p>

                        </div>

                        <div class="mc-avatar w-10 h-10 shrink-0 rounded-full flex items-center justify-center font-semibold"
                            title="{{ auth()->user()->name }}">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                    </div>

                </header>

                {{-- ISI HALAMAN --}}
                <main class="px-4 sm:px-6 lg:px-10 py-6 sm:py-8 pb-28 lg:pb-12">

                    {{-- TOAST BERHASIL --}}
                    @if (session('success'))

                    <div id="success-toast"
                        role="status"
                        class="mc-toast fixed top-24 right-4 left-4 sm:left-auto sm:right-8 z-[100]
                    sm:w-full sm:max-w-sm rounded-2xl border shadow-xl px-5 py-4">

                        <div class="flex items-start gap-3">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                                style="background: var(--mc-soft); color: var(--mc-primary);">
                                <x-icon name="check" size="w-5 h-5" />
                            </div>

                            <div class="flex-1 min-w-0">

                                <p class="text-sm font-semibold" style="color: var(--mc-ink);">
                                    Berhasil
                                </p>

                                <p class="mt-1 text-sm mc-muted">
                                    {{ session('success') }}
                                </p>

                            </div>

                            <button type="button"
                                id="close-success-toast"
                                class="w-9 h-9 -mr-2 -mt-1 rounded-full flex items-center justify-center mc-faint transition"
                                aria-label="Tutup pesan">

                                <x-icon name="close" size="w-4 h-4" />
                            </button>

                        </div>

                    </div>

                    @endif

                    <div class="mx-auto w-full max-w-6xl mc-enter">
                        @yield('content')
                    </div>

                </main>

            </div>

            {{-- NAVIGASI BAWAH (HP DAN TABLET) --}}
            <nav class="mc-bottom fixed bottom-0 inset-x-0 z-30 lg:hidden"
                aria-label="Navigasi bawah">

                <div class="grid grid-cols-5 max-w-xl mx-auto">

                    @foreach ($mcMenu as [$mcRoute, $mcMatch, $mcLabel, $mcIcon])
                    <a href="{{ route($mcRoute) }}"
                        @if (request()->routeIs($mcMatch)) aria-current="page" @endif
                        class="mc-tab flex flex-col items-center gap-1 pt-2 pb-2 text-[11px] font-medium {{ request()->routeIs($mcMatch) ? 'mc-active' : '' }}">

                        <span class="mc-pill flex items-center justify-center">
                            <x-icon :name="$mcIcon" size="w-5 h-5" />
                        </span>

                        <span>{{ $mcLabel }}</span>
                    </a>
                    @endforeach

                </div>

            </nav>

            {{-- SCRIPT TOAST --}}
            @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var toast = document.getElementById('success-toast');
                    var closeButton = document.getElementById('close-success-toast');

                    if (!toast) return;

                    if (closeButton) {
                        closeButton.addEventListener('click', function() {
                            toast.remove();
                        });
                    }

                    setTimeout(function() {
                        if (toast) toast.remove();
                    }, 5000);
                });
            </script>
            @endif

            {{-- MENU HP DAN TABLET --}}
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var sidebar = document.getElementById('mc-sidebar');
                    var overlay = document.getElementById('mc-overlay');
                    var openBtn = document.getElementById('mc-open');
                    var closeBtn = document.getElementById('mc-close');

                    if (!sidebar || !overlay) return;

                    function openMenu() {
                        sidebar.classList.add('mc-open');
                        overlay.classList.remove('hidden');
                        document.documentElement.style.overflow = 'hidden';
                    }

                    function closeMenu() {
                        sidebar.classList.remove('mc-open');
                        overlay.classList.add('hidden');
                        document.documentElement.style.overflow = '';
                    }

                    if (openBtn) openBtn.addEventListener('click', openMenu);
                    if (closeBtn) closeBtn.addEventListener('click', closeMenu);

                    overlay.addEventListener('click', closeMenu);

                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape') closeMenu();
                    });
                });
            </script>

            {{-- ALPINE JS --}}
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>