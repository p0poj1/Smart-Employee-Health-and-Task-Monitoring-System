<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SEHTMS — Smart Employee Health &amp; Task Monitoring System</title>

    <!-- Prevent flash of wrong theme on load -->
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || localStorage.getItem('sehtms_theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --w-bg: #f8fafc;
            --w-surface: rgba(255, 255, 255, 0.88);
            --w-border: #e2e8f0;
            --w-text: #0f172a;
            --w-muted: #475569;
            --w-subtle: #64748b;
            --w-badge-bg: rgba(99, 102, 241, 0.10);
            --w-badge-border: rgba(99, 102, 241, 0.24);
            --w-badge-text: #4338ca;
            --w-glow-1: rgba(99, 102, 241, 0.16);
            --w-glow-2: rgba(217, 70, 239, 0.12);
            --w-glow-3: rgba(14, 165, 233, 0.12);
            --w-btn-sec-bg: #ffffff;
            --w-btn-sec-hover: #f1f5f9;
            --w-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.10);
        }

        html.dark,
        [data-theme="dark"] {
            --w-bg: #080c1a;
            --w-surface: rgba(17, 24, 48, 0.78);
            --w-border: rgba(148, 163, 184, 0.18);
            --w-text: #f8fafc;
            --w-muted: #cbd5e1;
            --w-subtle: #94a3b8;
            --w-badge-bg: rgba(129, 140, 248, 0.16);
            --w-badge-border: rgba(129, 140, 248, 0.35);
            --w-badge-text: #c7d2fe;
            --w-glow-1: rgba(99, 102, 241, 0.28);
            --w-glow-2: rgba(217, 70, 239, 0.20);
            --w-glow-3: rgba(56, 189, 248, 0.16);
            --w-btn-sec-bg: rgba(30, 41, 74, 0.78);
            --w-btn-sec-hover: rgba(45, 58, 98, 0.94);
            --w-shadow: 0 18px 40px -14px rgba(0, 0, 0, 0.55);
        }

        body.welcome-body {
            background-color: var(--w-bg);
            color: var(--w-text);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .w-nav {
            background: var(--w-surface);
            border-bottom: 1px solid var(--w-border);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .w-hero-main {
            padding: 4.5rem 1.5rem 4rem;
        }

        @media (min-width: 640px) {
            .w-hero-main {
                padding: 5.5rem 2rem 4.5rem;
            }
        }

        .w-card {
            background: var(--w-surface);
            border: 1px solid var(--w-border);
            box-shadow: var(--w-shadow);
            backdrop-filter: blur(12px);
            padding: 1.75rem;
            border-radius: 1.25rem;
            transition: transform 0.22s ease, border-color 0.22s ease, background-color 0.25s ease;
        }

        .w-card:hover {
            transform: translateY(-3px);
            border-color: rgba(129, 140, 248, 0.45);
        }

        .w-badge {
            background: var(--w-badge-bg);
            border: 1px solid var(--w-badge-border);
            color: var(--w-badge-text);
            padding: 0.45rem 1.1rem;
        }

        .w-btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 55%, #9333ea 100%);
            color: #ffffff;
            box-shadow: 0 10px 24px -8px rgba(79, 70, 229, 0.55);
            transition: transform 0.15s ease, opacity 0.15s ease, box-shadow 0.2s ease;
        }

        .w-btn-primary:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -8px rgba(124, 58, 237, 0.65);
        }

        .w-btn-secondary {
            background: var(--w-btn-sec-bg);
            color: var(--w-text);
            border: 1px solid var(--w-border);
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.15s ease;
        }

        .w-btn-secondary:hover {
            background: var(--w-btn-sec-hover);
            border-color: rgba(129, 140, 248, 0.45);
            transform: translateY(-1px);
        }

        .w-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.9rem 2rem;
            border-radius: 1rem;
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.01em;
            min-width: 195px;
        }

        .w-role-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1.15rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: var(--w-surface);
            border: 1px solid var(--w-border);
            color: var(--w-muted);
        }

        .w-gradient-text {
            background: linear-gradient(100deg, #4f46e5 0%, #9333ea 52%, #ec4899 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        html.dark .w-gradient-text,
        [data-theme="dark"] .w-gradient-text {
            background: linear-gradient(100deg, #818cf8 0%, #c084fc 52%, #f472b6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .w-mesh-1 { background: radial-gradient(circle, var(--w-glow-1) 0%, transparent 70%); }
        .w-mesh-2 { background: radial-gradient(circle, var(--w-glow-2) 0%, transparent 70%); }
        .w-mesh-3 { background: radial-gradient(circle, var(--w-glow-3) 0%, transparent 70%); }
    </style>
</head>

<body class="welcome-body antialiased min-h-screen flex flex-col relative overflow-x-hidden">

    <!-- Subtle Ambient Background Orbs -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="w-mesh-1 absolute -top-32 left-1/2 -translate-x-1/2 w-[680px] h-[420px] rounded-full blur-3xl"></div>
        <div class="w-mesh-2 absolute top-1/3 -right-28 w-[420px] h-[420px] rounded-full blur-3xl"></div>
        <div class="w-mesh-3 absolute -bottom-24 -left-24 w-[420px] h-[420px] rounded-full blur-3xl"></div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="w-nav sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand with Dashboard Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <x-application-logo class="h-10 w-10 rounded-xl shadow-md shrink-0" />
                <div class="leading-tight">
                    <span class="text-lg font-black tracking-tight block" style="color: var(--w-text);">SEHTMS</span>
                    <span class="hidden sm:block text-[10px] font-bold uppercase tracking-widest" style="color: var(--w-subtle);">
                        Health &amp; Task Monitor
                    </span>
                </div>
            </a>

            <!-- Right Controls: Theme Toggle + Auth Links -->
            <div class="flex items-center gap-3">
                <button type="button" id="welcome-theme-btn" onclick="toggleWelcomeTheme()"
                    aria-label="Toggle Light or Dark Mode"
                    class="w-btn-secondary inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer">
                    <span id="welcome-theme-icon">🌙</span>
                    <span id="welcome-theme-label" class="hidden sm:inline">Dark</span>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="w-btn-primary px-4 py-2 rounded-xl text-xs sm:text-sm font-bold">
                            Open Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition hover:opacity-80"
                            style="color: var(--w-text);">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="w-btn-primary px-4 py-2 rounded-xl text-xs sm:text-sm font-bold">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Main Hero + Feature Highlights -->
    <main class="w-hero-main relative z-10 flex-1 flex flex-col items-center justify-center">
        <div class="max-w-5xl w-full mx-auto text-center space-y-10">

            <!-- Hero Header Group -->
            <div class="space-y-6">
                <!-- Project Pill -->
                <div class="flex justify-center">
                    <span class="w-badge inline-flex items-center gap-2 rounded-full text-xs font-extrabold tracking-wide shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        Workshop II Project &bull; FTMK UTeM
                    </span>
                </div>

                <!-- Hero Title & Subtitle -->
                <div class="space-y-4 max-w-3xl mx-auto">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.1]"
                        style="color: var(--w-text);">
                        Smart Employee <span class="w-gradient-text">Health &amp; Task</span> Monitoring System
                    </h1>
                    <p class="text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl mx-auto"
                        style="color: var(--w-muted);">
                        Integrating wearable physiological biometrics with workload strain analytics to proactively detect
                        fatigue, balance team capacity, and support everyday wellbeing.
                    </p>
                </div>

                <!-- Primary CTA Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-btn-primary w-cta-btn">
                            Enter Your Portal →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-btn-primary w-cta-btn">
                            Sign In to Portal
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="w-btn-secondary w-cta-btn">
                                Register New User
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- 3 Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 text-left">
                <div class="w-card space-y-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                        style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.28);">
                        ⌚
                    </div>
                    <h3 class="text-sm font-extrabold" style="color: var(--w-text);">Live Wearable Biometrics</h3>
                    <p class="text-xs leading-relaxed" style="color: var(--w-muted);">
                        Syncs heart rate, SpO₂, sleep recovery, and stress telemetry automatically via webhook from
                        supported fitness wearables.
                    </p>
                </div>

                <div class="w-card space-y-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                        style="background: rgba(99, 102, 241, 0.14); border: 1px solid rgba(99, 102, 241, 0.28);">
                        🤖
                    </div>
                    <h3 class="text-sm font-extrabold" style="color: var(--w-text);">Automated Burnout Analytics</h3>
                    <p class="text-xs leading-relaxed" style="color: var(--w-muted);">
                        Combines biometric thresholds, overtime logs, and daily check-ins to surface early strain alerts
                        and supervisory task relief.
                    </p>
                </div>

                <div class="w-card space-y-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                        style="background: rgba(236, 72, 153, 0.14); border: 1px solid rgba(236, 72, 153, 0.28);">
                        ✨
                    </div>
                    <h3 class="text-sm font-extrabold" style="color: var(--w-text);">Aura Recharge Studio</h3>
                    <p class="text-xs leading-relaxed" style="color: var(--w-muted);">
                        Built-in offline break lounge with playable instruments, ambient lo-fi focus noise, and cozy
                        micro-games to reset between sprints.
                    </p>
                </div>
            </div>

            <!-- Role Portals Strip -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <span class="w-role-pill">👤 Employee Wellness Portal</span>
                <span class="w-role-pill">📊 Manager Supervisory Board</span>
                <span class="w-role-pill">🛡️ HR Governance &amp; Thresholds</span>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 py-6 text-center text-xs font-medium"
        style="color: var(--w-subtle); border-top: 1px solid var(--w-border);">
        FTMK Workshop II &copy; 2026 SEHTMS Team
    </footer>

    <!-- Light / Dark Mode Sync Script -->
    <script>
        function syncWelcomeThemeButton() {
            const isDark = document.documentElement.classList.contains('dark');
            const icon = document.getElementById('welcome-theme-icon');
            const label = document.getElementById('welcome-theme-label');
            if (icon) icon.textContent = isDark ? '☀️' : '🌙';
            if (label) label.textContent = isDark ? 'Light' : 'Dark';
        }

        function toggleWelcomeTheme() {
            const root = document.documentElement;
            const willBeDark = !root.classList.contains('dark');
            root.classList.toggle('dark', willBeDark);
            root.setAttribute('data-theme', willBeDark ? 'dark' : 'light');
            localStorage.setItem('theme', willBeDark ? 'dark' : 'light');
            localStorage.setItem('sehtms_theme', willBeDark ? 'dark' : 'light');
            syncWelcomeThemeButton();
        }

        document.addEventListener('DOMContentLoaded', syncWelcomeThemeButton);
        syncWelcomeThemeButton();
    </script>
</body>

</html>