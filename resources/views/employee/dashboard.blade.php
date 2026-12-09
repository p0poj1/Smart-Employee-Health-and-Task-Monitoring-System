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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- 1. Top Metric Overview Cards (Live Biometric Telemetry + Risk Tier) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Burnout Tier -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Burnout Risk Tier</span>
                        <span class="text-base">🛡️</span>
                    </div>
                    <div class="my-3">
                        <span id="live-risk-badge" class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Low Risk (Tier 1)
                        </span>
                        <p id="live-risk-desc" class="text-xs text-slate-500 mt-3 font-medium leading-relaxed">Workload & physiological balance optimal.</p>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-2">
                        <div id="live-risk-bar" class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: 25%"></div>
                    </div>
                </div>

                <!-- Heart Rate (Live from Watch) -->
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

                <!-- SpO2 Blood Oxygen (Live from Watch) -->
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

                <!-- Physiological Stress (Live from Watch) -->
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

                <!-- Sleep Duration (Live from Watch) -->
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

                <!-- Weekly Overtime -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-amber-600 tracking-tight">+2.5</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Safe threshold quota (&lt; 8 hrs)</p>
                </div>

            </div>

            <!-- 2. AI COMMAND CENTER (Interactive Briefing + Chat) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- LEFT: AI Daily Briefing Timeline (2 cols) -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-xl">🤖</div>
                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full animate-pulse"></span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">SEHTMS AI Daily Briefing</h3>
                                <p class="text-xs text-slate-500">Personalized plan based on your live vitals</p>
                            </div>
                        </div>
                        <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full">3 Actions Today</span>
                    </div>

                    <div class="space-y-6 relative">
                        <!-- Vertical Timeline Line -->
                        <div class="absolute left-[19px] top-2 bottom-2 w-0.5 bg-slate-200"></div>

                        <!-- Morning Item -->
                        <div class="relative flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-lg z-10 border-4 border-white shadow-sm">💧</div>
                            <div class="flex-1 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-bold text-slate-800 text-sm">Hydration & Focus Check</span>
                                    <span class="text-xs text-slate-400 font-mono">09:00 AM – 11:00 AM</span>
                                </div>
                                <p id="ai-msg-morning" class="text-sm text-slate-600">Your Heart Rate is slightly elevated. <strong class="text-blue-600">Drink 500ml of water</strong> and take 3 deep breaths to lower physiological strain.</p>
                            </div>
                        </div>

                        <!-- Afternoon Item -->
                        <div class="relative flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-lg z-10 border-4 border-white shadow-sm">🚶</div>
                            <div class="flex-1 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-bold text-slate-800 text-sm">Active Recovery Break</span>
                                    <span class="text-xs text-slate-400 font-mono">01:00 PM – 01:20 PM</span>
                                </div>
                                <p id="ai-msg-afternoon" class="text-sm text-slate-600">To counter your <strong class="text-amber-600">Sleep Deficit</strong>, a 20-minute walk outside is recommended to boost afternoon alertness without caffeine.</p>
                            </div>
                        </div>

                        <!-- Evening Item -->
                        <div class="relative flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-lg z-10 border-4 border-white shadow-sm">🌙</div>
                            <div class="flex-1 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-bold text-slate-800 text-sm">Wind Down Protocol</span>
                                    <span class="text-xs text-slate-400 font-mono">06:00 PM Onwards</span>
                                </div>
                                <p id="ai-msg-evening" class="text-sm text-slate-600">Strict log-off recommended. Your Burnout Risk is <strong class="text-red-500">High (Tier 3)</strong>. Avoid screens 1 hour before bed to recover SpO2 and HR baseline.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Interactive AI Chat Widget (1 col) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col h-full">
                    <div class="p-4 border-b border-slate-100 bg-slate-50 rounded-t-2xl">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2">
                            <span class="text-lg">💬</span> Ask SEHTMS AI
                        </h4>
                    </div>
                    
                    <div class="p-4 flex-1 space-y-4 min-h-[200px] max-h-[300px] overflow-y-auto bg-slate-50/50" id="chat-container">
                        <div class="flex gap-2">
                            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-sm shrink-0">🤖</div>
                            <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 text-sm text-slate-700">
                                Hi {{ Auth::user()->name }}! Your stress index is low (20/100), which is great. However, your sleep is very low. How can I help you today?
                            </div>
                        </div>
                    </div>

                    <div class="p-3 border-t border-slate-100 bg-white rounded-b-2xl">
                        <p class="text-[10px] text-slate-400 uppercase font-bold mb-2 tracking-wider">Suggested Questions:</p>
                        <div class="grid grid-cols-1 gap-2">
                            <button onclick="askAI('sleep')" class="text-left text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-3 rounded-lg transition border border-indigo-100">
                                💡 How can I improve my sleep score?
                            </button>
                            <button onclick="askAI('burnout')" class="text-left text-xs bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold py-2 px-3 rounded-lg transition border border-rose-100">
                                ⚠️ Why is my burnout risk high?
                            </button>
                            <button onclick="askAI('hr')" class="text-left text-xs bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold py-2 px-3 rounded-lg transition border border-emerald-100">
                                ❤️ Is my heart rate normal?
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 3. Main Interactive Row (Task Logging + Wellbeing) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Task Logging Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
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

                        <form class="space-y-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Task Title</label>
                                <input type="text" placeholder="e.g., Code Review & Database Migration" 
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Standard Hours</label>
                                    <input type="number" step="0.5" value="4.0" 
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Overtime (Hours)</label>
                                    <input type="number" step="0.5" value="1.5" 
                                        class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Work Date</label>
                                <input type="date" value="{{ date('Y-m-d') }}" 
                                    class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                            </div>
                        </form>
                    </div>

                    <div class="pt-8">
                        <button type="button" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-indigo-600/20 transition">
                            Submit Workload Record
                        </button>
                    </div>
                </div>

                <!-- Daily Wellbeing Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between">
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
                                <input type="range" min="1" max="5" value="4" 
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
                                <input type="range" min="1" max="5" value="4" 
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
                                <input type="range" min="1" max="5" value="2" 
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
                        <button type="button" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-emerald-600/20 transition">
                            Confirm Daily Wellbeing Check-In
                        </button>
                    </div>
                </div>

            </div>

            <!-- 4. Bottom Row: Blocker & Issue Ticket Form -->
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

                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Issue Subject / Blocker Summary</label>
                            <input type="text" placeholder="e.g., Blocked on third-party API credentials / Overloaded with multiple sprints" 
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Category</label>
                            <select class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 bg-slate-50 transition">
                                <option>Workload Fatigue / Capacity</option>
                                <option>Technical Blocker</option>
                                <option>Hardware / Smartwatch Connectivity</option>
                                <option>Environment & Tooling</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="button" class="py-3 px-8 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-md transition">
                            Submit Blocker Ticket
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- AI Chat Script + Live Biometric Sync -->
    <script>
        // ========== AI CHAT WIDGET ==========
        function askAI(topic) {
            const container = document.getElementById('chat-container');
            let userQ = "", aiA = "";

            if(topic === 'sleep') {
                userQ = "How can I improve my sleep score?";
                aiA = "Based on your data, you have a sleep deficit. Try to avoid screens after 10 PM and keep your room cool (18–20°C). Your SpO2 is good, so focus on duration tonight!";
            } else if(topic === 'burnout') {
                userQ = "Why is my burnout risk high?";
                aiA = "Your Burnout Risk is Tier 3 (High) primarily because of your Weekly Overtime combined with low Sleep Recovery. Your body isn't recovering from the workload.";
            } else if(topic === 'hr') {
                userQ = "Is my heart rate normal?";
                aiA = "Your current HR is elevated. For a resting state, normal is 60–85 BPM. It might be due to stress or caffeine. Try the 4-7-8 breathing technique.";
            }

            container.innerHTML += `
                <div class="flex gap-2 flex-row-reverse">
                    <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-sm shrink-0">👤</div>
                    <div class="bg-indigo-600 text-white p-3 rounded-2xl rounded-tr-none shadow-sm text-sm">${userQ}</div>
                </div>
            `;

            setTimeout(() => {
                container.innerHTML += `
                    <div class="flex gap-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-sm shrink-0">🤖</div>
                        <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 text-sm text-slate-700">${aiA}</div>
                    </div>
                `;
                container.scrollTop = container.scrollHeight;
            }, 600);
        }

        // ========== LIVE SMARTWATCH TELEMETRY SYNC ==========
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

                // Update sleep status text
                const sleepNote = document.getElementById('live-sleep-note');
                if (parseFloat(sleepHrs) >= 7.0) {
                    sleepNote.innerText = 'Target met (≥ 7.0 hrs)';
                    sleepNote.className = 'text-xs text-emerald-600 font-semibold leading-relaxed';
                } else {
                    sleepNote.innerText = 'Sleep deficit (< 7.0 hrs)';
                    sleepNote.className = 'text-xs text-amber-600 font-semibold leading-relaxed';
                }

                // Dynamically update Burnout Risk Tier + AI Briefing messages
                const badge = document.getElementById('live-risk-badge');
                const desc = document.getElementById('live-risk-desc');
                const bar = document.getElementById('live-risk-bar');
                const msgMorning = document.getElementById('ai-msg-morning');
                const msgAfternoon = document.getElementById('ai-msg-afternoon');
                const msgEvening = document.getElementById('ai-msg-evening');

                if (bpm > 100 || stress >= 70 || parseFloat(sleepHrs) < 5.0) {
                    badge.innerText = 'High Risk (Tier 3)';
                    badge.className = 'inline-block px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200';
                    desc.innerText = 'Elevated physiological strain detected from watch.';
                    bar.className = 'bg-rose-500 h-2 rounded-full transition-all duration-500';
                    bar.style.width = '85%';
                    // Update AI briefing for high risk
                    msgMorning.innerHTML = `Your Heart Rate is <strong class="text-rose-600">${bpm} BPM</strong> (critical). <strong class="text-blue-600">Stop work immediately</strong>, drink water, and do 5 minutes of box breathing.`;
                    msgAfternoon.innerHTML = `Skip your next meeting. Your stress index is <strong class="text-amber-600">${stress}/100</strong>. A 30-minute outdoor walk is medically recommended.`;
                    msgEvening.innerHTML = `STRICT log-off required. Your Burnout Risk is <strong class="text-red-500">Tier 3</strong>. No screens after 8 PM — your body needs full recovery tonight.`;
                } else if (bpm > 85 || stress >= 40 || parseFloat(sleepHrs) < 7.0) {
                    badge.innerText = 'Moderate Risk (Tier 2)';
                    badge.className = 'inline-block px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200';
                    desc.innerText = 'Mild fatigue/stress detected—monitor recovery.';
                    bar.className = 'bg-amber-500 h-2 rounded-full transition-all duration-500';
                    bar.style.width = '55%';
                    msgMorning.innerHTML = `Your Heart Rate is <strong class="text-amber-600">${bpm} BPM</strong> (slightly elevated). <strong class="text-blue-600">Drink 500ml of water</strong> and take 3 deep breaths.`;
                    msgAfternoon.innerHTML = `To counter your <strong class="text-amber-600">Sleep Deficit (${sleepHrs} hrs)</strong>, a 20-minute walk outside is recommended to boost afternoon alertness.`;
                    msgEvening.innerHTML = `Wind down by 7 PM. Your Burnout Risk is <strong class="text-amber-600">Moderate (Tier 2)</strong>. Avoid caffeine after 3 PM to improve tonight's sleep.`;
                } else {
                    badge.innerText = 'Low Risk (Tier 1)';
                    badge.className = 'inline-block px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
                    desc.innerText = 'Workload & physiological balance optimal.';
                    bar.className = 'bg-emerald-500 h-2 rounded-full transition-all duration-500';
                    bar.style.width = '25%';
                    msgMorning.innerHTML = `Your Heart Rate is a healthy <strong class="text-emerald-600">${bpm} BPM</strong>. <strong class="text-blue-600">Keep hydrating</strong> — you're in great shape today!`;
                    msgAfternoon.innerHTML = `Your stress index is low (<strong class="text-emerald-600">${stress}/100</strong>). Use this energy for your most challenging task of the day.`;
                    msgEvening.innerHTML = `Maintain your current routine. Your Burnout Risk is <strong class="text-emerald-600">Low (Tier 1)</strong>. Keep up the excellent work-life balance!`;
                }
            } catch (err) {
                console.error('Live sync error:', err);
            }
        }

        // Run immediately on page load, then every 3 seconds
        syncLatestBiometrics();
        setInterval(syncLatestBiometrics, 3000);
    </script>
</x-app-layout>