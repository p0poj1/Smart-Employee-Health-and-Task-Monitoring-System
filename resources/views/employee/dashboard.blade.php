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
        $score = $latestAssessment->calculated_score ?? 0;
        $tier = $latestAssessment->risk_tier ?? 'Low';
        $aiSummary = $latestAssessment->ai_summary ?? 'Burnout Score: 0/100 (Low Risk). All indicators are within healthy ranges.';
        $recommendations = explode(' | ', $latestAssessment->recommendation ?? 'Your workload and physiological balance are optimal. Keep it up!');
    @endphp

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- 0. AI Burnout & Wellness Engine Banner (Python / PHP Hybrid Output) -->
            <div
                class="bg-gradient-to-r from-indigo-900 via-slate-900 to-slate-800 rounded-2xl p-6 sm:p-8 text-white shadow-lg border border-slate-700">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <div class="flex items-center gap-3 flex-wrap">
                            <span
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                                🤖 AI Burnout &amp; Wellness Engine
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
                    </div>
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/10 text-center min-w-[160px]">
                        <span class="text-xs uppercase tracking-wider text-slate-300 font-bold">AI Risk Score</span>
                        <div
                            class="text-4xl font-black mt-1 {{ $tier === 'High' ? 'text-rose-400' : ($tier === 'Moderate' ? 'text-amber-400' : 'text-emerald-400') }}">
                            {{ number_format($score, 0) }}<span class="text-base text-slate-400">/100</span>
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

                <!-- Burnout Tier (Powered by AI Assessment) -->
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
                            {{ $tier }} Risk ({{ number_format($score, 0) }}%)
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

                <!-- Heart Rate (Live from Watch) -->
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
                    <p class="text-xs text-slate-500 leading-relaxed">Normal baseline range (60–85 BPM)</p>
                </div>

                <!-- SpO2 Blood Oxygen (Live from Watch) -->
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
                    <p class="text-xs text-slate-500 leading-relaxed">Healthy saturation target (95%–100%)</p>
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

                <!-- Weekly Overtime (Dynamic from Controller) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black {{ $weeklyOvertime >= 8 ? 'text-rose-600' : 'text-amber-600' }} tracking-tight">
                            +{{ number_format($weeklyOvertime, 1) }}
                        </span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p
                        class="text-xs {{ $weeklyOvertime >= 8 ? 'text-rose-600 font-semibold' : 'text-slate-500' }} leading-relaxed">
                        {{ $weeklyOvertime >= 8 ? 'Overtime limit exceeded (≥ 8 hrs)' : 'Safe threshold quota (< 8 hrs)' }}
                    </p>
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
                        <p class="text-xs text-slate-500">Check the Stress widget on your Xiaomi Smart Band 9 Active and
                            enter your latest reading along with last night's sleep duration.</p>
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

            <!-- 2. Main Interactive Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Task Logging Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                                    📋</div>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Log Daily Task &amp; Workload</h3>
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

                        @if (session('success_workload'))
                            <div
                                class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl mb-6">
                                {{ session('success_workload') }}
                            </div>
                        @endif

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
                                    <input type="number" step="0.5" name="hours_spent" value="4.0" required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Overtime
                                        (Hours)</label>
                                    <input type="number" step="0.5" name="overtime_hours" value="1.5"
                                        required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Work
                                    Date</label>
                                <input type="date" name="log_date" value="{{ date('Y-m-d') }}" required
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
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                                    🧘</div>
                                <div class="space-y-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Daily Subjective Wellbeing Check-In
                                    </h3>
                                    <p class="text-xs text-slate-500">Rate your subjective state on a 1 (Low) to 5 (High)
                                        scale.</p>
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

            <!-- 3. Bottom Row: Blocker & Issue Ticket Form -->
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

    <!-- Live Smartwatch Telemetry Auto-Sync Script (Polls every 3 seconds) -->
    <script>
        async function syncLatestBiometrics() {
            try {
                const res = await fetch('/api/biometrics/latest?user_id={{ Auth::id() }}');
                if (!res.ok) return;
                const data = await res.json();
                if (!data) return;

                const bpm = Number(data.heart_rate_bpm);
                const spo2 = Number(data.spo2 ?? 98);
                const stress = data.stress_level !== null && data.stress_level !== undefined ?
                    Number(data.stress_level) :
                    null;
                const sleepHrs = data.sleep_minutes !== null && data.sleep_minutes !== undefined ?
                    Number((data.sleep_minutes / 60).toFixed(1)) :
                    null;

                document.getElementById('live-bpm').innerText = bpm;
                document.getElementById('live-spo2').innerText = spo2;
                document.getElementById('live-stress').innerText = stress !== null ? stress : '--';
                document.getElementById('live-sleep').innerText = sleepHrs !== null ? sleepHrs.toFixed(1) : '--';

                if (data.sync_timestamp) {
                    const parsedDate = new Date(data.sync_timestamp.replace(' ', 'T'));
                    const formattedTime = isNaN(parsedDate.getTime())
                        ? data.sync_timestamp
                        : parsedDate.toLocaleString([], {
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    document.getElementById('live-last-sync').innerText = 'Last synced: ' + formattedTime;
                }

                const sleepNote = document.getElementById('live-sleep-note');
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
            } catch (err) {
                console.error('Live sync error:', err);
            }
        }

        syncLatestBiometrics();
        setInterval(syncLatestBiometrics, 3000);
    </script>
</x-app-layout>