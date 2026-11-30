<x-app-layout>
    <x-slot name="header">
        <div class="py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Employee Portal
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h2>
            </div>
            <div class="flex items-center">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    Xiaomi Smart Band 9 Active: Live Sync
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Success / Error Alert Banner -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between shadow-sm">
                    <span>✅ {{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                    ⚠️ Sila pastikan semua ruangan borang diisi dengan betul.
                </div>
            @endif

            <!-- AI Wellness Recommendation Banner (Output Python Risk Engine) -->
            @php
                $score = $latestAssessment->calculated_score ?? 20;
                $tier = $latestAssessment->risk_tier ?? 'Low';
                $aiSummary = $latestAssessment->ai_summary ?? 'Skor burnout: 20/100 (Low Risk). Semua indikator berada dalam paras sihat.';
                $recommendations = explode(' | ', $latestAssessment->recommendation ?? 'Keseimbangan kerja dan kesihatan anda berada pada tahap optimum. Teruskan!');
            @endphp

            <div class="bg-gradient-to-r from-indigo-900 via-slate-900 to-slate-800 rounded-2xl p-6 sm:p-8 text-white shadow-lg border border-slate-700">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                            🤖 AI Burnout & Wellness Engine
                        </div>
                        <h3 class="text-xl font-extrabold tracking-tight">{{ $aiSummary }}</h3>
                        <ul class="space-y-1.5 pt-2">
                            @foreach ($recommendations as $rec)
                                <li class="text-xs sm:text-sm text-slate-300 flex items-start gap-2">
                                    <span class="text-emerald-400 font-bold">•</span>
                                    <span>{{ $rec }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/10 text-center min-w-[160px]">
                        <span class="text-xs uppercase tracking-wider text-slate-300 font-bold">AI Risk Score</span>
                        <div class="text-4xl font-black mt-1 {{ $tier === 'High' ? 'text-rose-400' : ($tier === 'Moderate' ? 'text-amber-400' : 'text-emerald-400') }}">
                            {{ number_format($score, 0) }}<span class="text-base text-slate-400">/100</span>
                        </div>
                        <span class="inline-block mt-2 px-3 py-0.5 rounded-full text-xs font-bold {{ $tier === 'High' ? 'bg-rose-500/20 text-rose-300' : ($tier === 'Moderate' ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                            {{ $tier }} Risk
                        </span>
                    </div>
                </div>
            </div>

            <!-- 1. Top Metric Overview Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Burnout Tier -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Burnout Risk Tier</span>
                        <span class="text-base">🛡️</span>
                    </div>
                    <div class="my-3">
                        <span id="live-risk-badge" class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold {{ $tier === 'High' ? 'bg-rose-100 text-rose-800 border border-rose-200' : ($tier === 'Moderate' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                            {{ $tier }} Risk ({{ number_format($score, 0) }}%)
                        </span>
                        <p id="live-risk-desc" class="text-xs text-slate-500 mt-3 font-medium leading-relaxed">{{ $aiSummary }}</p>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-2">
                        <div id="live-risk-bar" class="{{ $tier === 'High' ? 'bg-rose-500' : ($tier === 'Moderate' ? 'bg-amber-500' : 'bg-emerald-500') }} h-2 rounded-full transition-all duration-500" style="width: {{ max($score, 10) }}%"></div>
                    </div>
                </div>

                <!-- Heart Rate -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Heart Rate (Live)</span>
                        <span class="text-base text-rose-500">❤️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-bpm" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">BPM</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Normal baseline range (60–85 BPM)</p>
                </div>

                <!-- SpO2 Blood Oxygen -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Blood Oxygen (SpO2)</span>
                        <span class="text-base text-sky-500">🩸</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-spo2" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">%</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Healthy saturation target (95%–100%)</p>
                </div>

                <!-- Physiological Stress -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Watch Stress Index</span>
                        <span class="text-base text-purple-500">🧠</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-stress" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">/ 100</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Relaxed (1–39) • Moderate (40–69) • High (70+)</p>
                </div>

                <!-- Sleep Duration -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Sleep Recovery</span>
                        <span class="text-base text-indigo-500">🌙</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span id="live-sleep" class="text-3xl font-black text-slate-800 tracking-tight">--</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p id="live-sleep-note" class="text-xs text-emerald-600 font-semibold leading-relaxed">Target met (≥ 7.0 hrs)</p>
                </div>

                <!-- Weekly Overtime (Dynamic from DB) -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black {{ $weeklyOvertime > 8 ? 'text-rose-600' : 'text-amber-600' }} tracking-tight">+{{ number_format($weeklyOvertime, 1) }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Safe threshold quota (&lt; 8 hrs)</p>
                </div>

            </div>

            <!-- 2. Main Interactive Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Task Logging Form -->
                <form action="{{ route('employee.tasks.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
                    @csrf
                    <div>
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-sm">
                                📋
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-extrabold text-slate-800">Log Daily Task & Workload</h3>
                                <p class="text-xs text-slate-500">Record specific tasks and project hours dedicated today.</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Task Title</label>
                                <input type="text" name="task_title" required placeholder="e.g., Code Review & Database Migration" 
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Standard Hours</label>
                                    <input type="number" name="hours_spent" step="0.5" value="4.0" required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Overtime (Hours)</label>
                                    <input type="number" name="overtime_hours" step="0.5" value="1.5" required
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Work Date</label>
                                <input type="date" name="log_date" value="{{ date('Y-m-d') }}" required
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>
                        </div>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-indigo-600/20 transition">
                            Submit Workload Record
                        </button>
                    </div>
                </form>

                <!-- Daily Wellbeing Form -->
                <form action="{{ route('employee.wellbeing.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
                    @csrf
                    <div>
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-6 mb-8">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl shadow-sm">
                                🧘
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-extrabold text-slate-800">Daily Subjective Wellbeing Check-In</h3>
                                <p class="text-xs text-slate-500">Rate your subjective state on a 1 (Low) to 5 (High) scale.</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <!-- Mood Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Mood Level</span>
                                    <span class="text-xs font-extrabold text-indigo-700 bg-indigo-100 px-3 py-1 rounded-lg" id="moodBadge">4 / 5 😊</span>
                                </div>
                                <input type="range" name="mood_level" min="1" max="5" value="4" 
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600" 
                                    oninput="document.getElementById('moodBadge').innerText = this.value + ' / 5 😊'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Very Low)</span>
                                    <span>3 (Neutral)</span>
                                    <span>5 (Great)</span>
                                </div>
                            </div>

                            <!-- Energy Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Energy & Vitality</span>
                                    <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-lg" id="energyBadge">4 / 5 ⚡</span>
                                </div>
                                <input type="range" name="energy_level" min="1" max="5" value="4" 
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600" 
                                    oninput="document.getElementById('energyBadge').innerText = this.value + ' / 5 ⚡'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Drained)</span>
                                    <span>3 (Moderate)</span>
                                    <span>5 (Energized)</span>
                                </div>
                            </div>

                            <!-- Stress Slider -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Workplace Stress Level</span>
                                    <span class="text-xs font-extrabold text-rose-700 bg-rose-100 px-3 py-1 rounded-lg" id="stressBadge">2 / 5 🛡️</span>
                                </div>
                                <input type="range" name="stress_level" min="1" max="5" value="2" 
                                    class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-rose-600" 
                                    oninput="document.getElementById('stressBadge').innerText = this.value + ' / 5 🛡️'">
                                <div class="flex justify-between text-[11px] text-slate-400 font-semibold px-0.5">
                                    <span>1 (Relaxed)</span>
                                    <span>3 (Manageable)</span>
                                    <span>5 (Overwhelmed)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition">
                            Confirm Daily Wellbeing Check-In
                        </button>
                    </div>
                </form>

            </div>

            <!-- 3. Bottom Row: Blocker & Issue Ticket Form -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-8">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl shadow-sm">
                        🚨
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Report Project Blocker or Workload Strain</h3>
                        <p class="text-xs text-slate-500">Flags overload or blockers directly to your manager for task redistribution.</p>
                    </div>
                </div>

                <form action="{{ route('employee.blockers.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Issue Subject / Blocker Summary</label>
                            <input type="text" name="subject" required placeholder="e.g., Blocked on third-party API credentials / Overloaded with multiple sprints" 
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Category</label>
                            <select name="category" class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                <option value="Workload Fatigue / Capacity">Workload Fatigue / Capacity</option>
                                <option value="Technical Blocker">Technical Blocker</option>
                                <option value="Hardware / Smartwatch Connectivity">Hardware / Smartwatch Connectivity</option>
                                <option value="Environment & Tooling">Environment & Tooling</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="py-3 px-8 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-md transition">
                            Submit Blocker Ticket
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Live Smartwatch Telemetry Auto-Sync Script -->
    <script>
        async function syncLatestBiometrics() {
            try {
                const res = await fetch('/api/biometrics/latest');
                if (!res.ok) return;
                const data = await res.json();
                if (!data) return;

                const bpm = data.heart_rate_bpm;
                const spo2 = data.spo2 ?? 98;
                const stress = data.stress_level ?? 30;
                const sleepHrs = (data.sleep_minutes / 60).toFixed(1);

                document.getElementById('live-bpm').innerText = bpm;
                document.getElementById('live-spo2').innerText = spo2;
                document.getElementById('live-stress').innerText = stress;
                document.getElementById('live-sleep').innerText = sleepHrs;

                const sleepNote = document.getElementById('live-sleep-note');
                if (parseFloat(sleepHrs) >= 7.0) {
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