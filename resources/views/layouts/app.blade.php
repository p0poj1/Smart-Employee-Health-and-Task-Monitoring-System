<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- SEHTMS Theme Engine (Anti-Flash + Live Chart.js Sync) -->
        <script>
            (function () {
                const saved = localStorage.getItem('sehtms_theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = saved ? saved === 'dark' : false; // Defaults to Light; swap false -> prefersDark to follow OS
                if (isDark) document.documentElement.classList.add('dark');

                window.sehtmsSyncThemeUI = function () {
                    const dark = document.documentElement.classList.contains('dark');
                    document.querySelectorAll('.sehtms-icon-moon').forEach((el) => {
                        el.classList.toggle('hidden', dark);
                        el.classList.toggle('inline-flex', !dark);
                    });
                    document.querySelectorAll('.sehtms-icon-sun').forEach((el) => {
                        el.classList.toggle('hidden', !dark);
                        el.classList.toggle('inline-flex', dark);
                    });

                    // Auto-sync Chart.js colors on HR & Manager dashboards
                    if (window.Chart) {
                        const textCol = dark ? '#cbd5e1' : '#475569';
                        const gridCol = dark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.22)';
                        Chart.defaults.color = textCol;
                        Chart.defaults.borderColor = gridCol;

                        Object.values(Chart.instances || {}).forEach((chart) => {
                            if (chart.options?.plugins?.legend?.labels) {
                                chart.options.plugins.legend.labels.color = textCol;
                            }
                            if (chart.options?.scales) {
                                Object.values(chart.options.scales).forEach((scale) => {
                                    if (scale.ticks) scale.ticks.color = textCol;
                                    if (scale.grid) scale.grid.color = gridCol;
                                    if (scale.angleLines) scale.angleLines.color = gridCol;
                                    if (scale.pointLabels) scale.pointLabels.color = textCol;
                                });
                            }
                            chart.update('none');
                        });
                    }
                };

                window.sehtmsToggleTheme = function () {
                    const dark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('sehtms_theme', dark ? 'dark' : 'light');
                    window.sehtmsSyncThemeUI();
                };

                document.addEventListener('DOMContentLoaded', window.sehtmsSyncThemeUI);
                window.addEventListener('load', window.sehtmsSyncThemeUI);
            })();
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
