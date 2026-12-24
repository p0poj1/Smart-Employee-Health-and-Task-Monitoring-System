<x-app-layout>
    <x-slot name="header">
        <div class="py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Employee Portal
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h2>
            </div>
            <div class="flex items-center">
                <div
                    class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span>Xiaomi Smart Band 9 Active: Live Sync</span>
                    <span class="text-emerald-300">&bull;</span>
                    <span id="live-last-sync" class="text-emerald-800 font-bold">Syncing...</span>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        // Load Global HR Risk Thresholds (live-synced with HR Governance Portal)
        $thresholdFile = storage_path('app/hr_thresholds.json');
        $thresholds = file_exists($thresholdFile)
            ? array_merge(
                ['max_overtime' => 8, 'min_spo2' => 95, 'max_hr' => 95],
                json_decode(file_get_contents($thresholdFile), true) ?? [],
            )
            : ['max_overtime' => 8, 'min_spo2' => 95, 'max_hr' => 95];

        $maxOvertime = (float) ($thresholds['max_overtime'] ?? 8);
        $minSpo2 = (int) ($thresholds['min_spo2'] ?? 95);
        $maxHr = (int) ($thresholds['max_hr'] ?? 95);
        $hrBaselineMax = max(75, $maxHr - 10);
        $maxOtLabel = rtrim(rtrim(number_format($maxOvertime, 1, '.', ''), '0'), '.');

        $empFirstName = explode(' ', Auth::user()->name)[0];
        $score = (int) round($latestAssessment->calculated_score ?? ($latestAssessment->risk_score ?? 0));
        $tier = $latestAssessment->risk_tier ?? ($latestAssessment->risk_level ?? 'Low');
        $aiSummary =
            $latestAssessment->ai_summary ??
            'All biometric, workload, and wellbeing indicators are within healthy HR thresholds.';
        $recommendations = explode(
            ' | ',
            $latestAssessment->recommendation ?? 'Your workload and physiological balance are optimal. Keep it up!',
        );
        $activeTaskCount = isset($activeTasks) ? $activeTasks->count() : 0;

        // Weekly Overtime scoped from Monday 12:00 AM (Asia/Kuala_Lumpur) — auto-resets every Monday
        $weekStart = \Illuminate\Support\Carbon::now('Asia/Kuala_Lumpur')->startOfWeek(
            \Illuminate\Support\Carbon::MONDAY,
        );

        $weeklyOvertime = (float) \Illuminate\Support\Facades\DB::table('task_logs')
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('log_date', '>=', $weekStart->toDateString())
            ->sum('overtime_hours');
    @endphp

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            @if (session('success_workload'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-5 py-3.5 rounded-2xl shadow-sm">
                    {{ session('success_workload') }}
                </div>
            @endif

            <!-- 0. AI Burnout & Wellness Engine Banner (Automated Native Laravel AI) -->
            <div
                class="bg-gradient-to-r from-indigo-900 via-slate-900 to-slate-800 rounded-2xl p-6 sm:p-8 text-white shadow-lg border border-slate-700">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <div class="flex items-center gap-3 flex-wrap">
                            <span
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                                ✨ Aura AI Burnout &amp; Wellness Engine
                            </span>
                            @if ($latestAssessment && $latestAssessment->created_at)
                                <span class="text-[11px] text-slate-400 font-medium">
                                    Updated:
                                    {{ \Carbon\Carbon::parse($latestAssessment->created_at)->timezone('Asia/Kuala_Lumpur')->format('M d, g:i A') }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-xl font-extrabold tracking-tight">{{ $aiSummary }}</h3>
                        <ul class="space-y-1.5 pt-2">
                            @foreach ($recommendations as $rec)
                                <li class="text-xs sm:text-sm text-slate-300 flex items-start gap-2">
                                    <span class="text-emerald-400 font-bold">&bull;</span>
                                    <span>{{ $rec }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="pt-3">
                            <a href="#aura-recharge-studio"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold transition shadow-md {{ $score >= 40 ? 'bg-gradient-to-r from-amber-400 to-pink-400 text-slate-950 hover:opacity-95' : 'bg-white/15 hover:bg-white/25 text-white border border-white/20' }}">
                                ✨
                                {{ $score >= 40 ? 'Stress Detected — Take a 2-Min Recharge Break' : 'Open Aura Recharge Studio' }}
                            </a>
                        </div>
                    </div>
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/10 text-center min-w-[160px]">
                        <span class="text-xs uppercase tracking-wider text-slate-300 font-bold">AI Risk Score</span>
                        <div
                            class="text-4xl font-black mt-1 {{ $tier === 'High' ? 'text-rose-400' : ($tier === 'Moderate' ? 'text-amber-400' : 'text-emerald-400') }}">
                            {{ $score }}<span class="text-base text-slate-400">/100</span>
                        </div>
                        <span
                            class="inline-block mt-2 px-3 py-0.5 rounded-full text-xs font-bold {{ $tier === 'High' ? 'bg-rose-500/20 text-rose-300' : ($tier === 'Moderate' ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                            {{ $tier }} Risk
                        </span>
                    </div>
                </div>
            </div>

            <!-- 1. Top Metric Overview Cards (6 Cards: 3x2 Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Burnout Tier (Powered by Native Laravel AI) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Burnout Risk Tier</span>
                        <span class="text-base">🛡️</span>
                    </div>
                    <div class="my-3">
                        <span id="live-risk-badge"
                            class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold {{ $tier === 'High' ? 'bg-rose-100 text-rose-800 border border-rose-200' : ($tier === 'Moderate' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                            {{ $tier }} Risk ({{ $score }}%)
                        </span>
                        <p id="live-risk-desc" class="text-xs text-slate-500 mt-3 font-medium leading-relaxed">
                            {{ $aiSummary }}
                        </p>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-2">
                        <div id="live-risk-bar"
                            class="{{ $tier === 'High' ? 'bg-rose-500' : ($tier === 'Moderate' ? 'bg-amber-500' : 'bg-emerald-500') }} h-2 rounded-full transition-all duration-500"
                            style="width: {{ max($score, 10) }}%"></div>
                    </div>
                </div>

                <!-- Heart Rate (Live from Watch — synced with HR max_hr threshold) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Heart Rate (Live)</span>
                        <span class="text-base text-rose-500">❤️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-bpm" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">BPM</span>
                    </div>
                    <p id="live-hr-note" class="text-xs text-slate-500 leading-relaxed">
                        Alert threshold: &ge; {{ $maxHr }} BPM (Baseline: 60&ndash;{{ $hrBaselineMax }} BPM)
                    </p>
                </div>

                <!-- SpO2 Blood Oxygen (Live from Watch — synced with HR min_spo2 threshold) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Blood Oxygen (SpO2)</span>
                        <span class="text-base text-sky-500">🩸</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-spo2" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">%</span>
                    </div>
                    <p id="live-spo2-note" class="text-xs text-slate-500 leading-relaxed">
                        Healthy saturation target ({{ $minSpo2 }}%&ndash;100%)
                    </p>
                </div>

                <!-- Watch Stress Index (Manual Input from Band) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Watch Stress Index</span>
                        <span class="text-base text-purple-500">🧠</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-stress" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">/ 100</span>
                    </div>
                    <p id="live-stress-note" class="text-xs text-slate-500 leading-relaxed">Relaxed (1–39) • Moderate
                        (40–69) • High (70+)</p>
                </div>

                <!-- Sleep Recovery (Manual Input) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Sleep Recovery</span>
                        <span class="text-base text-indigo-500">🌙</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-sleep" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p id="live-sleep-note" class="text-xs text-slate-500 font-medium leading-relaxed">Log your sleep
                        hours below</p>
                </div>

                <!-- Weekly Overtime (Synced with HR max_overtime + Resets Every Monday 12:00 AM MYT) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black {{ $weeklyOvertime >= $maxOvertime ? 'text-rose-600' : 'text-amber-600' }} tracking-tight">
                            +{{ number_format($weeklyOvertime, 1) }}
                        </span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <div class="space-y-0.5">
                        <p
                            class="text-xs {{ $weeklyOvertime >= $maxOvertime ? 'text-rose-600 font-semibold' : 'text-slate-500' }} leading-relaxed">
                            {{ $weeklyOvertime >= $maxOvertime ? "Overtime limit exceeded (≥ {$maxOtLabel} hrs)" : "Safe threshold quota (< {$maxOtLabel} hrs)" }}
                        </p>
                        <p class="text-[11px] text-slate-400">
                            Resets every Monday at 12:00 AM
                        </p>
                    </div>
                </div>

            </div>

            <!-- 1.5. Manual Watch Biometrics Bar (Sleep Hours & Stress Level) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div
                        class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xl shadow-sm">
                        ⌚</div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Log Sleep Hours &amp; Watch Stress Level</h3>
                        <p class="text-xs text-slate-500">Check the Stress widget on your Xiaomi Smart Band 9 Active
                            and enter your latest reading along with last night's sleep duration.</p>
                    </div>
                </div>

                @if (session('success_biometric'))
                    <div
                        class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl">
                        {{ session('success_biometric') }}
                    </div>
                @endif

                <form action="{{ route('employee.biometrics.manual') }}" method="POST"
                    class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    @csrf
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Sleep Duration
                            (Hours)</label>
                        <input type="number" step="0.5" min="0" max="24" name="sleep_hours"
                            placeholder="e.g., 7.5" required
                            class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 bg-slate-50 transition">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Watch Stress
                            Level (1–100)</label>
                        <input type="number" min="1" max="100" name="stress_level"
                            placeholder="e.g., 35 (from Band 9 Active)" required
                            class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 bg-slate-50 transition">
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 py-3.5 px-6 bg-purple-600 hover:bg-purple-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-purple-600/20 transition">
                            Save Sleep &amp; Stress
                        </button>
                        <button type="submit" formaction="{{ route('employee.biometrics.reset') }}" formnovalidate
                            class="py-3.5 px-5 bg-slate-100 hover:bg-slate-200 active:scale-[0.99] text-slate-700 font-bold text-sm rounded-xl border border-slate-200 transition">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. AURA AI COMMAND CENTER (Compact 50/50 Split) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">

                <!-- LEFT: Aura Daily Briefing Timeline (50%) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
                    <div>
                        <div
                            class="flex flex-wrap items-center justify-between gap-3 mb-5 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 text-white rounded-xl flex items-center justify-center text-lg shadow-sm">
                                        ✨
                                    </div>
                                    <span
                                        class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full animate-pulse"></span>
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-slate-800 text-base leading-tight">Aura Daily
                                        Briefing</h3>
                                    <p class="text-xs text-slate-500">Live action plan synced with Band 9 Active &amp;
                                        workload</p>
                                </div>
                            </div>
                            <span id="aura-briefing-badge"
                                class="bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-bold px-3 py-1 rounded-full">
                                3 Live Actions
                            </span>
                        </div>

                        <div class="space-y-3.5 relative">
                            <div class="absolute left-[17px] top-3 bottom-3 w-0.5 bg-slate-200"></div>

                            <!-- Morning Item -->
                            <div class="relative flex items-start gap-3.5">
                                <div
                                    class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-base z-10 border-4 border-white shadow-sm shrink-0">
                                    💧
                                </div>
                                <div class="flex-1 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                    <div class="flex flex-wrap justify-between items-center gap-1 mb-1">
                                        <span class="font-bold text-slate-800 text-xs sm:text-sm">Hydration &amp;
                                            Vitals Check</span>
                                        <span class="text-[10px] text-slate-400 font-mono font-semibold">09:00 – 11:00
                                            AM</span>
                                    </div>
                                    <p id="ai-msg-morning" class="text-xs text-slate-600 leading-relaxed">
                                        Syncing your live Heart Rate and SpO2 baseline from Xiaomi Band 9 Active...
                                    </p>
                                </div>
                            </div>

                            <!-- Afternoon Item -->
                            <div class="relative flex items-start gap-3.5">
                                <div
                                    class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-base z-10 border-4 border-white shadow-sm shrink-0">
                                    🚶
                                </div>
                                <div class="flex-1 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                    <div class="flex flex-wrap justify-between items-center gap-1 mb-1">
                                        <span class="font-bold text-slate-800 text-xs sm:text-sm">Active Recovery &amp;
                                            Focus Break</span>
                                        <span class="text-[10px] text-slate-400 font-mono font-semibold">01:00 – 01:20
                                            PM</span>
                                    </div>
                                    <p id="ai-msg-afternoon" class="text-xs text-slate-600 leading-relaxed">
                                        Analyzing your Watch Stress Index and active task queue...
                                    </p>
                                </div>
                            </div>

                            <!-- Evening Item -->
                            <div class="relative flex items-start gap-3.5">
                                <div
                                    class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-base z-10 border-4 border-white shadow-sm shrink-0">
                                    🌙
                                </div>
                                <div class="flex-1 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                    <div class="flex flex-wrap justify-between items-center gap-1 mb-1">
                                        <span class="font-bold text-slate-800 text-xs sm:text-sm">Wind Down &amp; Sleep
                                            Protocol</span>
                                        <span class="text-[10px] text-slate-400 font-mono font-semibold">06:00 PM
                                            Onwards</span>
                                    </div>
                                    <p id="ai-msg-evening" class="text-xs text-slate-600 leading-relaxed">
                                        Preparing tonight's recovery target from your AI burnout assessment...
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Ask Aura Interactive Chat Widget (50%) -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between overflow-hidden">
                    <div
                        class="px-5 py-3.5 border-b border-slate-100 bg-slate-50 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white flex items-center justify-center text-sm shadow-sm">
                                ✨
                            </span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-extrabold text-slate-800 text-sm leading-tight">Ask Aura</h4>
                                    <span id="aura-engine-badge"
                                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        ✨ Hybrid AI
                                    </span>
                                </div>
                                <span class="text-[10px] font-semibold text-emerald-600 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                    AI Wellness Co-Pilot
                                </span>
                            </div>
                        </div>
                        <button type="button" onclick="resetAuraChat()"
                            class="text-[11px] font-semibold text-slate-400 hover:text-slate-700 px-2.5 py-1 rounded-lg hover:bg-slate-200/60 transition">
                            Clear
                        </button>
                    </div>

                    <!-- Fixed-Height Scrollable Chat Window -->
                    <div class="p-4 flex-1 space-y-3 h-[215px] max-h-[235px] overflow-y-auto bg-slate-50/50"
                        id="chat-container">
                        <div class="flex gap-2.5 items-start">
                            <div
                                class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">
                                ✨
                            </div>
                            <div id="aura-welcome-msg"
                                class="bg-white px-3.5 py-2.5 rounded-2xl rounded-tl-none shadow-sm border border-slate-200/80 text-xs text-slate-700 leading-relaxed">
                                Hi {{ $empFirstName }}! I'm <strong>Aura</strong>. Your current
                                AI Burnout Score is <strong>{{ $score }}/100 ({{ $tier }}
                                    Risk)</strong>.
                                Syncing your live vitals — ask me anything below!
                            </div>
                        </div>
                    </div>

                    <div class="p-4 border-t border-slate-100 bg-white space-y-2.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                            <button type="button" onclick="askAura('sleep')"
                                class="text-left text-[11px] bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-3 rounded-xl transition border border-indigo-100 truncate">
                                🌙 Improve my sleep?
                            </button>
                            <button type="button" onclick="askAura('burnout')"
                                class="text-left text-[11px] bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold py-2 px-3 rounded-xl transition border border-rose-100 truncate">
                                ⚠️ Why {{ $score }}/100 risk?
                            </button>
                            <button type="button" onclick="askAura('hr')"
                                class="text-left text-[11px] bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold py-2 px-3 rounded-xl transition border border-emerald-100 truncate">
                                ❤️ Heart rate &amp; SpO2?
                            </button>
                            <button type="button" onclick="askAura('workload')"
                                class="text-left text-[11px] bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold py-2 px-3 rounded-xl transition border border-amber-100 truncate">
                                📋 Manage active tasks?
                            </button>
                        </div>

                        <form onsubmit="handleAuraInput(event)" class="flex items-center gap-2">
                            <input id="aura-input" type="text" autocomplete="off"
                                placeholder="Ask Aura anything: 'sleep and hydrate', 'am i okay?', stress..."
                                class="flex-1 text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <button id="aura-send-btn" type="submit"
                                class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                                Send
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- 2.5. Aura Recharge Studio (5-in-1 Anime-Styled Wellness Hub) -->
            @include('employee.partials.recharge-studio')

            <!-- 3. Main Interactive Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Task Logging Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
                    <div>
                        <div
                            class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                                    📋</div>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Log Daily Task &amp; Workload
                                    </h3>
                                    <p class="text-xs text-slate-500">Record specific tasks and project hours dedicated
                                        today.</p>
                                </div>
                            </div>
                            @if ($lastTask)
                                <span
                                    class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full shrink-0">
                                    Last logged:
                                    {{ \Carbon\Carbon::parse($lastTask->created_at ?? $lastTask->log_date)->timezone('Asia/Kuala_Lumpur')->format('M d, g:i A') }}
                                </span>
                            @endif
                        </div>

                        <form action="{{ route('employee.checkin.workload') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Task
                                    Title</label>
                                <input type="text" name="task_title" required
                                    placeholder="e.g., Code Review &amp; Database Migration"
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label
                                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Standard
                                        Hours</label>
                                    <input type="number" step="0.5" min="0" name="hours_spent"
                                        value="4.0" required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Overtime
                                        (Hours)</label>
                                    <input type="number" step="0.5" min="0" name="overtime_hours"
                                        value="1.5" required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Work
                                    Date</label>
                                <input type="date" name="log_date"
                                    value="{{ now('Asia/Kuala_Lumpur')->toDateString() }}" required
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>

                            <button type="submit"
                                class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-indigo-600/20 transition mt-4">
                                Submit Workload Record
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Daily Wellbeing Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
                    <div>
                        <div
                            class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                                    🧘</div>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Daily Subjective Wellbeing
                                        Check-In
                                    </h3>
                                    <p class="text-xs text-slate-500">Rate your subjective state on a 1 (Low) to 5
                                        (High) scale.</p>
                                </div>
                            </div>
                            @if ($lastWellbeing)
                                <span
                                    class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full shrink-0">
                                    Last checked in:
                                    {{ \Carbon\Carbon::parse($lastWellbeing->updated_at ?? $lastWellbeing->checkin_date)->timezone('Asia/Kuala_Lumpur')->format('M d, g:i A') }}
                                </span>
                            @endif
                        </div>

                        @if (session('success_wellbeing'))
                            <div
                                class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl mb-6">
                                {{ session('success_wellbeing') }}
                            </div>
                        @endif

                        <form action="{{ route('employee.checkin.wellbeing') }}" method="POST" class="space-y-6">
                            @csrf
                            <!-- Mood Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Mood
                                        Level</span>
                                    <span
                                        class="text-xs font-extrabold text-indigo-700 bg-indigo-100 px-3 py-1 rounded-lg"
                                        id="moodBadge">4 / 5 😊</span>
                                </div>
                                <input type="range" name="mood_level" min="1" max="5"
                                    value="4" required
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600"
                                    oninput="document.getElementById('moodBadge').innerText = this.value + ' / 5 😊'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Very Low)</span><span>3 (Neutral)</span><span>5 (Great)</span>
                                </div>
                            </div>

                            <!-- Energy Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Energy
                                        &amp; Vitality</span>
                                    <span
                                        class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-lg"
                                        id="energyBadge">4 / 5 ⚡</span>
                                </div>
                                <input type="range" name="energy_level" min="1" max="5"
                                    value="4" required
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600"
                                    oninput="document.getElementById('energyBadge').innerText = this.value + ' / 5 ⚡'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Drained)</span><span>3 (Moderate)</span><span>5 (Energized)</span>
                                </div>
                            </div>

                            <!-- Stress Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Workplace
                                        Stress Level</span>
                                    <span class="text-xs font-extrabold text-rose-700 bg-rose-100 px-3 py-1 rounded-lg"
                                        id="stressBadge">2 / 5 🛡️</span>
                                </div>
                                <input type="range" name="stress_level" min="1" max="5"
                                    value="2" required
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-rose-600"
                                    oninput="document.getElementById('stressBadge').innerText = this.value + ' / 5 🛡️'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Relaxed)</span><span>3 (Manageable)</span><span>5 (Overwhelmed)</span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition mt-4">
                                Confirm Daily Wellbeing Check-In
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- 3.5. Active Workload Queue (Mark Tasks Complete + Live Filter & Sort) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl shadow-sm">
                            ✅
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-lg font-extrabold text-slate-800">My Active Tasks</h3>
                            <p class="text-xs text-slate-500">Filter, sort, and close completed tasks to lower your
                                active workload and refresh your AI risk score.</p>
                        </div>
                    </div>
                    <span id="emp-task-count-badge"
                        class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold {{ $activeTaskCount > 5 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700' }}">
                        {{ $activeTaskCount }} Active {{ $activeTaskCount === 1 ? 'Task' : 'Tasks' }}
                    </span>
                </div>

                @if (empty($activeTasks) || $activeTasks->isEmpty())
                    <div class="p-6 bg-emerald-50/60 border border-emerald-100 rounded-2xl text-center">
                        <p class="text-xs font-bold text-emerald-700">All clear — you have no active tasks in progress.
                        </p>
                    </div>
                @else
                    <!-- Live Search, Overtime Filter & Sort Bar -->
                    <div
                        class="flex flex-col md:flex-row md:items-center justify-between gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200">
                        <input type="text" id="emp-task-search" oninput="empFilterTasks()"
                            placeholder="🔍 Search task title or date..."
                            class="w-full md:max-w-xs text-xs rounded-xl border border-slate-200 bg-white px-3.5 py-2 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" data-task-mode="all" onclick="empSetTaskMode('all')"
                                class="emp-task-pill px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition">
                                All
                            </button>
                            <button type="button" data-task-mode="ot" onclick="empSetTaskMode('ot')"
                                class="emp-task-pill px-3 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-amber-50 hover:text-amber-800 transition">
                                ⏱️ Has Overtime
                            </button>
                            <button type="button" data-task-mode="standard" onclick="empSetTaskMode('standard')"
                                class="emp-task-pill px-3 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                Standard Only
                            </button>

                            <select id="emp-task-sort" onchange="empFilterTasks()"
                                class="text-xs font-bold rounded-xl border border-slate-200 bg-white text-slate-700 px-3 py-1.5 focus:border-indigo-500 transition">
                                <option value="newest">Sort: Newest</option>
                                <option value="ot_desc">Sort: Highest OT</option>
                                <option value="hours_desc">Sort: Most Hours</option>
                            </select>
                        </div>
                    </div>

                    <div id="emp-task-list" class="space-y-3">
                        @foreach ($activeTasks as $task)
                            <div class="emp-task-item p-4 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                                data-idx="{{ $loop->index }}" data-title="{{ strtolower($task->task_title) }}"
                                data-date="{{ $task->log_date }}" data-hours="{{ (float) $task->hours_spent }}"
                                data-ot="{{ (float) $task->overtime_hours }}">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="font-bold text-slate-900 text-sm">{{ $task->task_title }}</h4>
                                        @if ($task->overtime_hours > 0)
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                +{{ number_format($task->overtime_hours, 1) }}h OT
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        Logged: {{ $task->log_date }} &bull;
                                        {{ number_format($task->hours_spent, 1) }}h standard +
                                        {{ number_format($task->overtime_hours, 1) }}h OT
                                    </p>
                                </div>
                                <form action="{{ route('employee.tasks.complete', $task->id) }}" method="POST"
                                    class="shrink-0">
                                    @csrf
                                    <button type="submit"
                                        class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm transition">
                                        ✓ Mark Done
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <div id="emp-task-empty"
                        class="hidden p-5 bg-slate-50 border border-slate-200 rounded-2xl text-center space-y-2">
                        <p class="text-xs font-semibold text-slate-500">No active tasks match your current filter.</p>
                        <button type="button" onclick="empResetTaskFilter()"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">
                            Reset Filter
                        </button>
                    </div>
                @endif
            </div>

            <!-- 4. Bottom Row: Blocker & Issue Ticket Form -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-8">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                    <div
                        class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl shadow-sm">
                        🚨</div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Report Project Blocker or Workload Strain
                        </h3>
                        <p class="text-xs text-slate-500">Flags overload or blockers directly to your manager for task
                            redistribution.</p>
                    </div>
                </div>

                @if (session('success_issue'))
                    <div
                        class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl">
                        {{ session('success_issue') }}
                    </div>
                @endif

                @if (session('error_issue'))
                    <div
                        class="bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold px-4 py-3 rounded-xl">
                        {{ session('error_issue') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold px-4 py-3 rounded-xl mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('employee.report.issue') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Issue
                                Subject / Blocker Summary</label>
                            <input type="text" name="subject" required
                                placeholder="e.g., Blocked on third-party API credentials / Overloaded with multiple sprints"
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Category</label>
                            <select name="category" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                <option value="workload">Workload Fatigue / Capacity</option>
                                <option value="blocker">Technical Blocker</option>
                                <option value="blocker">Hardware / Smartwatch Connectivity</option>
                                <option value="blocker">Environment &amp; Tooling</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="py-3 px-8 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-md transition">
                            Submit Blocker Ticket
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Aura AI Co-Pilot + Live Smartwatch Telemetry Auto-Sync + Active Task Filter -->
    <script>
        const auraState = {
            firstName: @json($empFirstName),
            aiScore: @json($score),
            aiTier: @json($tier),
            aiSummary: @json($aiSummary),
            weeklyOvertime: @json((float) $weeklyOvertime),
            activeTasks: @json($activeTaskCount),
            maxOvertime: @json($maxOvertime),
            maxOtLabel: @json($maxOtLabel),
            minSpo2: @json($minSpo2),
            maxHr: @json($maxHr),
            hrBaselineMax: @json($hrBaselineMax),
            bpm: null,
            spo2: null,
            stress: null,
            sleepHrs: null,
            welcomeUpdated: false
        };

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Update Aura's 3-Part Daily Briefing using live HR thresholds
        function updateAuraBriefing() {
            const msgMorning = document.getElementById('ai-msg-morning');
            const msgAfternoon = document.getElementById('ai-msg-afternoon');
            const msgEvening = document.getElementById('ai-msg-evening');
            const {
                bpm,
                spo2,
                stress,
                sleepHrs,
                weeklyOvertime,
                activeTasks,
                aiScore,
                aiTier,
                maxOvertime,
                minSpo2,
                maxHr,
                hrBaselineMax
            } = auraState;

            // 1. Morning: Heart Rate & SpO2 vs live HR thresholds
            if (bpm === null) {
                msgMorning.innerHTML =
                    `Waiting for your latest <strong class="text-indigo-600">Band 9 Active</strong> sync. Stay hydrated with 500ml of water while starting your tasks.`;
            } else if (bpm >= maxHr || (spo2 !== null && spo2 < minSpo2)) {
                msgMorning.innerHTML =
                    `Watch detected elevated cardio strain (<strong class="text-rose-600">${bpm} BPM</strong>, SpO2 <strong class="text-sky-600">${spo2 ?? 98}%</strong> — HR policy alert: ≥ ${maxHr} BPM / &lt; ${minSpo2}% SpO2). <strong class="text-indigo-600">Step away for 5 minutes</strong>, drink water, and run 4-4-4-4 box breathing.`;
            } else if (bpm >= hrBaselineMax) {
                msgMorning.innerHTML =
                    `Your Heart Rate is slightly above resting baseline at <strong class="text-amber-600">${bpm} BPM</strong> (SpO2 ${spo2 ?? 98}%). <strong class="text-sky-600">Drink 500ml of water</strong> and relax your shoulders between blocks.`;
            } else {
                msgMorning.innerHTML =
                    `Cardio vitals look steady at <strong class="text-emerald-600">${bpm} BPM</strong> and <strong class="text-sky-600">${spo2 ?? 98}% SpO2</strong>. Keep hydrating to sustain morning focus.`;
            }

            // 2. Afternoon: Watch Stress + Active Tasks + Weekly Overtime vs HR cap
            const afternoonFlags = [];
            if (stress !== null && stress >= 70) afternoonFlags.push(
                `high watch stress (<strong class="text-rose-600">${stress}/100</strong>)`);
            else if (stress !== null && stress >= 40) afternoonFlags.push(
                `moderate watch stress (<strong class="text-amber-600">${stress}/100</strong>)`);

            if (activeTasks > 5) afternoonFlags.push(`<strong class="text-amber-600">${activeTasks} active tasks</strong>`);
            if (weeklyOvertime >= maxOvertime) afternoonFlags.push(
                `<strong class="text-rose-600">+${weeklyOvertime.toFixed(1)}h weekly OT</strong>`);

            if (afternoonFlags.length > 0) {
                msgAfternoon.innerHTML =
                    `Aura noticed ${afternoonFlags.join(' and ')}. Take a <strong class="text-amber-600">20-minute screen-free walk</strong> after lunch and close 1–2 priority items in <em>My Active Tasks</em> before taking new work.`;
            } else {
                const stressText = stress !== null ? `<strong class="text-emerald-600">${stress}/100</strong>` : 'unlogged';
                msgAfternoon.innerHTML =
                    `Your stress index is calm (${stressText}) with <strong class="text-indigo-600">${activeTasks} active task(s)</strong>. Great window to tackle your highest-priority work after a short lunch stretch.`;
            }

            // 3. Evening: Sleep Recovery + Native AI Risk Tier
            if (aiTier === 'High' || (sleepHrs !== null && sleepHrs < 5.0)) {
                const sleepTxt = sleepHrs !== null ?
                    ` (<strong class="text-rose-600">${sleepHrs.toFixed(1)} hrs</strong> logged)` : '';
                msgEvening.innerHTML =
                    `Strict log-off recommended. Your AI Burnout Score is <strong class="text-rose-600">${aiScore}/100 (${aiTier} Risk)</strong>${sleepTxt}. Cut screens by 9:30 PM and aim for 7.5+ hours of recovery sleep.`;
            } else if (aiTier === 'Moderate' || (sleepHrs !== null && sleepHrs < 7.0)) {
                const sleepTxt = sleepHrs !== null ?
                    `your <strong class="text-amber-600">${sleepHrs.toFixed(1)} hrs</strong> sleep` :
                    'mild fatigue signals';
                msgEvening.innerHTML =
                    `Wrap up on time today. With an AI score of <strong class="text-amber-600">${aiScore}/100 (${aiTier} Risk)</strong> and ${sleepTxt}, skip caffeine after 3 PM and wind down 45 minutes before bed.`;
            } else {
                const sleepTxt = sleepHrs !== null ?
                    ` and <strong class="text-emerald-600">${sleepHrs.toFixed(1)} hrs</strong> sleep` : '';
                msgEvening.innerHTML =
                    `You're tracking well at <strong class="text-emerald-600">${aiScore}/100 (${aiTier} Risk)</strong>${sleepTxt}. Keep your regular log-off schedule to stay in the green zone tomorrow!`;
            }

            // Refresh welcome bubble once real vitals arrive
            if (!auraState.welcomeUpdated && bpm !== null) {
                const welcomeEl = document.getElementById('aura-welcome-msg');
                if (welcomeEl) {
                    const sleepSnippet = sleepHrs !== null ? `<strong>${sleepHrs.toFixed(1)}h</strong> sleep` :
                        'no sleep logged yet';
                    const stressSnippet = stress !== null ? `<strong>${stress}/100</strong> stress` : 'unlogged stress';
                    welcomeEl.innerHTML =
                        `Hi ${escapeHtml(auraState.firstName)}! I'm <strong>Aura</strong>. I'm reading <strong>${bpm} BPM</strong>, ${stressSnippet}, and ${sleepSnippet} — your AI Risk Score is <strong>${aiScore}/100 (${aiTier})</strong>. How can I help?`;
                }
                auraState.welcomeUpdated = true;
            }
        }

        const auraLastVariant = {};

        function pickFresh(key, options) {
            if (options.length === 1) return options[0];
            let idx;
            do {
                idx = Math.floor(Math.random() * options.length);
            } while (idx === auraLastVariant[key]);
            auraLastVariant[key] = idx;
            return options[idx];
        }

        // Generate varied, context-aware Aura replies using live HR thresholds
        function buildAuraReply(intent) {
            const {
                firstName,
                bpm,
                spo2,
                stress,
                sleepHrs,
                weeklyOvertime,
                activeTasks,
                aiScore,
                aiTier,
                aiSummary,
                maxOvertime,
                maxOtLabel,
                minSpo2,
                maxHr,
                hrBaselineMax
            } = auraState;
            const name = escapeHtml(firstName);

            if (intent === 'okay') {
                const issues = [];
                if (sleepHrs !== null && sleepHrs < 6.5) issues.push(
                    `your <strong>${sleepHrs.toFixed(1)}h</strong> sleep is below target`);
                if (stress !== null && stress >= 40) issues.push(
                    `watch stress is sitting at <strong>${stress}/100</strong>`);
                if (bpm !== null && bpm >= maxHr) issues.push(
                    `heart rate is at/above the ${maxHr} BPM alert limit (<strong>${bpm} BPM</strong>)`);
                if (spo2 !== null && spo2 < minSpo2) issues.push(
                    `blood oxygen dipped below ${minSpo2}% (<strong>${spo2}%</strong>)`);
                if (activeTasks > 5) issues.push(`you have <strong>${activeTasks} active tasks</strong> open`);
                if (weeklyOvertime >= maxOvertime) issues.push(
                    `weekly overtime hit <strong>+${weeklyOvertime.toFixed(1)}h</strong> (cap: ${maxOtLabel}h)`);

                if (issues.length === 0) {
                    return pickFresh('okay_good', [
                        `Honestly ${name}, you're doing great right now! Your burnout risk is <strong>${aiScore}/100 (${aiTier})</strong> with steady vitals — keep pacing yourself well.`,
                        `You're in solid shape! AI Risk is low at <strong>${aiScore}/100</strong>${bpm !== null ? ` and your pulse is a calm <strong>${bpm} BPM</strong>` : ''}. Just stay hydrated and take short screen breaks.`
                    ]);
                }
                return pickFresh('okay_warn', [
                    `You're hanging in there (<strong>${aiScore}/100 ${aiTier} Risk</strong>), though I'm watching that ${issues.join(' and ')}. Take it easy for 10 minutes and hydrate.`,
                    `Overall you're at <strong>${aiScore}/100 (${aiTier})</strong>, but your body is giving a couple hints: ${issues.join(', ')}. A short breather now will keep fatigue from snowballing later.`
                ]);
            }

            if (intent === 'sleep') {
                if (sleepHrs === null) {
                    return `You haven't logged last night's sleep yet! Pop your hours into the purple <strong>Log Sleep Hours</strong> bar above so I can tailor your tonight target.`;
                }
                if (sleepHrs < 6.5) {
                    return pickFresh('sleep_low', [
                        `You're running on <strong>${sleepHrs.toFixed(1)}h</strong> of sleep (target is ≥ 7.0h). Skip caffeine after 3 PM and dim screens 45 minutes before bed so you bounce back tonight.`,
                        `At <strong>${sleepHrs.toFixed(1)} hours</strong>, you're carrying a sleep deficit. Try setting a wind-down alarm for 10:30 PM and keeping your room cool and dark tonight.`,
                        `Short sleep (<strong>${sleepHrs.toFixed(1)}h</strong>) is one of the fastest ways stress creeps up. If you feel a midday slump, grab a 15-minute power nap instead of extra caffeine.`
                    ]);
                }
                return pickFresh('sleep_good', [
                    `Solid rest — <strong>${sleepHrs.toFixed(1)} hours</strong> puts you right in the recovery sweet spot! Keeping the same bedtime tonight will lock in that energy.`,
                    `You nailed your sleep goal with <strong>${sleepHrs.toFixed(1)}h</strong>. Your body should handle today's workload smoothly.`
                ]);
            }

            if (intent === 'burnout') {
                return pickFresh('burnout', [
                    `Your AI Risk Score is <strong>${aiScore}/100 (${aiTier} Risk)</strong>. ${escapeHtml(aiSummary)} ${aiScore >= 40 ? 'Closing 1–2 active tasks or logging better sleep will drop this score fast.' : 'You are safely inside healthy HR limits right now.'}`,
                    `Here's the breakdown: <strong>${aiScore}/100 (${aiTier})</strong> is calculated from 40% biometrics, 35% workload, and 25% wellbeing under HR rules (HR ≥ ${maxHr} BPM, SpO2 &lt; ${minSpo2}%, OT ≥ ${maxOtLabel}h). Right now: ${escapeHtml(aiSummary)}`
                ]);
            }

            if (intent === 'hr') {
                if (bpm === null) {
                    return `Waiting on your Xiaomi Band 9 Active sync — tap Sync in HC Webhook and I'll read your live BPM and SpO2 immediately.`;
                }
                const hrStatus = bpm >= maxHr ? `at/above the HR alert threshold (${maxHr} BPM)` :
                    (bpm >= hrBaselineMax ? `slightly above the 60–${hrBaselineMax} BPM resting baseline` :
                        `right inside the healthy 60–${hrBaselineMax} BPM range`);
                const spo2Val = spo2 ?? 98;
                const spo2Warn = spo2Val < minSpo2 ? ` (below HR's ${minSpo2}% SpO2 target)` : '';
                return pickFresh('hr', [
                    `Your live Heart Rate is <strong>${bpm} BPM</strong> (${hrStatus}) and Blood Oxygen is <strong>${spo2Val}%</strong>${spo2Warn}. ${bpm >= hrBaselineMax || spo2Val < minSpo2 ? 'Try 4-7-8 breathing for 2 minutes to calm your pulse.' : 'Cardio baseline looks super steady!'}`,
                    `Reading <strong>${bpm} BPM</strong> with <strong>${spo2Val}% SpO2</strong>${spo2Warn} from your watch. ${bpm >= hrBaselineMax || spo2Val < minSpo2 ? 'Unclench your jaw, drop your shoulders, and sip some cold water.' : 'Both numbers are right where they should be.'}`
                ]);
            }

            if (intent === 'workload') {
                if (activeTasks > 5 || weeklyOvertime >= maxOvertime) {
                    return pickFresh('work_heavy', [
                        `You've got <strong>${activeTasks} active task(s)</strong> and <strong>+${weeklyOvertime.toFixed(1)}h</strong> overtime this week (HR cap: ${maxOtLabel}h). Pick the easiest 1–2 items to close with <strong>✓ Mark Done</strong> below for a quick mental win.`,
                        `Workload is running hot (<strong>${activeTasks} active</strong>, <strong>+${weeklyOvertime.toFixed(1)}h / ${maxOtLabel}h OT</strong>). Focus on one task for 25 minutes, then take a 5-minute break — or flag a blocker ticket to your manager.`
                    ]);
                }
                return pickFresh('work_ok', [
                    `Your workload looks clean: <strong>${activeTasks} active task(s)</strong> and <strong>+${weeklyOvertime.toFixed(1)}h</strong> weekly overtime. Great time to knock out your most important task without rushing.`,
                    `Nice balance right now — only <strong>${activeTasks} active task(s)</strong> and well under the ${maxOtLabel}h overtime cap (<strong>+${weeklyOvertime.toFixed(1)}h</strong>).`
                ]);
            }

            if (intent === 'stress') {
                if (stress === null) {
                    return `Your Watch Stress Index isn't logged yet. Check the Stress widget on your Band 9 Active and enter it above, or try 4-4-4-4 box breathing for 60 seconds!`;
                }
                if (stress >= 70) {
                    return pickFresh('stress_high', [
                        `Watch stress is high at <strong>${stress}/100</strong>. Step away from your screen for 10 minutes — walk around, stretch your neck, and let your nervous system reset.`,
                        `At <strong>${stress}/100</strong> stress, pushing harder usually slows you down. Try 4 rounds of slow breathing (inhale 4s, hold 4s, exhale 6s) before opening another tab.`
                    ]);
                }
                if (stress >= 40) {
                    return pickFresh('stress_mod', [
                        `Watch stress is moderate at <strong>${stress}/100</strong>. Try the 20-20-20 rule (look 20 feet away for 20 seconds), stretch your shoulders, and grab a glass of water.`,
                        `Sitting at <strong>${stress}/100</strong> stress right now — totally manageable! A quick 5-minute walk away from your desk or listening to one calming song will bring that number down.`,
                        `Moderate stress (<strong>${stress}/100</strong>) detected. Unclench your shoulders, exhale slowly for 6 seconds, and take a micro-break before your next task.`
                    ]);
                }
                return pickFresh('stress_low', [
                    `Your Watch Stress Index is super relaxed at <strong>${stress}/100</strong> — whatever you're doing today is working!`,
                    `Calm reading of <strong>${stress}/100</strong> stress. Your recovery baseline is looking strong.`
                ]);
            }

            if (intent === 'hydration') {
                return pickFresh('hydration', [
                    `Quick check: have you had water in the last hour? Even mild dehydration raises heart rate (currently <strong>${bpm ?? '--'} BPM</strong>) and makes fatigue feel worse. Skip sugary drinks and go for plain water or unsweetened tea!`,
                    `Caffeine gives a quick boost, but if you're at <strong>${sleepHrs !== null ? sleepHrs.toFixed(1) + 'h' : 'low'}</strong> sleep, cutting caffeine after 3 PM and sipping cold water instead will protect tonight's rest.`
                ]);
            }

            if (intent === 'break') {
                return pickFresh('break', [
                    `Take a 3-minute micro-reset: stand up, roll your shoulders back 5 times, look out a window, and drink half a glass of water. Your brain will come back noticeably sharper.`,
                    `Feeling stuck or drained? Step away from the keyboard for 5 minutes with zero phone scrolling — let your eyes and mind actually idle.`
                ]);
            }

            if (intent === 'thanks') {
                return pickFresh('thanks', [
                    `Anytime, ${name}! Take care of yourself and ping me whenever you want a quick check-in. ✨`,
                    `You've got this, ${name}! I'll keep watching your vitals in the background.`
                ]);
            }

            if (intent === 'greeting') {
                return pickFresh('greeting', [
                    `Hey ${name}! 👋 Right now you're at <strong>${aiScore}/100 (${aiTier} Risk)</strong>. Ask me if you're doing okay, or check your sleep, stress, heart rate, or tasks.`,
                    `Hi ${name}! Aura is live with your Band 9 Active data. Want a quick wellness check or tips to bring your stress down?`
                ]);
            }

            const bpmTxt = bpm !== null ? `${bpm} BPM` : 'awaiting sync';
            const sleepTxt = sleepHrs !== null ? `${sleepHrs.toFixed(1)}h sleep` : 'sleep not logged';
            return pickFresh('fallback', [
                `Live snapshot: <strong>${aiScore}/100 (${aiTier} Risk)</strong>, <strong>${bpmTxt}</strong>, <strong>${sleepTxt}</strong>, and <strong>${activeTasks} active task(s)</strong>. Ask me things like <em>"am I okay?"</em>, <em>"how to reduce stress"</em>, or <em>"should I take a break?"</em>`,
                `I'm tracking <strong>${bpmTxt}</strong> and <strong>${aiScore}/100 (${aiTier})</strong> for you right now. Try asking about your <em>sleep</em>, <em>stress</em>, <em>hydration</em>, or <em>workload</em>!`
            ]);
        }

        function formatAuraMarkdown(rawText) {
            const safe = escapeHtml(rawText);
            return safe
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/^\s*[-*]\s+(.+)$/gm, '&bull; $1')
                .replace(/\n{2,}/g, '<br><br>')
                .replace(/\n/g, '<br>');
        }

        const auraTopicMeta = {
            okay: {
                label: '✅ Status Check',
                pattern: /\b(am i ok(ay)?|how am i|doing ok(ay)?|doing good|status|health check|summary|alright)\b/
            },
            sleep: {
                label: '🌙 Sleep',
                pattern: /\b(sleep(y|ing)?|nap(s|ping)?|insomnia|bed(time)?|rest(ing|ed)?|tired|fatigue(d)?|drowsy)\b/
            },
            burnout: {
                label: '⚠️ Burnout Risk',
                pattern: /\b(burnout|score|risk|tier|why is my)\b/
            },
            hr: {
                label: '❤️ Vitals',
                pattern: /\b(heart(\s*rate)?|bpm|pulse|spo2|oxygen|cardio|hr|vitals?)\b/
            },
            workload: {
                label: '📋 Workload',
                pattern: /\b(tasks?|work(load)?|overtime|ot|busy|overload(ed)?|queue|deadlines?)\b/
            },
            stress: {
                label: '🧠 Stress',
                pattern: /\b(stress(ed|ful)?|anxious|anxiety|calm|breath(e|ing)?|relax(ing)?|overwhelm(ed|ing)?|pressure|panic)\b/
            },
            hydration: {
                label: '💧 Hydration',
                pattern: /\b(water|hydrat\w*|dehydrat\w*|coffee|caffeine|tea|drink(ing)?|thirsty|fluids?)\b/
            },
            break: {
                label: '🧘 Recharge',
                pattern: /\b(break|game|bored|stretch(ing)?|walk(ing)?|focus|distract(ed)?|stuck|recharge)\b/
            }
        };

        const auraCompoundRules = [{
                pattern: /\b(exhausted|drained|burn(ed|t)?\s*out)\b/,
                binds: ['sleep', 'stress', 'hydration']
            },
            {
                pattern: /\b(headache|migraine|dizzy|lightheaded)\b/,
                binds: ['hydration', 'hr', 'break']
            },
            {
                pattern: /\b(overwork(ed|ing)?|swamped)\b/,
                binds: ['workload', 'stress', 'break']
            }
        ];

        function detectAuraIntents(text) {
            const q = text.toLowerCase();
            const hits = [];
            const seen = new Set();

            Object.entries(auraTopicMeta).forEach(([key, cfg]) => {
                const match = cfg.pattern.exec(q);
                if (match) {
                    hits.push({
                        key,
                        index: match.index
                    });
                    seen.add(key);
                }
            });

            auraCompoundRules.forEach((rule) => {
                const match = rule.pattern.exec(q);
                if (match) {
                    rule.binds.forEach((boundKey, offset) => {
                        if (!seen.has(boundKey)) {
                            hits.push({
                                key: boundKey,
                                index: match.index + offset * 0.01
                            });
                            seen.add(boundKey);
                        }
                    });
                }
            });

            if (hits.length > 0) {
                hits.sort((a, b) => a.index - b.index);
                return hits.map((h) => h.key);
            }

            if (/\b(thanks?|thx|ty|appreciate|nice|cool)\b/.test(q)) return ['thanks'];
            if (/\b(hi|hello|hey|yo|morning|afternoon|evening|sup)\b/.test(q)) return ['greeting'];
            return ['summary'];
        }

        function buildCombinedAuraReply(intents) {
            const list = Array.isArray(intents) ? intents : [intents];
            if (list.length <= 1) {
                return buildAuraReply(list[0] || 'summary');
            }

            const pillsHtml = list
                .map((key) => {
                    const label = auraTopicMeta[key]?.label || key;
                    return `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">${label}</span>`;
                })
                .join(' ');

            const sectionsHtml = list
                .map((key, idx) => {
                    const label = auraTopicMeta[key]?.label || key;
                    const divider = idx > 0 ? 'pt-2.5 border-t border-slate-200/80' : '';
                    return `
                        <div class="${divider}">
                            <div class="text-[11px] font-extrabold text-indigo-700 mb-0.5">${label}</div>
                            <div>${buildAuraReply(key)}</div>
                        </div>
                    `;
                })
                .join('');

            return `
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center gap-1 pb-1.5 border-b border-slate-200/80">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mr-1">Combined (${list.length}):</span>
                        ${pillsHtml}
                    </div>
                    ${sectionsHtml}
                </div>
            `;
        }

        function setAuraModeBadge(isLiveGroq) {
            const badge = document.getElementById('aura-engine-badge');
            if (!badge) return;
            if (isLiveGroq) {
                badge.textContent = '✨ Groq Live AI';
                badge.className =
                    'px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
            } else {
                badge.textContent = '⚡ Offline Multi-Topic';
                badge.className =
                    'px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200';
            }
        }

        async function appendAuraMessage(userText, fallbackIntents) {
            const container = document.getElementById('chat-container');
            const sendBtn = document.getElementById('aura-send-btn');

            container.insertAdjacentHTML('beforeend', `
                <div class="flex gap-2.5 items-start flex-row-reverse">
                    <div class="w-7 h-7 bg-slate-200 rounded-full flex items-center justify-center text-xs shrink-0">👤</div>
                    <div class="bg-indigo-600 text-white px-3.5 py-2.5 rounded-2xl rounded-tr-none shadow-sm text-xs leading-relaxed max-w-[82%]">
                        ${escapeHtml(userText)}
                    </div>
                </div>
            `);

            const typingId = 'typing-' + Date.now();
            container.insertAdjacentHTML('beforeend', `
                <div id="${typingId}" class="flex gap-2.5 items-start">
                    <div class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">✨</div>
                    <div class="bg-white px-3.5 py-2 rounded-2xl rounded-tl-none shadow-sm border border-slate-200/80 text-xs text-slate-400 italic">
                        Aura is analyzing your live vitals...
                    </div>
                </div>
            `);
            container.scrollTop = container.scrollHeight;
            if (sendBtn) sendBtn.disabled = true;

            let replyHtml = null;

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                    @json(csrf_token());
                const res = await fetch(@json(route('employee.aura.chat')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        message: userText,
                        vitals: {
                            bpm: auraState.bpm,
                            spo2: auraState.spo2,
                            stress: auraState.stress,
                            sleepHrs: auraState.sleepHrs,
                            aiScore: auraState.aiScore,
                            aiTier: auraState.aiTier,
                            aiSummary: auraState.aiSummary,
                            weeklyOvertime: auraState.weeklyOvertime,
                            activeTasks: auraState.activeTasks,
                            thresholds: {
                                maxOvertime: auraState.maxOvertime,
                                minSpo2: auraState.minSpo2,
                                maxHr: auraState.maxHr
                            }
                        }
                    })
                });

                if (res.ok) {
                    const data = await res.json();
                    if (data.ok && data.reply) {
                        replyHtml = formatAuraMarkdown(data.reply);
                        setAuraModeBadge(true);
                    }
                }
            } catch (err) {
                // Network offline — silently fall through to local multi-keyword engine
            }

            if (!replyHtml) {
                const intents = fallbackIntents || detectAuraIntents(userText);
                replyHtml = buildCombinedAuraReply(intents);
                setAuraModeBadge(false);
            }

            const typingEl = document.getElementById(typingId);
            if (typingEl) typingEl.remove();

            container.insertAdjacentHTML('beforeend', `
                <div class="flex gap-2.5 items-start">
                    <div class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">✨</div>
                    <div class="bg-white px-3.5 py-2.5 rounded-2xl rounded-tl-none shadow-sm border border-slate-200/80 text-xs text-slate-700 leading-relaxed max-w-[88%]">
                        ${replyHtml}
                    </div>
                </div>
            `);
            container.scrollTop = container.scrollHeight;
            if (sendBtn) sendBtn.disabled = false;
        }

        function askAura(topic) {
            const labels = {
                sleep: 'How can I improve my sleep recovery?',
                burnout: `Why is my burnout score ${auraState.aiScore}/100?`,
                hr: 'Are my heart rate & SpO2 normal?',
                workload: 'How should I manage my active tasks?'
            };
            appendAuraMessage(labels[topic] || 'Am I doing okay today?', [topic]);
        }

        function handleAuraInput(e) {
            e.preventDefault();
            const input = document.getElementById('aura-input');
            const text = input.value.trim();
            if (!text) return;
            input.value = '';

            appendAuraMessage(text, detectAuraIntents(text));
        }

        function resetAuraChat() {
            const container = document.getElementById('chat-container');
            auraState.welcomeUpdated = false;
            container.innerHTML = `
                <div class="flex gap-2.5 items-start">
                    <div class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">✨</div>
                    <div id="aura-welcome-msg" class="bg-white px-3.5 py-2.5 rounded-2xl rounded-tl-none shadow-sm border border-slate-200/80 text-xs text-slate-700 leading-relaxed">
                        Chat cleared! I'm <strong>Aura</strong> — ask me anything about your live vitals, sleep, or workload.
                    </div>
                </div>
            `;
            updateAuraBriefing();
        }

        // Active Tasks Live Filter & Sort
        let empTaskMode = 'all';

        function empSetTaskMode(mode) {
            empTaskMode = mode;
            document.querySelectorAll('.emp-task-pill').forEach((btn) => {
                const active = btn.getAttribute('data-task-mode') === mode;
                btn.className = active ?
                    'emp-task-pill px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition' :
                    'emp-task-pill px-3 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition';
            });
            empFilterTasks();
        }

        function empFilterTasks() {
            const list = document.getElementById('emp-task-list');
            if (!list) return;

            const query = (document.getElementById('emp-task-search')?.value || '').trim().toLowerCase();
            const sortBy = document.getElementById('emp-task-sort')?.value || 'newest';
            const items = Array.from(list.querySelectorAll('.emp-task-item'));

            items.sort((a, b) => {
                if (sortBy === 'ot_desc') return parseFloat(b.dataset.ot) - parseFloat(a.dataset.ot);
                if (sortBy === 'hours_desc') return parseFloat(b.dataset.hours) - parseFloat(a.dataset.hours);
                const dateCmp = (b.dataset.date || '').localeCompare(a.dataset.date || '');
                return dateCmp !== 0 ? dateCmp : parseInt(a.dataset.idx, 10) - parseInt(b.dataset.idx, 10);
            });
            items.forEach((el) => list.appendChild(el));

            let visible = 0;
            items.forEach((el) => {
                const title = el.dataset.title || '';
                const date = el.dataset.date || '';
                const ot = parseFloat(el.dataset.ot || '0');

                const matchQuery = !query || title.includes(query) || date.includes(query);
                const matchMode =
                    empTaskMode === 'all' ||
                    (empTaskMode === 'ot' && ot > 0) ||
                    (empTaskMode === 'standard' && ot === 0);

                const show = matchQuery && matchMode;
                el.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            const emptyEl = document.getElementById('emp-task-empty');
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);

            const badge = document.getElementById('emp-task-count-badge');
            if (badge) {
                badge.textContent = visible === items.length ?
                    `${items.length} Active ${items.length === 1 ? 'Task' : 'Tasks'}` :
                    `Showing ${visible} of ${items.length} Tasks`;
            }
        }

        function empResetTaskFilter() {
            const search = document.getElementById('emp-task-search');
            const sort = document.getElementById('emp-task-sort');
            if (search) search.value = '';
            if (sort) sort.value = 'newest';
            empSetTaskMode('all');
        }

        // Live Smartwatch Telemetry Auto-Sync (Polls every 3 seconds + applies HR thresholds)
        async function syncLatestBiometrics() {
            try {
                const res = await fetch('/api/biometrics/latest?user_id={{ Auth::id() }}');
                if (!res.ok) return;
                const data = await res.json();
                if (!data) {
                    updateAuraBriefing();
                    return;
                }

                const bpm = Number(data.heart_rate_bpm);
                const spo2 = Number(data.spo2 ?? 98);
                const stress = data.stress_level !== null && data.stress_level !== undefined ?
                    Number(data.stress_level) :
                    null;
                const sleepHrs = data.sleep_minutes !== null && data.sleep_minutes !== undefined ?
                    Number((data.sleep_minutes / 60).toFixed(1)) :
                    null;

                const bpmEl = document.getElementById('live-bpm');
                const hrNote = document.getElementById('live-hr-note');
                const spo2El = document.getElementById('live-spo2');
                const spo2Note = document.getElementById('live-spo2-note');
                const stressEl = document.getElementById('live-stress');
                const stressNote = document.getElementById('live-stress-note');
                const sleepEl = document.getElementById('live-sleep');
                const sleepNote = document.getElementById('live-sleep-note');

                if (bpmEl) {
                    bpmEl.innerText = bpm;
                    bpmEl.className = bpm >= auraState.maxHr ?
                        'text-3xl font-black text-rose-600 tracking-tight' :
                        (bpm >= auraState.hrBaselineMax ?
                            'text-3xl font-black text-amber-600 tracking-tight' :
                            'text-3xl font-black text-slate-800 tracking-tight');
                }
                if (hrNote) {
                    if (bpm >= auraState.maxHr) {
                        hrNote.innerText = `Elevated — exceeds HR alert threshold (≥ ${auraState.maxHr} BPM)`;
                        hrNote.className = 'text-xs text-rose-600 font-semibold leading-relaxed';
                    } else if (bpm >= auraState.hrBaselineMax) {
                        hrNote.innerText = `Slightly elevated (Alert threshold: ≥ ${auraState.maxHr} BPM)`;
                        hrNote.className = 'text-xs text-amber-600 font-semibold leading-relaxed';
                    } else {
                        hrNote.innerText = `Healthy baseline (HR alert threshold: ≥ ${auraState.maxHr} BPM)`;
                        hrNote.className = 'text-xs text-slate-500 leading-relaxed';
                    }
                }

                if (spo2El) {
                    spo2El.innerText = spo2;
                    spo2El.className = spo2 < auraState.minSpo2 ?
                        'text-3xl font-black text-rose-600 tracking-tight' :
                        'text-3xl font-black text-slate-800 tracking-tight';
                }
                if (spo2Note) {
                    if (spo2 < auraState.minSpo2) {
                        spo2Note.innerText = `Below HR minimum target (< ${auraState.minSpo2}%)`;
                        spo2Note.className = 'text-xs text-rose-600 font-semibold leading-relaxed';
                    } else {
                        spo2Note.innerText = `Healthy saturation target (${auraState.minSpo2}%–100%)`;
                        spo2Note.className = 'text-xs text-slate-500 leading-relaxed';
                    }
                }

                if (stressEl) stressEl.innerText = stress !== null ? stress : '--';
                if (stressNote) {
                    if (stress === null) {
                        stressNote.innerText = 'Relaxed (1–39) • Moderate (40–69) • High (70+)';
                        stressNote.className = 'text-xs text-slate-500 leading-relaxed';
                    } else if (stress >= 70) {
                        stressNote.innerText = 'High stress zone (70+) — recharge break advised';
                        stressNote.className = 'text-xs text-rose-600 font-semibold leading-relaxed';
                    } else if (stress >= 40) {
                        stressNote.innerText = 'Moderate stress zone (40–69)';
                        stressNote.className = 'text-xs text-amber-600 font-semibold leading-relaxed';
                    } else {
                        stressNote.innerText = 'Relaxed (1–39) • Moderate (40–69) • High (70+)';
                        stressNote.className = 'text-xs text-emerald-600 font-semibold leading-relaxed';
                    }
                }

                if (sleepEl) sleepEl.innerText = sleepHrs !== null ? sleepHrs.toFixed(1) : '--';

                if (data.sync_timestamp) {
                    const parsedDate = new Date(data.sync_timestamp.replace(' ', 'T'));
                    const formattedTime = isNaN(parsedDate.getTime()) ?
                        data.sync_timestamp :
                        parsedDate.toLocaleString([], {
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    document.getElementById('live-last-sync').innerText = 'Last synced: ' + formattedTime;
                }

                if (sleepNote) {
                    if (sleepHrs === null) {
                        sleepNote.innerText = 'Not logged yet — enter sleep hours below';
                        sleepNote.className = 'text-xs text-slate-400 font-medium leading-relaxed';
                    } else if (sleepHrs >= 7.0) {
                        sleepNote.innerText = 'Target met (≥ 7.0 hrs)';
                        sleepNote.className = 'text-xs text-emerald-600 font-semibold leading-relaxed';
                    } else {
                        sleepNote.innerText = 'Sleep deficit (< 7.0 hrs)';
                        sleepNote.className = 'text-xs text-amber-600 font-semibold leading-relaxed';
                    }
                }

                auraState.bpm = bpm;
                auraState.spo2 = spo2;
                auraState.stress = stress;
                auraState.sleepHrs = sleepHrs;
                updateAuraBriefing();
            } catch (err) {
                console.error('Live sync error:', err);
            }
        }

        updateAuraBriefing();
        syncLatestBiometrics();
        setInterval(syncLatestBiometrics, 3000);
    </script>
</x-app-layout>