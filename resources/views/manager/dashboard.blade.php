<x-app-layout>
    <x-slot name="header">
        <div class="py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-purple-50 text-purple-700 border border-purple-200">
                    Manager Supervisory Board
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    Team Workload &amp; Capacity Overview
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span>Live Telemetry &amp; Task Sync</span>
                    <span class="text-emerald-300">&bull;</span>
                    <span class="text-emerald-800 font-bold">Refreshed:
                        {{ now('Asia/Kuala_Lumpur')->format('g:i A') }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        $ticketPk = \Illuminate\Support\Facades\Schema::hasColumn('issue_tickets', 'ticket_id') ? 'ticket_id' : 'id';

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
        $maxOtLabel = rtrim(rtrim(number_format($maxOvertime, 1, '.', ''), '0'), '.');

        // Weekly Overtime window starting Monday 12:00 AM (Asia/Kuala_Lumpur) — synced with Employee & HR Dashboards
        $weekStart = \Illuminate\Support\Carbon::now('Asia/Kuala_Lumpur')->startOfWeek(
            \Illuminate\Support\Carbon::MONDAY,
        );

        $weeklyOvertimeByUser = \Illuminate\Support\Facades\DB::table('task_logs')
            ->where('log_date', '>=', $weekStart->toDateString())
            ->select('user_id', \Illuminate\Support\Facades\DB::raw('SUM(overtime_hours) as weekly_ot'))
            ->groupBy('user_id')
            ->pluck('weekly_ot', 'user_id');

        // Map Automated AI results by user_id so cards and table match the AI Triage banner
        $aiByUser = collect($teamAi ?? [])->keyBy('user_id');

        // Count active (in_progress / pending) tasks per employee
        $activeTasksByUser = \DB::table('task_logs')
            ->whereIn('status', ['in_progress', 'pending'])
            ->select('user_id', \DB::raw('COUNT(*) as active_count'))
            ->groupBy('user_id')
            ->pluck('active_count', 'user_id');

        // Fetch employees only (excludes Manager and HR accounts)
        $users = \DB::table('users')->where('role', 'employee')->orderBy('name')->get();

        $members = [];
        $highRiskCount = 0;
        $modRiskCount = 0;
        $lowRiskCount = 0;
        $highOtCount = 0;
        $staffWithTicketsCount = 0;
        $totalOvertime = 0;

        foreach ($users as $u) {
            $latestBio = \DB::table('biometric_logs')->where('user_id', $u->id)->orderByDesc('biometric_id')->first();

            $latestWellbeing = \DB::table('wellbeing_checkins')
                ->where('user_id', $u->id)
                ->orderByDesc('checkin_date')
                ->orderByDesc('updated_at')
                ->first();

            $overtimeHrs = (float) ($weeklyOvertimeByUser[$u->id] ?? 0);
            if ($overtimeHrs >= $maxOvertime) {
                $highOtCount++;
            }

            $activeTasksCount = (int) ($activeTasksByUser[$u->id] ?? 0);
            $openTicketsCount = \DB::table('issue_tickets')->where('user_id', $u->id)->where('status', 'open')->count();
            if ($openTicketsCount > 0) {
                $staffWithTicketsCount++;
            }

            $bpm = $latestBio->heart_rate_bpm ?? null;
            $spo2 = $latestBio->spo2 ?? null;
            $stress = $latestBio->stress_level ?? null;
            $sleepHrs = isset($latestBio->sleep_minutes) ? round($latestBio->sleep_minutes / 60, 1) : null;

            $aiData = $aiByUser->get($u->id);
            $aiScore = $aiData['score'] ?? null;

            if ($aiData) {
                $tier = strtolower($aiData['tier']);
            } else {
                // Fallback evaluation using live HR thresholds if AI data is unavailable
                $tier = 'low';
                if (
                    ($bpm !== null && $bpm >= $maxHr) ||
                    ($spo2 !== null && $spo2 < $minSpo2 - 3) ||
                    ($stress !== null && $stress >= 70) ||
                    ($sleepHrs !== null && $sleepHrs < 5.0) ||
                    $overtimeHrs >= $maxOvertime
                ) {
                    $tier = 'high';
                } elseif (
                    ($bpm !== null && $bpm >= $maxHr - 10) ||
                    ($spo2 !== null && $spo2 < $minSpo2) ||
                    ($stress !== null && $stress >= 40) ||
                    ($sleepHrs !== null && $sleepHrs < 7.0) ||
                    $overtimeHrs >= $maxOvertime / 2
                ) {
                    $tier = 'moderate';
                }
            }

            if ($tier === 'high') {
                $highRiskCount++;
            } elseif ($tier === 'moderate') {
                $modRiskCount++;
            } else {
                $lowRiskCount++;
            }

            $totalOvertime += $overtimeHrs;

            $parts = preg_split('/\s+/', trim($u->name));
            $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));

            $members[] = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'initials' => $initials,
                'overtime' => $overtimeHrs,
                'active_tasks' => $activeTasksCount,
                'bpm' => $bpm,
                'spo2' => $spo2,
                'stress' => $stress,
                'sleep_hrs' => $sleepHrs,
                'last_sync' => $latestBio->sync_timestamp ?? null,
                'wellbeing' => $latestWellbeing,
                'tier' => $tier,
                'ai_score' => $aiScore,
                'open_tickets' => $openTicketsCount,
            ];
        }

        $memberById = collect($members)->keyBy('id');
        $memberCount = count($members);
        $avgOvertime = $memberCount > 0 ? round($totalOvertime / $memberCount, 1) : 0;

        // Recent workload logs submitted by employees
        $recentTasks = \DB::table('task_logs')
            ->join('users', 'task_logs.user_id', '=', 'users.id')
            ->select('task_logs.*', 'users.name as employee_name')
            ->orderByDesc('task_logs.log_date')
            ->orderByDesc('task_logs.created_at')
            ->limit(6)
            ->get();

        // Open blocker & workload tickets
        $openTickets = \DB::table('issue_tickets')
            ->join('users', 'issue_tickets.user_id', '=', 'users.id')
            ->where('issue_tickets.status', 'open')
            ->select(
                "issue_tickets.{$ticketPk} as id",
                'issue_tickets.subject',
                'issue_tickets.category',
                'issue_tickets.created_at',
                'users.name as employee_name',
            )
            ->orderByDesc('issue_tickets.created_at')
            ->get();
    @endphp

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            @if (session('success_manager'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-5 py-3.5 rounded-2xl shadow-sm">
                    {{ session('success_manager') }}
                </div>
            @endif

            <!-- 0. Unified Live Team Search, Risk Filter & Sort Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-3.5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Search by Name or Email -->
                    <div class="flex items-center gap-2.5 flex-1">
                        <input type="text" id="mgr-search-input" oninput="mgrApplyFilter()"
                            placeholder="🔍 Search employee name or email across Triage &amp; Vitals..."
                            class="w-full lg:max-w-md text-xs rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        <select id="mgr-sort-select" onchange="mgrApplyFilter()"
                            class="text-xs font-bold rounded-xl border border-slate-200 bg-slate-50 text-slate-700 px-3 py-2.5 focus:border-indigo-500 transition shrink-0">
                            <option value="name_asc">Sort: Name (A–Z)</option>
                            <option value="risk_desc">Sort: Highest AI Risk</option>
                            <option value="ot_desc">Sort: Highest Weekly OT</option>
                            <option value="tasks_desc">Sort: Most Active Tasks</option>
                        </select>
                    </div>

                    <!-- Filter Status Counter & Reset -->
                    <div class="flex items-center justify-between lg:justify-end gap-3">
                        <span id="mgr-filter-count"
                            class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                            Showing {{ $memberCount }} / {{ $memberCount }} Staff
                        </span>
                        <button type="button" id="mgr-reset-btn" onclick="mgrResetFilter()"
                            class="hidden px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">
                            ↺ Reset
                        </button>
                    </div>
                </div>

                <!-- Risk & Strain Filter Pills + Live HR Policy Badge -->
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span
                            class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mr-1">Filter:</span>
                        <button type="button" data-mgr-tier="all" onclick="mgrSetTier('all')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition">
                            All Staff ({{ $memberCount }})
                        </button>
                        <button type="button" data-mgr-tier="high" onclick="mgrSetTier('high')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition">
                            🔴 High Risk ({{ $highRiskCount }})
                        </button>
                        <button type="button" data-mgr-tier="moderate" onclick="mgrSetTier('moderate')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition">
                            🟡 Moderate ({{ $modRiskCount }})
                        </button>
                        <button type="button" data-mgr-tier="low" onclick="mgrSetTier('low')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">
                            🟢 Low Risk ({{ $lowRiskCount }})
                        </button>
                        <button type="button" data-mgr-tier="ot" onclick="mgrSetTier('ot')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100 transition">
                            ⏱️ OT &ge; {{ $maxOtLabel }}h ({{ $highOtCount }})
                        </button>
                        <button type="button" data-mgr-tier="tickets" onclick="mgrSetTier('tickets')"
                            class="mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                            🚨 Open Tickets ({{ $staffWithTicketsCount }})
                        </button>
                    </div>

                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-slate-50 text-slate-500 border border-slate-200 shrink-0">
                        HR Rules: HR &ge; {{ $maxHr }} BPM &bull; SpO2 &lt; {{ $minSpo2 }}% &bull; OT &ge;
                        {{ $maxOtLabel }}h
                    </span>
                </div>
            </div>

            <!-- Automated AI Team Triage Banner -->
            <div class="bg-white rounded-2xl shadow-sm border border-indigo-200 p-6 space-y-4">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">🤖</span>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800">Automated AI Supervisory Triage</h3>
                            <p class="text-xs text-slate-500">Live native Laravel burnout rankings updated automatically
                                on every wearable sync, check-in, and HR threshold change.</p>
                        </div>
                    </div>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Auto-Sync Active
                    </span>
                </div>

                <div id="mgr-triage-grid" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($teamAi ?? [] as $emp)
                        @php
                            $empActiveTasks = (int) ($activeTasksByUser[$emp['user_id']] ?? 0);
                            $empMeta = $memberById->get($emp['user_id']);
                            $empOvertime = (float) ($empMeta['overtime'] ?? 0);
                            $empEmail = $empMeta['email'] ?? '';
                            $empOpenTickets = (int) ($empMeta['open_tickets'] ?? ($emp['open_tickets'] ?? 0));
                            $needsRelief = $emp['tier'] === 'High' || $empActiveTasks > 0 || $empOpenTickets > 0;
                            $badge = match ($emp['tier']) {
                                'High' => 'bg-rose-100 text-rose-800 border-rose-200',
                                'Moderate' => 'bg-amber-100 text-amber-800 border-amber-200',
                                default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            };
                            $scoreColor = match ($emp['tier']) {
                                'High' => 'text-rose-600',
                                'Moderate' => 'text-amber-600',
                                default => 'text-emerald-600',
                            };
                        @endphp
                        <div class="mgr-triage-card p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-3"
                            data-emp-name="{{ strtolower($emp['name']) }}"
                            data-emp-email="{{ strtolower($empEmail) }}"
                            data-emp-tier="{{ strtolower($emp['tier']) }}"
                            data-emp-score="{{ (float) ($emp['score'] ?? 0) }}" data-emp-ot="{{ $empOvertime }}"
                            data-emp-tasks="{{ $empActiveTasks }}" data-emp-tickets="{{ $empOpenTickets }}">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">{{ $emp['name'] }}</h4>
                                    <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                        <span
                                            class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $badge }}">
                                            {{ $emp['tier'] }} Risk
                                        </span>
                                        <span
                                            class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-slate-600 border border-slate-200">
                                            {{ $empActiveTasks }} Active
                                            {{ $empActiveTasks === 1 ? 'Task' : 'Tasks' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-2xl font-black {{ $scoreColor }}">{{ $emp['score'] }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 block">/ 100 AI</span>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $emp['summary'] }}</p>
                            <div class="pt-2 border-t border-slate-200/70 space-y-2.5">
                                <p class="text-[11px] font-semibold text-indigo-700">
                                    💡 {{ $emp['manager_action'] }}
                                </p>
                                @if ($needsRelief)
                                    <form action="{{ route('manager.relieve', $emp['user_id']) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="w-full py-2 px-3 {{ $emp['tier'] === 'High' || $empActiveTasks > 5 ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white' }} font-bold rounded-xl text-xs shadow-sm transition">
                                            Relieve Tasks ({{ $empActiveTasks }} Active)
                                        </button>
                                    </form>
                                @else
                                    <span
                                        class="inline-flex w-full justify-center py-1.5 px-3 rounded-xl text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Workload Clear
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="mgr-triage-empty"
                    class="hidden p-5 bg-slate-50 border border-slate-200 rounded-xl text-center">
                    <p class="text-xs font-semibold text-slate-500">No employees match the current filter in AI Triage.
                    </p>
                </div>
            </div>

            <!-- 1. Top Department Summary Metric Cards (4 Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Monitored Members -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Monitored Staff</span>
                        <span class="text-base">👥</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-slate-800 tracking-tight">{{ $memberCount }}</span>
                        <span
                            class="text-xs font-bold text-slate-400 uppercase">{{ $memberCount === 1 ? 'Member' : 'Members' }}</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Direct team members active</p>
                </div>

                <!-- High Risk Alert -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Burnout Risk Alerts</span>
                        <span class="text-base text-rose-500">⚠️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-rose-600 tracking-tight">{{ $highRiskCount }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Attention Needed</span>
                    </div>
                    <p
                        class="text-xs {{ $highRiskCount > 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600 font-semibold' }} leading-relaxed">
                        {{ $highRiskCount > 0 ? $highRiskCount . ' member(s) in High Tier' : 'All members within safe limits' }}
                    </p>
                </div>

                <!-- Weekly Overtime Average (Synced with HR max_overtime + Resets Mon 12:00 AM) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Avg Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black {{ $avgOvertime >= $maxOvertime ? 'text-rose-600' : 'text-amber-600' }} tracking-tight">+{{ number_format($avgOvertime, 1) }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Cap: {{ $maxOtLabel }} hrs &bull; Resets Mon 12:00 AM
                    </p>
                </div>

                <!-- Pending Blockers -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Pending Blockers</span>
                        <span class="text-base text-indigo-500">🚨</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black text-slate-800 tracking-tight">{{ $openTickets->count() }}</span>
                        <span
                            class="text-xs font-bold text-slate-400 uppercase">{{ $openTickets->count() === 1 ? 'Open Ticket' : 'Open Tickets' }}</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Requires manager review</p>
                </div>

            </div>

            <!-- 1B. Monthly Task Distribution Chart (Chart.js) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-5">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-extrabold text-slate-800">Monthly Task Distribution</h3>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                Last 6 Months
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Track completed vs. active team tasks month-by-month to spot peak crunch periods at a
                            glance.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <span
                            class="px-3 py-1.5 rounded-xl text-xs font-extrabold bg-amber-50 text-amber-800 border border-amber-200">
                            🔥 Peak Crunch: {{ $monthlyTasks['peak_month'] ?? 'No data yet' }}
                            ({{ $monthlyTasks['peak_count'] ?? 0 }})
                        </span>
                        <span
                            class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">
                            Total: {{ $monthlyTasks['grand_total'] ?? 0 }} Tasks
                        </span>
                    </div>
                </div>

                <div class="relative h-72 w-full">
                    <canvas id="managerMonthlyTaskChart"></canvas>
                </div>
            </div>

            <!-- 2. Team Capacity, Live Biometrics & Wellbeing Board -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div
                    class="p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Active Team Members &amp; Live Vitals</h3>
                        <p class="text-xs text-slate-500">Real-time monitoring combining weekly overtime (cap:
                            {{ $maxOtLabel }}h, resets Monday 12:00 AM), daily wellbeing check-ins, and Xiaomi Band 9
                            Active telemetry.</p>
                    </div>
                    <span id="mgr-table-badge"
                        class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        Showing {{ $memberCount }} Team {{ $memberCount === 1 ? 'Member' : 'Members' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead
                            class="bg-slate-50/70 text-xs uppercase font-bold text-slate-500 tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-4">Team Member</th>
                                <th class="px-4 py-4">Watch Telemetry</th>
                                <th class="px-4 py-4">Wellbeing</th>
                                <th class="px-4 py-4">Weekly OT &amp; Tasks</th>
                                <th class="px-4 py-4">Burnout Risk</th>
                                <th class="px-4 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="mgr-members-tbody" class="divide-y divide-slate-100">
                            @foreach ($members as $m)
                                @php
                                    $hrHigh = $m['bpm'] !== null && $m['bpm'] >= $maxHr;
                                    $spo2Low = ($m['spo2'] ?? 98) < $minSpo2;
                                    $otHigh = $m['overtime'] >= $maxOvertime;
                                @endphp
                                <tr class="mgr-member-row hover:bg-slate-50/70 transition"
                                    data-emp-name="{{ strtolower($m['name']) }}"
                                    data-emp-email="{{ strtolower($m['email']) }}"
                                    data-emp-tier="{{ strtolower($m['tier']) }}"
                                    data-emp-score="{{ (float) ($m['ai_score'] ?? 0) }}"
                                    data-emp-ot="{{ (float) $m['overtime'] }}"
                                    data-emp-tasks="{{ (int) $m['active_tasks'] }}"
                                    data-emp-tickets="{{ (int) $m['open_tickets'] }}">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 font-bold flex items-center justify-center text-xs shadow-sm shrink-0">
                                                {{ $m['initials'] }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $m['name'] }}</p>
                                                <p class="text-xs text-slate-400">{{ $m['email'] }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($m['bpm'] !== null)
                                            <div class="space-y-1 text-xs">
                                                <div class="font-bold text-slate-800">
                                                    <span class="{{ $hrHigh ? 'text-rose-600' : '' }}">
                                                        ❤️ {{ $m['bpm'] }} BPM{{ $hrHigh ? ' ⚠️' : '' }}
                                                    </span>
                                                    &bull;
                                                    <span class="{{ $spo2Low ? 'text-rose-600' : '' }}">
                                                        🩸 {{ $m['spo2'] ?? 98 }}%{{ $spo2Low ? ' ⚠️' : '' }}
                                                    </span>
                                                </div>
                                                <div class="text-slate-400 font-medium">
                                                    🧠 Stress: {{ $m['stress'] ?? '--' }} &bull; 🌙 Sleep:
                                                    {{ $m['sleep_hrs'] !== null ? $m['sleep_hrs'] . 'h' : '--' }}
                                                </div>
                                                @if ($m['last_sync'])
                                                    <div class="text-[11px] text-slate-400">
                                                        🕒
                                                        {{ \Carbon\Carbon::parse($m['last_sync'])->format('M d, g:i A') }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">No watch sync yet</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($m['wellbeing'])
                                            <div class="text-xs space-y-1">
                                                <span class="font-semibold text-slate-700">
                                                    😊 {{ $m['wellbeing']->mood_level }}/5 &bull; ⚡
                                                    {{ $m['wellbeing']->energy_level }}/5
                                                </span>
                                                <div class="text-slate-400">
                                                    🛡️ Stress: {{ $m['wellbeing']->stress_level }}/5
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Not checked in</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div
                                            class="font-bold text-xs {{ $otHigh ? 'text-rose-600' : 'text-slate-800' }}">
                                            +{{ number_format($m['overtime'], 1) }}h / {{ $maxOtLabel }}h OT
                                            {{ $otHigh ? '⚠️' : '' }}
                                        </div>
                                        <div
                                            class="text-[11px] mt-1 font-semibold {{ $m['active_tasks'] > 5 ? 'text-amber-600' : 'text-slate-400' }}">
                                            📋 {{ $m['active_tasks'] }} active
                                            {{ $m['active_tasks'] === 1 ? 'task' : 'tasks' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="space-y-1">
                                            @if ($m['tier'] === 'high')
                                                <span
                                                    class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200 whitespace-nowrap">
                                                    High Risk (Tier 3)
                                                </span>
                                            @elseif ($m['tier'] === 'moderate')
                                                <span
                                                    class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 whitespace-nowrap">
                                                    Moderate Risk (Tier 2)
                                                </span>
                                            @else
                                                <span
                                                    class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap">
                                                    Low Risk (Tier 1)
                                                </span>
                                            @endif
                                            @if ($m['ai_score'] !== null)
                                                <div class="text-[11px] font-semibold text-slate-400">
                                                    AI Score: {{ $m['ai_score'] }}/100
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 text-right whitespace-nowrap">
                                        @if ($m['tier'] === 'high' || $m['open_tickets'] > 0 || $m['active_tasks'] > 0)
                                            <form action="{{ route('manager.relieve', $m['id']) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="px-4 py-2 {{ $m['tier'] === 'high' || $m['open_tickets'] > 0 || $m['active_tasks'] > 5 ? 'bg-rose-600 hover:bg-rose-700 text-white shadow-sm shadow-rose-600/20' : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm shadow-indigo-600/20' }} font-bold rounded-xl text-xs transition">
                                                    Relieve Tasks
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-block px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                ✓ All Clear
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="mgr-table-empty" class="hidden">
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <p class="text-xs font-semibold text-slate-500 mb-2">No team members match your
                                        current filter.</p>
                                    <button type="button" onclick="mgrResetFilter()"
                                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">
                                        Reset Team Filter
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. 2-Column Interactive Row (Synced with Employee Dashboard Layout) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Left Card: Recent Team Workload & Task Logs (With Status Filter) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                                📋
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-extrabold text-slate-800">Recent Team Workload Logs</h3>
                                <p class="text-xs text-slate-500">Latest daily tasks and overtime hours submitted by
                                    employees.</p>
                            </div>
                        </div>

                        @if ($recentTasks->isNotEmpty())
                            <div class="flex items-center gap-1.5">
                                <button type="button" data-log-status="all" onclick="mgrFilterLogs('all')"
                                    class="mgr-log-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-600 text-white transition">
                                    All
                                </button>
                                <button type="button" data-log-status="active" onclick="mgrFilterLogs('active')"
                                    class="mgr-log-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-amber-100 hover:text-amber-800 transition">
                                    Active
                                </button>
                                <button type="button" data-log-status="completed"
                                    onclick="mgrFilterLogs('completed')"
                                    class="mgr-log-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-emerald-100 hover:text-emerald-700 transition">
                                    Done
                                </button>
                            </div>
                        @endif
                    </div>

                    @if ($recentTasks->isEmpty())
                        <p class="text-xs text-slate-400 py-6 text-center">No task records logged yet.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($recentTasks as $task)
                                @php
                                    $logStatus =
                                        ($task->status ?? 'in_progress') === 'completed' ? 'completed' : 'active';
                                @endphp
                                <div class="mgr-log-item p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-4"
                                    data-log-status="{{ $logStatus }}">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h4 class="font-bold text-slate-900 text-sm">{{ $task->task_title }}</h4>
                                            @if ($logStatus === 'completed')
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                    Done
                                                </span>
                                            @else
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                    Active
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500">
                                            Logged by <span
                                                class="font-semibold text-slate-700">{{ $task->employee_name }}</span>
                                            &bull; {{ $task->log_date }}
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span
                                            class="inline-block px-3 py-1 rounded-lg text-xs font-extrabold bg-indigo-100 text-indigo-700">
                                            {{ number_format($task->hours_spent, 1) }}h +
                                            {{ number_format($task->overtime_hours, 1) }}h OT
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <p id="mgr-log-empty" class="hidden text-xs font-semibold text-slate-400 py-6 text-center">
                            No recent workload logs with this status.
                        </p>
                    @endif
                </div>

                <!-- Right Card: Incoming Workload & Blocker Tickets -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                    <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                        <div
                            class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl shadow-sm">
                            🚨
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-lg font-extrabold text-slate-800">Incoming Blocker &amp; Strain Tickets
                            </h3>
                            <p class="text-xs text-slate-500">Open tickets submitted by employees requiring resolution.
                            </p>
                        </div>
                    </div>

                    @if ($openTickets->isEmpty())
                        <div class="p-6 bg-emerald-50/60 border border-emerald-100 rounded-2xl text-center">
                            <p class="text-xs font-bold text-emerald-700">All clear — no open blocker or workload
                                strain tickets.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($openTickets as $ticket)
                                <div
                                    class="p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-2.5 flex-wrap">
                                            <span
                                                class="px-2.5 py-0.5 bg-amber-100 text-amber-800 text-[11px] font-bold rounded-md uppercase tracking-wider">
                                                {{ $ticket->category }}
                                            </span>
                                            <h4 class="font-bold text-slate-900 text-sm">{{ $ticket->subject }}</h4>
                                        </div>
                                        <p class="text-xs text-slate-500">
                                            Submitted by <span
                                                class="font-semibold text-slate-700">{{ $ticket->employee_name }}</span>
                                            &bull; {{ \Carbon\Carbon::parse($ticket->created_at)->diffForHumans() }}
                                        </p>
                                    </div>
                                    <form action="{{ route('manager.tickets.resolve', $ticket->id) }}" method="POST"
                                        class="shrink-0">
                                        @csrf
                                        <button type="submit"
                                            class="py-2.5 px-5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-sm shadow-emerald-600/20 transition">
                                            Mark Resolved
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>

    <!-- Monthly Task Distribution Chart Script -->
    @php
        $chartMonthlyTasks = $monthlyTasks ?? [
            'labels' => [],
            'completed' => [],
            'active' => [],
            'totals' => [],
        ];
    @endphp
    <script>
        (function() {
            const monthlyData = @json($chartMonthlyTasks);

            function renderMonthlyTaskChart() {
                const canvas = document.getElementById('managerMonthlyTaskChart');
                if (!canvas || typeof Chart === 'undefined') return;

                if (canvas._chartInstance) {
                    canvas._chartInstance.destroy();
                }

                canvas._chartInstance = new Chart(canvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: monthlyData.labels,
                        datasets: [{
                                label: 'Completed Tasks',
                                data: monthlyData.completed,
                                backgroundColor: 'rgba(16, 185, 129, 0.85)',
                                borderColor: '#10b981',
                                borderWidth: 1,
                                borderRadius: 6,
                                stack: 'tasks',
                                order: 2
                            },
                            {
                                label: 'In Progress / Pending',
                                data: monthlyData.active,
                                backgroundColor: 'rgba(245, 158, 11, 0.85)',
                                borderColor: '#f59e0b',
                                borderWidth: 1,
                                borderRadius: 6,
                                stack: 'tasks',
                                order: 2
                            },
                            {
                                type: 'line',
                                label: 'Total Workload Trend',
                                data: monthlyData.totals,
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99, 102, 241, 0.12)',
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#6366f1',
                                tension: 0.35,
                                fill: false,
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    color: '#94a3b8',
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    font: {
                                        size: 11,
                                        weight: 'bold'
                                    }
                                }
                            },
                            tooltip: {
                                padding: 10,
                                cornerRadius: 10
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#94a3b8',
                                    font: {
                                        size: 11,
                                        weight: 'bold'
                                    }
                                }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    color: '#94a3b8',
                                    font: {
                                        size: 11
                                    }
                                },
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.16)'
                                }
                            }
                        }
                    }
                });
            }

            function bootMonthlyTaskChart() {
                if (typeof Chart !== 'undefined') {
                    renderMonthlyTaskChart();
                    return;
                }
                const existing = document.getElementById('sehtms-chartjs-cdn');
                if (existing) {
                    existing.addEventListener('load', renderMonthlyTaskChart);
                    return;
                }
                const script = document.createElement('script');
                script.id = 'sehtms-chartjs-cdn';
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js';
                script.onload = renderMonthlyTaskChart;
                document.head.appendChild(script);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bootMonthlyTaskChart);
            } else {
                bootMonthlyTaskChart();
            }
        })();
    </script>

    <!-- Manager Live Team Filter, Sort & Log Filter (Synced with HR Max OT Threshold) -->
    <script>
        let mgrActiveTier = 'all';
        const mgrMaxOt = @json($maxOvertime);

        const mgrTierBaseClasses = {
            all: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition',
            high: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition',
            moderate: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition',
            low: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition',
            ot: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100 transition',
            tickets: 'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition'
        };

        function mgrSetTier(tier) {
            mgrActiveTier = tier;
            document.querySelectorAll('.mgr-tier-btn').forEach((btn) => {
                const key = btn.getAttribute('data-mgr-tier');
                const active = key === tier;
                btn.className = active ?
                    'mgr-tier-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-sm transition' :
                    (mgrTierBaseClasses[key] || mgrTierBaseClasses.all);
            });
            mgrApplyFilter();
        }

        function mgrMatchesElement(el, query) {
            const name = el.dataset.empName || '';
            const email = el.dataset.empEmail || '';
            const tier = el.dataset.empTier || 'low';
            const ot = parseFloat(el.dataset.empOt || '0');
            const tickets = parseInt(el.dataset.empTickets || '0', 10);

            const matchesQuery = !query || name.includes(query) || email.includes(query);
            let matchesTier = true;
            if (mgrActiveTier === 'ot') matchesTier = ot >= mgrMaxOt;
            else if (mgrActiveTier === 'tickets') matchesTier = tickets > 0;
            else if (mgrActiveTier !== 'all') matchesTier = tier === mgrActiveTier;

            return matchesQuery && matchesTier;
        }

        function mgrCompareElements(a, b, sortBy) {
            if (sortBy === 'risk_desc') return parseFloat(b.dataset.empScore || '0') - parseFloat(a.dataset.empScore ||
                '0');
            if (sortBy === 'ot_desc') return parseFloat(b.dataset.empOt || '0') - parseFloat(a.dataset.empOt || '0');
            if (sortBy === 'tasks_desc') return parseInt(b.dataset.empTasks || '0', 10) - parseInt(a.dataset.empTasks ||
                '0', 10);
            return (a.dataset.empName || '').localeCompare(b.dataset.empName || '');
        }

        function mgrApplyFilter() {
            const query = (document.getElementById('mgr-search-input')?.value || '').trim().toLowerCase();
            const sortBy = document.getElementById('mgr-sort-select')?.value || 'name_asc';

            // 1. Filter & sort AI Triage Cards
            const triageGrid = document.getElementById('mgr-triage-grid');
            const triageCards = triageGrid ? Array.from(triageGrid.querySelectorAll('.mgr-triage-card')) : [];
            let visibleTriage = 0;

            triageCards.sort((a, b) => mgrCompareElements(a, b, sortBy));
            triageCards.forEach((card) => {
                triageGrid.appendChild(card);
                const show = mgrMatchesElement(card, query);
                card.classList.toggle('hidden', !show);
                if (show) visibleTriage++;
            });

            const triageEmpty = document.getElementById('mgr-triage-empty');
            if (triageEmpty) triageEmpty.classList.toggle('hidden', triageCards.length === 0 || visibleTriage > 0);

            // 2. Filter & sort Team Vitals Table Rows
            const tbody = document.getElementById('mgr-members-tbody');
            const tableEmpty = document.getElementById('mgr-table-empty');
            const rows = tbody ? Array.from(tbody.querySelectorAll('.mgr-member-row')) : [];
            let visibleRows = 0;

            rows.sort((a, b) => mgrCompareElements(a, b, sortBy));
            rows.forEach((row) => {
                if (tableEmpty) tbody.insertBefore(row, tableEmpty);
                else tbody.appendChild(row);
                const show = mgrMatchesElement(row, query);
                row.classList.toggle('hidden', !show);
                if (show) visibleRows++;
            });

            if (tableEmpty) tableEmpty.classList.toggle('hidden', visibleRows > 0);

            // 3. Update live badges & Reset button visibility
            const isFiltered = query.length > 0 || mgrActiveTier !== 'all' || sortBy !== 'name_asc';
            const resetBtn = document.getElementById('mgr-reset-btn');
            if (resetBtn) resetBtn.classList.toggle('hidden', !isFiltered);

            const countEl = document.getElementById('mgr-filter-count');
            if (countEl) countEl.textContent = `Showing ${visibleRows} / ${rows.length} Staff`;

            const tableBadge = document.getElementById('mgr-table-badge');
            if (tableBadge) {
                tableBadge.textContent = visibleRows === rows.length ?
                    `Showing ${rows.length} Team ${rows.length === 1 ? 'Member' : 'Members'}` :
                    `Filtered: ${visibleRows} of ${rows.length} Members`;
            }
        }

        function mgrResetFilter() {
            const search = document.getElementById('mgr-search-input');
            const sort = document.getElementById('mgr-sort-select');
            if (search) search.value = '';
            if (sort) sort.value = 'name_asc';
            mgrSetTier('all');
        }

        function mgrFilterLogs(status) {
            document.querySelectorAll('.mgr-log-btn').forEach((btn) => {
                const active = btn.getAttribute('data-log-status') === status;
                btn.className = active ?
                    'mgr-log-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-600 text-white transition' :
                    'mgr-log-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition';
            });

            const logs = document.querySelectorAll('.mgr-log-item');
            let visible = 0;
            logs.forEach((item) => {
                const show = status === 'all' || item.dataset.logStatus === status;
                item.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            const emptyEl = document.getElementById('mgr-log-empty');
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
        }

        document.addEventListener('DOMContentLoaded', mgrApplyFilter);
    </script>
</x-app-layout>