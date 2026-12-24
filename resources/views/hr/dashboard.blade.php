<x-app-layout>
    <x-slot name="header">
        <div class="py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-rose-50 text-rose-700 border border-rose-200">
                    Executive HR &amp; Governance
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    Organization Health &amp; Policy Governance
                </h2>
            </div>
            <div class="flex items-center">
                <div
                    class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 shadow-sm">
                    Logged in as: <strong class="text-slate-800">{{ Auth::user()->name }}</strong>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        // 1. Load saved Global Risk Thresholds (or defaults) + last modified time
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

        $thresholdUpdatedAt = file_exists($thresholdFile)
            ? \Carbon\Carbon::createFromTimestamp(filemtime($thresholdFile), 'Asia/Kuala_Lumpur')->format(
                'M d, Y g:i A',
            )
            : null;

        // 2. Employee Drill-Down Filter (Employees Only)
        $allUsers = \DB::table('users')->where('role', 'employee')->orderBy('name')->get();
        $selectedUserId = request('user_id');
        $selectedUser = $selectedUserId ? $allUsers->firstWhere('id', (int) $selectedUserId) : null;
        $scopeLabel = $selectedUser ? $selectedUser->name : 'All Employees (Organization-Wide)';

        // 3. Organization-wide Risk Evaluation & Device Status (Synced with Automated Laravel AI)
        $aiTeamByUser = collect($aiBriefing['team'] ?? [])->keyBy('user_id');

        $perUser = \DB::table('users')
            ->where('users.role', 'employee')
            ->leftJoin('biometric_logs', 'users.id', '=', 'biometric_logs.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                \DB::raw('COUNT(biometric_logs.biometric_id) as log_count'),
                \DB::raw('MAX(biometric_logs.sync_timestamp) as last_sync'),
                \DB::raw('AVG(biometric_logs.heart_rate_bpm) as avg_hr'),
                \DB::raw('AVG(biometric_logs.spo2) as avg_spo2'),
                \DB::raw('AVG(biometric_logs.stress_level) as avg_stress'),
                \DB::raw('AVG(biometric_logs.sleep_minutes) / 60 as avg_sleep'),
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('users.name')
            ->get();

        // Weekly Overtime scoped from Monday 12:00 AM (Asia/Kuala_Lumpur) — matches Employee & Manager portals
        $weekStart = \Illuminate\Support\Carbon::now('Asia/Kuala_Lumpur')->startOfWeek(
            \Illuminate\Support\Carbon::MONDAY,
        );

        $overtimeByUser = \DB::table('task_logs')
            ->where('log_date', '>=', $weekStart->toDateString())
            ->select('user_id', \DB::raw('SUM(overtime_hours) as total_ot'))
            ->groupBy('user_id')
            ->pluck('total_ot', 'user_id');

        $activeTasksByUser = \DB::table('task_logs')
            ->whereIn('status', ['in_progress', 'pending'])
            ->select('user_id', \DB::raw('COUNT(*) as active_count'))
            ->groupBy('user_id')
            ->pluck('active_count', 'user_id');

        $openTicketsByUser = \DB::table('issue_tickets')
            ->where('status', 'open')
            ->select('user_id', \DB::raw('COUNT(*) as open_count'))
            ->groupBy('user_id')
            ->pluck('open_count', 'user_id');

        $low = $med = $high = 0;
        $pairedCount = 0;
        $totalOrgOvertime = 0;
        $selectedUserTier = null;
        $selectedUserAiScore = null;
        $staffGovernance = [];

        foreach ($perUser as $u) {
            if ($u->log_count > 0) {
                $pairedCount++;
            }
            $userOt = (float) ($overtimeByUser[$u->id] ?? 0);
            $totalOrgOvertime += $userOt;

            $aiEmp = $aiTeamByUser->get($u->id);

            if ($aiEmp) {
                $aiTierLower = strtolower($aiEmp['tier']);
                $tier = $aiTierLower === 'moderate' ? 'med' : $aiTierLower;
            } else {
                $tier = 'low';
                if (
                    ($u->avg_hr !== null && $u->avg_hr >= $maxHr) ||
                    ($u->avg_spo2 !== null && $u->avg_spo2 < $minSpo2 - 3) ||
                    ($u->avg_stress !== null && $u->avg_stress >= 70) ||
                    ($u->avg_sleep !== null && $u->avg_sleep < 5.0) ||
                    $userOt >= $maxOvertime
                ) {
                    $tier = 'high';
                } elseif (
                    ($u->avg_hr !== null && $u->avg_hr >= $maxHr - 10) ||
                    ($u->avg_spo2 !== null && $u->avg_spo2 < $minSpo2) ||
                    ($u->avg_stress !== null && $u->avg_stress >= 40) ||
                    ($u->avg_sleep !== null && $u->avg_sleep < 7.0) ||
                    $userOt >= $maxOvertime / 2
                ) {
                    $tier = 'med';
                }
            }

            if ($tier === 'high') {
                $high++;
            } elseif ($tier === 'med') {
                $med++;
            } else {
                $low++;
            }

            if ($selectedUser && (int) $u->id === (int) $selectedUser->id) {
                $selectedUserTier = $tier;
                $selectedUserAiScore = $aiEmp['score'] ?? null;
            }

            // Whole-number days since last sync (fixes Carbon 3 floating-point decimals)
            $daysSinceSync = $u->last_sync
                ? (int) floor(
                    \Carbon\Carbon::parse($u->last_sync, 'Asia/Kuala_Lumpur')->diffInDays(
                        now('Asia/Kuala_Lumpur'),
                        true,
                    ),
                )
                : null;

            $staffGovernance[] = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'log_count' => (int) $u->log_count,
                'last_sync' => $u->last_sync,
                'days_since_sync' => $daysSinceSync,
                'weekly_ot' => $userOt,
                'active_tasks' => (int) ($activeTasksByUser[$u->id] ?? 0),
                'open_tickets' => (int) ($openTicketsByUser[$u->id] ?? 0),
                'tier' => $tier,
                'ai_score' => $aiEmp['score'] ?? null,
            ];
        }

        $avgOvertimeOrg = count($perUser) > 0 ? round($totalOrgOvertime / count($perUser), 1) : 0;
        $riskData = [$low, $med, $high];

        // 4. Filtered Biometric Trends (HR, SpO2, Sleep, Stress) + Latest Sync Timestamp
        $bioQuery = \DB::table('biometric_logs')->select(
            \DB::raw('DATE(sync_timestamp) as log_date'),
            \DB::raw('ROUND(AVG(heart_rate_bpm), 1) as avg_hr'),
            \DB::raw('ROUND(AVG(spo2), 1) as avg_spo2'),
            \DB::raw('ROUND(AVG(stress_level), 1) as avg_stress'),
            \DB::raw('ROUND(AVG(sleep_minutes) / 60, 1) as avg_sleep'),
        );

        $latestSyncQuery = \DB::table('biometric_logs');

        if ($selectedUser) {
            $bioQuery->where('user_id', $selectedUser->id);
            $latestSyncQuery->where('user_id', $selectedUser->id);
        }

        $latestDataSync = $latestSyncQuery->max('sync_timestamp');
        $logs = $bioQuery->groupBy('log_date')->orderBy('log_date')->get();

        $labels = $logs->pluck('log_date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))->values()->all();
        $hrData = $logs->pluck('avg_hr')->map(fn($v) => $v !== null ? (float) $v : null)->values()->all();
        $spo2Data = $logs->pluck('avg_spo2')->map(fn($v) => $v !== null ? (float) $v : null)->values()->all();
        $stressData = $logs->pluck('avg_stress')->map(fn($v) => $v !== null ? (float) $v : null)->values()->all();
        $sleepData = $logs->pluck('avg_sleep')->map(fn($v) => $v !== null ? (float) $v : null)->values()->all();

        // 5. Filtered Historical Workload & Overtime Breakdown (task_logs)
        $taskQuery = \DB::table('task_logs')->select(
            'log_date',
            \DB::raw('ROUND(SUM(hours_spent), 1) as std_hours'),
            \DB::raw('ROUND(SUM(overtime_hours), 1) as ot_hours'),
        );

        if ($selectedUser) {
            $taskQuery->where('user_id', $selectedUser->id);
        }

        $taskLogs = $taskQuery->groupBy('log_date')->orderBy('log_date')->get();
        $taskLabels = $taskLogs
            ->pluck('log_date')
            ->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))
            ->values()
            ->all();
        $stdHours = $taskLogs->pluck('std_hours')->map(fn($v) => (float) $v)->values()->all();
        $otHours = $taskLogs->pluck('ot_hours')->map(fn($v) => (float) $v)->values()->all();

        // 6. Filtered Subjective Wellbeing Profile (wellbeing_checkins)
        $wbQuery = \DB::table('wellbeing_checkins')->select(
            \DB::raw('ROUND(AVG(mood_level), 1) as avg_mood'),
            \DB::raw('ROUND(AVG(energy_level), 1) as avg_energy'),
            \DB::raw('ROUND(AVG(stress_level), 1) as avg_work_stress'),
        );

        if ($selectedUser) {
            $wbQuery->where('user_id', $selectedUser->id);
        }

        $wb = $wbQuery->first();
        $wellbeingData = [
            (float) ($wb->avg_mood ?? 0),
            (float) ($wb->avg_energy ?? 0),
            (float) ($wb->avg_work_stress ?? 0),
        ];

        // 7. Live Organization Health Score & Trend Deltas (100 - AI Burnout Score)
        $scopedEmployeeCount = $selectedUser ? 1 : count($perUser);
        $dataDaysCount = count($labels);

        if ($selectedUser && $selectedUserAiScore !== null) {
            $orgHealthScore = (int) max(0, min(100, 100 - (int) $selectedUserAiScore));
        } elseif (!$selectedUser && isset($aiBriefing['health_score'])) {
            $orgHealthScore = (int) $aiBriefing['health_score'];
        } else {
            if ($selectedUser) {
                $orgHealthScore = match ($selectedUserTier) {
                    'high' => 25,
                    'med' => 50,
                    default => 85,
                };
            } else {
                $totalEmp = max(1, count($perUser));
                $orgHealthScore = (int) round(($low * 85 + $med * 50 + $high * 25) / $totalEmp);
            }
        }

        $ringRadius = 26;
        $ringCircumference = round(2 * pi() * $ringRadius, 2);
        $ringOffset = round($ringCircumference * (1 - $orgHealthScore / 100), 2);
        $ringColor = $orgHealthScore >= 61 ? '#10b981' : ($orgHealthScore >= 31 ? '#f59e0b' : '#e11d48');
        $scoreTextClass =
            $orgHealthScore >= 61 ? 'text-emerald-600' : ($orgHealthScore >= 31 ? 'text-amber-600' : 'text-rose-600');
        $healthStatusLabel = $orgHealthScore >= 61 ? 'Healthy' : ($orgHealthScore >= 31 ? 'Moderate' : 'At Risk');

        // Period-over-period biometric trend comparison
        $hrDelta = $sleepDelta = $stressDelta = null;
        if ($logs->count() >= 2) {
            $mid = (int) floor($logs->count() / 2);
            $prevSlice = $logs->slice(0, $mid);
            $currSlice = $logs->slice($mid);

            $calcDelta = function ($curr, $prev) {
                if ($curr === null || $prev === null || (float) $prev == 0.0) {
                    return null;
                }
                return round((((float) $curr - (float) $prev) / (float) $prev) * 100, 1);
            };

            $hrDelta = $calcDelta(
                $currSlice->pluck('avg_hr')->filter(fn($v) => $v !== null)->avg(),
                $prevSlice->pluck('avg_hr')->filter(fn($v) => $v !== null)->avg(),
            );
            $sleepDelta = $calcDelta(
                $currSlice->pluck('avg_sleep')->filter(fn($v) => $v !== null)->avg(),
                $prevSlice->pluck('avg_sleep')->filter(fn($v) => $v !== null)->avg(),
            );
            $stressDelta = $calcDelta(
                $currSlice->pluck('avg_stress')->filter(fn($v) => $v !== null)->avg(),
                $prevSlice->pluck('avg_stress')->filter(fn($v) => $v !== null)->avg(),
            );
        }

        $defaultPdfFilename = 'HR_Health_Report_' . trim(preg_replace('/[^a-z0-9]+/i', '_', $scopeLabel), '_') . '.pdf';
        $pdfAlertLine = "Organization Alert: {$high} employee(s) currently in High Risk (Tier 3) | Rules: HR >= {$maxHr} BPM, SpO2 < {$minSpo2}%, Weekly OT >= {$maxOtLabel} hrs";
    @endphp

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- 1. Top Organization Health Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Total Staff -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Monitored Staff</span>
                        <span class="text-base">👥</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-slate-800 tracking-tight">{{ count($perUser) }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Employees</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Active team members tracked</p>
                </div>

                <!-- High Risk Alerts -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Burnout Risk Alerts</span>
                        <span class="text-base text-rose-500">🚨</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-rose-600 tracking-tight">{{ $high }}</span>
                        <span
                            class="text-xs font-bold text-slate-400 uppercase">{{ $high === 1 ? 'Case' : 'Cases' }}</span>
                    </div>
                    <p
                        class="text-xs {{ $high > 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600 font-semibold' }} leading-relaxed">
                        {{ $high > 0 ? 'Requires management intervention' : 'All staff within safe thresholds' }}
                    </p>
                </div>

                <!-- Avg Weekly Overtime (Resets Monday 12:00 AM MYT) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Avg Weekly Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black {{ $avgOvertimeOrg >= $maxOvertime ? 'text-rose-600' : 'text-amber-600' }} tracking-tight">
                            +{{ number_format($avgOvertimeOrg, 1) }}
                        </span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Cap: {{ $maxOtLabel }} hrs &bull; Resets Mon 12:00 AM
                    </p>
                </div>

                <!-- Synced Telemetry Coverage -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Wearable Telemetry</span>
                        <span class="text-base text-indigo-500">⌚</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-indigo-600 tracking-tight">{{ $pairedCount }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">/ {{ count($perUser) }} Synced</span>
                    </div>
                    <p class="text-xs text-emerald-600 font-semibold leading-relaxed">Health Connect Webhook Active</p>
                </div>

            </div>

            <!-- Automated Executive AI Briefing -->
            @if (!empty($aiBriefing))
                <div
                    class="bg-white rounded-2xl shadow-sm border border-rose-200 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl shrink-0">
                            🤖
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base font-extrabold text-slate-800">Automated Executive AI Briefing</h3>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    ● Native Laravel AI Engine
                                </span>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">{{ $aiBriefing['headline'] }}</p>
                            <p class="text-xs text-slate-500">{{ $aiBriefing['policy_advice'] }}</p>
                        </div>
                    </div>
                    <div
                        class="flex items-center gap-4 shrink-0 bg-slate-50 px-5 py-3 rounded-xl border border-slate-200">
                        <div class="text-center">
                            <span class="text-xl font-black text-rose-600 block">{{ $aiBriefing['high'] }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">High</span>
                        </div>
                        <div class="h-8 w-px bg-slate-200"></div>
                        <div class="text-center">
                            <span class="text-xl font-black text-amber-600 block">{{ $aiBriefing['moderate'] }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Mod</span>
                        </div>
                        <div class="h-8 w-px bg-slate-200"></div>
                        <div class="text-center">
                            <span class="text-xl font-black text-emerald-600 block">{{ $aiBriefing['low'] }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Low</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 2. HR Analytics Filter Bar & Deep-Dive Charts -->
            <div id="hr-analytics-section" class="space-y-6 scroll-mt-6">
                <!-- Employee Filter Bar -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-extrabold text-slate-800">Analytics Scope: {{ $scopeLabel }}</h3>
                            @if ($selectedUserTier === 'high')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    High Risk (Tier
                                    3){{ $selectedUserAiScore !== null ? " • AI: {$selectedUserAiScore}/100" : '' }}
                                </span>
                            @elseif ($selectedUserTier === 'med')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Moderate Risk (Tier
                                    2){{ $selectedUserAiScore !== null ? " • AI: {$selectedUserAiScore}/100" : '' }}
                                </span>
                            @elseif ($selectedUserTier === 'low')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Low Risk (Tier
                                    1){{ $selectedUserAiScore !== null ? " • AI: {$selectedUserAiScore}/100" : '' }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">
                            Filter all charts and PDF/CSV reports by an individual employee or view organization-wide
                            averages.
                            @if ($latestDataSync)
                                <span class="font-semibold text-slate-600">&bull; Latest data:
                                    {{ \Carbon\Carbon::parse($latestDataSync)->format('M d, g:i A') }}</span>
                            @endif
                        </p>
                    </div>

                    <form method="GET" action="{{ route('hr.dashboard') }}" class="flex items-center gap-3">
                        <label for="user_id"
                            class="text-xs font-bold text-slate-500 uppercase tracking-wider shrink-0">View
                            Staff:</label>
                        <select id="user_id" name="user_id" onchange="this.form.submit()"
                            class="text-sm font-semibold rounded-xl border border-slate-200 px-4 py-2.5 bg-slate-50 text-slate-800 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition">
                            <option value="">All Employees (Org-Wide)</option>
                            @foreach ($allUsers as $emp)
                                <option value="{{ $emp->id }}"
                                    {{ (string) $selectedUserId === (string) $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }} ({{ $emp->email }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Chart Row 1: Biometrics -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Heart Rate &amp; SpO2 Trends</h3>
                        <p class="text-xs text-slate-500 mb-4">Live watch telemetry averages &mdash;
                            {{ $scopeLabel }}</p>
                        <canvas id="trendChart" height="220"></canvas>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Sleep Recovery vs. Watch Stress Index
                        </h3>
                        <p class="text-xs text-slate-500 mb-4">Correlating rest hours against Band 9 Active stress
                            scores</p>
                        <canvas id="sleepStressChart" height="220"></canvas>
                    </div>
                </div>

                <!-- Chart Row 2: Workload & Wellbeing -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Workload &amp; Overtime Breakdown</h3>
                        <p class="text-xs text-slate-500 mb-4">Historical standard vs. overtime hours logged in
                            task_logs</p>
                        <canvas id="workloadChart" height="220"></canvas>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Subjective Wellbeing Profile (1&ndash;5
                            Scale)</h3>
                        <p class="text-xs text-slate-500 mb-4">Average self-reported Mood, Energy, and Workplace Stress
                        </p>
                        <div class="max-w-xs mx-auto">
                            <canvas id="wellbeingChart" height="220"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Chart Row 3: Org Risk Distribution + Export Panel -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-800 mb-1">Organization Burnout Risk
                                Distribution
                            </h3>
                            <p class="text-xs text-slate-500 mb-4">All monitored employees grouped by automated AI risk
                                tier
                            </p>
                        </div>
                        <div class="max-w-xs mx-auto w-full my-auto">
                            <canvas id="riskChart" height="220"></canvas>
                        </div>
                    </div>

                    <!-- High Risk Alerts + Enhanced Export Card -->
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between space-y-5">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">📊</span>
                                <div>
                                    <h4 class="text-base font-extrabold text-slate-800">Executive Health Report Exports
                                    </h4>
                                    <p class="text-xs text-slate-500">Exports automatically reflect your selected
                                        filter: <strong>{{ $scopeLabel }}</strong></p>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-xl {{ $high > 0 ? 'bg-rose-50 border border-rose-200' : 'bg-emerald-50 border border-emerald-200' }}">
                                <p class="text-xs font-bold {{ $high > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                    {{ $high > 0 ? "⚠️ {$high} employee(s) currently exceed High Risk (Tier 3) thresholds." : '✅ Zero employees currently in High Risk (Tier 3).' }}
                                </p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Active Rules: HR &ge; {{ $maxHr }} BPM &bull; SpO2 &lt;
                                    {{ $minSpo2 }}% &bull; Weekly OT &ge;
                                    {{ $maxOtLabel }} hrs
                                </p>
                            </div>

                            <div class="space-y-3 pt-1">
                                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    📋 What's Included in the Report
                                </p>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs text-slate-600">
                                    <li class="flex items-center gap-1.5"><span
                                            class="text-emerald-600 font-bold">✓</span> Heart Rate &amp; SpO2 trends
                                    </li>
                                    <li class="flex items-center gap-1.5"><span
                                            class="text-emerald-600 font-bold">✓</span> Sleep vs. Watch Stress index
                                    </li>
                                    <li class="flex items-center gap-1.5"><span
                                            class="text-emerald-600 font-bold">✓</span> Workload &amp; Overtime
                                        breakdown</li>
                                    <li class="flex items-center gap-1.5"><span
                                            class="text-emerald-600 font-bold">✓</span> Wellbeing radar + Risk tiers
                                    </li>
                                </ul>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                        👥 {{ $scopedEmployeeCount }}
                                        {{ $scopedEmployeeCount === 1 ? 'Employee' : 'Employees' }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                        📅 {{ $dataDaysCount }} {{ $dataDaysCount === 1 ? 'Data Day' : 'Data Days' }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                        🕒
                                        {{ $latestDataSync ? \Carbon\Carbon::parse($latestDataSync)->format('M d, g:i A') : 'No sync yet' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Organization Health Score Ring + Trend Comparison -->
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                        📈 {{ $selectedUser ? 'Employee' : 'Organization' }} Health Score
                                    </p>
                                    <span class="text-[11px] font-medium text-slate-400">vs. prior logged days</span>
                                </div>

                                <div class="flex items-center justify-between gap-6">
                                    <div class="flex items-center gap-3">
                                        <div class="relative w-16 h-16 flex items-center justify-center shrink-0">
                                            <svg class="w-16 h-16 -rotate-90" viewBox="0 0 64 64">
                                                <circle cx="32" cy="32" r="{{ $ringRadius }}"
                                                    stroke="#e2e8f0" stroke-width="6" fill="none" />
                                                <circle cx="32" cy="32" r="{{ $ringRadius }}"
                                                    stroke="{{ $ringColor }}" stroke-width="6"
                                                    stroke-linecap="round" fill="none"
                                                    stroke-dasharray="{{ $ringCircumference }}"
                                                    stroke-dashoffset="{{ $ringOffset }}" />
                                            </svg>
                                            <span
                                                class="absolute inset-0 flex items-center justify-center text-base font-black {{ $scoreTextClass }}">
                                                {{ $orgHealthScore }}
                                            </span>
                                        </div>
                                        <div class="text-xs">
                                            <p class="font-bold text-slate-800">{{ $healthStatusLabel }}</p>
                                            <p class="text-[11px] text-slate-400">out of 100</p>
                                        </div>
                                    </div>

                                    <div class="flex-1 max-w-[210px] space-y-1.5 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Avg Heart Rate</span>
                                            @if ($hrDelta !== null)
                                                <span
                                                    class="font-bold {{ $hrDelta <= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $hrDelta > 0 ? '↑' : ($hrDelta < 0 ? '↓' : '→') }}{{ abs($hrDelta) }}%
                                                </span>
                                            @else
                                                <span class="font-semibold text-slate-400">—</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Sleep Quality</span>
                                            @if ($sleepDelta !== null)
                                                <span
                                                    class="font-bold {{ $sleepDelta >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $sleepDelta > 0 ? '↑' : ($sleepDelta < 0 ? '↓' : '→') }}{{ abs($sleepDelta) }}%
                                                </span>
                                            @else
                                                <span class="font-semibold text-slate-400">—</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Stress Levels</span>
                                            @if ($stressDelta !== null)
                                                <span
                                                    class="font-bold {{ $stressDelta <= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $stressDelta > 0 ? '↑' : ($stressDelta < 0 ? '↓' : '→') }}{{ abs($stressDelta) }}%
                                                </span>
                                            @else
                                                <span class="font-semibold text-slate-400">—</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Last Generated Report Card -->
                            <div class="pt-4 border-t border-slate-100 space-y-2">
                                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    📄 Last Generated Report
                                </p>
                                <div
                                    class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span
                                            class="px-2 py-1 rounded-md text-[10px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200 shrink-0">
                                            PDF
                                        </span>
                                        <div class="min-w-0">
                                            <p id="lastReportFilename"
                                                class="text-xs font-bold text-slate-800 truncate">
                                                {{ $defaultPdfFilename }}
                                            </p>
                                            <p id="lastReportMeta" class="text-[11px] text-slate-500">
                                                Ready to export &bull; 2 pages
                                            </p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span id="lastReportStatus"
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                    ✓ Ready
                                                </span>
                                                <span id="lastReportPages"
                                                    class="text-[10px] font-semibold text-slate-400">
                                                    2 pages (A4 Landscape)
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="exportPDF()" title="Download PDF Report"
                                        class="p-2 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-white border border-transparent hover:border-slate-200 transition shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-3 pt-4 border-t border-slate-100">
                            <button type="button" onclick="exportPDF()"
                                class="w-full sm:flex-1 py-3 px-5 bg-rose-600 hover:bg-rose-700 active:scale-[0.99] text-white text-xs font-bold rounded-xl transition shadow-sm">
                                Export Full PDF Report
                            </button>
                            <button type="button" onclick="exportCSV()"
                                class="w-full sm:flex-1 py-3 px-5 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl transition shadow-sm">
                                Export Biometrics CSV
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Global Risk Threshold Configuration (Live Persistence) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-8">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xl shadow-sm shrink-0">
                            ⚙️
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-lg font-extrabold text-slate-800">Organization Burnout Risk Threshold
                                Settings
                            </h3>
                            <p class="text-xs text-slate-500">Configure global criteria that immediately recalculate
                                automated AI burnout scores and update labels across all portals.</p>
                        </div>
                    </div>
                    <span
                        class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 shrink-0">
                        {{ $thresholdUpdatedAt ? "Last updated: {$thresholdUpdatedAt}" : 'Using default thresholds' }}
                    </span>
                </div>

                @if (session('success_thresholds'))
                    <div
                        class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl">
                        {{ session('success_thresholds') }}
                    </div>
                @endif

                <form action="{{ route('hr.thresholds.save') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Max Weekly
                                Overtime (Hrs)</label>
                            <input type="number" step="0.5" min="1" max="40" name="max_overtime"
                                value="{{ $maxOtLabel }}" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 bg-slate-50 transition">
                            <span class="text-[11px] text-slate-400 font-medium block">Flags alert if weekly overtime
                                reaches this limit</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Minimum
                                Healthy SpO2 (%)</label>
                            <input type="number" min="80" max="100" name="min_spo2"
                                value="{{ $minSpo2 }}" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 bg-slate-50 transition">
                            <span class="text-[11px] text-slate-400 font-medium block">Blood oxygen saturation baseline
                                threshold</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Resting
                                Heart Rate Alert (BPM)</label>
                            <input type="number" min="60" max="180" name="max_hr"
                                value="{{ $maxHr }}" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 bg-slate-50 transition">
                            <span class="text-[11px] text-slate-400 font-medium block">Elevated stress / fatigue
                                threshold</span>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="py-3 px-8 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-md transition">
                            Save Global Thresholds
                        </button>
                    </div>
                </form>
            </div>

            <!-- 4. Staff Compliance, Burnout & Wearable Telemetry Directory -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div
                    class="p-8 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Staff Governance &amp; Wearable Telemetry
                            Directory</h3>
                        <p class="text-xs text-slate-500">Live compliance audit comparing weekly overtime limits, open
                            tickets, AI burnout scores, and wearable sync freshness.</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            POST /api/biometrics/ingest
                        </span>
                        <span
                            class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                            {{ $pairedCount }} / {{ count($perUser) }} Synced
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead
                            class="bg-slate-50/70 text-xs uppercase font-bold text-slate-500 tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">Employee</th>
                                <th class="px-6 py-4">Wearable Sync Health</th>
                                <th class="px-6 py-4">Weekly OT Compliance</th>
                                <th class="px-6 py-4">Workload &amp; Tickets</th>
                                <th class="px-6 py-4">AI Burnout Tier</th>
                                <th class="px-6 py-4 text-right">Drill-Down</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($staffGovernance as $emp)
                                @php
                                    $otExceeded = $emp['weekly_ot'] >= $maxOvertime;
                                    $isSelected = $selectedUser && (int) $selectedUser->id === (int) $emp['id'];
                                    $d = $emp['days_since_sync'];
                                    $syncLabel =
                                        $d === 0
                                            ? 'Last sync: Today'
                                            : ($d === 1
                                                ? 'Last sync: 1 day ago'
                                                : "Last sync: {$d} days ago");
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-800 text-sm">{{ $emp['name'] }}</p>
                                        <p class="text-xs text-slate-400">{{ $emp['email'] }}</p>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($emp['log_count'] > 0 && $d !== null)
                                            <div class="space-y-1">
                                                <span
                                                    class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $d <= 7 ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-amber-100 text-amber-800 border-amber-200' }}">
                                                    ● {{ $syncLabel }}
                                                </span>
                                                <div class="text-[11px] text-slate-400">
                                                    {{ $emp['log_count'] }}
                                                    {{ $emp['log_count'] === 1 ? 'log' : 'logs' }} &bull;
                                                    {{ $emp['last_sync'] ? \Carbon\Carbon::parse($emp['last_sync'])->format('M d, g:i A') : '--' }}
                                                </div>
                                            </div>
                                        @else
                                            <span
                                                class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                ○ Awaiting First Sync
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div
                                            class="font-bold text-xs {{ $otExceeded ? 'text-rose-600' : 'text-slate-800' }}">
                                            +{{ number_format($emp['weekly_ot'], 1) }}h /
                                            {{ $maxOtLabel }}h cap
                                        </div>
                                        <span
                                            class="text-[11px] font-semibold {{ $otExceeded ? 'text-rose-600' : 'text-emerald-600' }}">
                                            {{ $otExceeded ? '⚠️ Exceeds HR Policy' : '✓ Within Policy' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-xs">
                                        <div class="font-semibold text-slate-700">
                                            📋 {{ $emp['active_tasks'] }} active
                                            {{ $emp['active_tasks'] === 1 ? 'task' : 'tasks' }}
                                        </div>
                                        <div
                                            class="text-[11px] {{ $emp['open_tickets'] > 0 ? 'text-amber-600 font-bold' : 'text-slate-400' }}">
                                            🚨 {{ $emp['open_tickets'] }} open
                                            {{ $emp['open_tickets'] === 1 ? 'ticket' : 'tickets' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($emp['tier'] === 'high')
                                            <span
                                                class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                High Risk
                                            </span>
                                        @elseif ($emp['tier'] === 'med')
                                            <span
                                                class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                Moderate Risk
                                            </span>
                                        @else
                                            <span
                                                class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Low Risk
                                            </span>
                                        @endif
                                        @if ($emp['ai_score'] !== null)
                                            <div class="text-[11px] font-semibold text-slate-400 mt-0.5">
                                                AI Score: {{ $emp['ai_score'] }}/100
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if ($isSelected)
                                            <a href="{{ route('hr.dashboard') }}#hr-analytics-section"
                                                class="inline-block py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition">
                                                Reset Scope
                                            </a>
                                        @else
                                            <a href="{{ route('hr.dashboard', ['user_id' => $emp['id']]) }}#hr-analytics-section"
                                                class="inline-block py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                                Inspect Charts →
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

            <script>
                const scopeLabel = @json($scopeLabel);
                const pdfAlertLine = @json($pdfAlertLine);
                const days = @json($labels);
                const heartRate = @json($hrData);
                const spo2Avg = @json($spo2Data);
                const stressAvg = @json($stressData);
                const sleepAvg = @json($sleepData);
                const taskLabels = @json($taskLabels);
                const stdHours = @json($stdHours);
                const otHours = @json($otHours);
                const wellbeingData = @json($wellbeingData);
                const riskData = @json($riskData);

                const chartTickColor = '#94a3b8';
                const chartGridColor = 'rgba(148, 163, 184, 0.16)';

                // 1. Heart Rate & SpO2 Line Chart
                const trendChart = new Chart(document.getElementById('trendChart'), {
                    type: 'line',
                    data: {
                        labels: days.length ? days : ['No Data'],
                        datasets: [{
                                label: 'Avg Heart Rate (BPM)',
                                data: heartRate.length ? heartRate : [0],
                                borderColor: '#e11d48',
                                backgroundColor: 'rgba(225,29,72,0.1)',
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: 'Avg Blood Oxygen (SpO2 %)',
                                data: spo2Avg.length ? spo2Avg : [0],
                                borderColor: '#0284c7',
                                backgroundColor: 'rgba(2,132,199,0.1)',
                                tension: 0.4,
                                fill: true,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                labels: {
                                    color: chartTickColor
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    color: chartGridColor
                                }
                            },
                            y: {
                                position: 'left',
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    color: chartGridColor
                                },
                                title: {
                                    display: true,
                                    text: 'BPM',
                                    color: chartTickColor
                                }
                            },
                            y1: {
                                position: 'right',
                                min: 85,
                                max: 100,
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'SpO2 (%)',
                                    color: chartTickColor
                                }
                            }
                        }
                    }
                });

                // 2. Sleep Recovery vs. Watch Stress Chart
                const sleepStressChart = new Chart(document.getElementById('sleepStressChart'), {
                    type: 'line',
                    data: {
                        labels: days.length ? days : ['No Data'],
                        datasets: [{
                                label: 'Sleep Recovery (Hours)',
                                data: sleepAvg.length ? sleepAvg : [0],
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99,102,241,0.12)',
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: 'Watch Stress Index (1-100)',
                                data: stressAvg.length ? stressAvg : [0],
                                borderColor: '#9333ea',
                                backgroundColor: 'rgba(147,51,234,0.1)',
                                tension: 0.4,
                                fill: true,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                labels: {
                                    color: chartTickColor
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    color: chartGridColor
                                }
                            },
                            y: {
                                position: 'left',
                                min: 0,
                                max: 12,
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    color: chartGridColor
                                },
                                title: {
                                    display: true,
                                    text: 'Sleep (Hrs)',
                                    color: chartTickColor
                                }
                            },
                            y1: {
                                position: 'right',
                                min: 0,
                                max: 100,
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'Stress (1-100)',
                                    color: chartTickColor
                                }
                            }
                        }
                    }
                });

                // 3. Workload & Overtime Stacked Bar Chart
                const workloadChart = new Chart(document.getElementById('workloadChart'), {
                    type: 'bar',
                    data: {
                        labels: taskLabels.length ? taskLabels : ['No Tasks Logged'],
                        datasets: [{
                                label: 'Standard Hours',
                                data: stdHours.length ? stdHours : [0],
                                backgroundColor: '#4f46e5',
                                borderRadius: 6
                            },
                            {
                                label: 'Overtime Hours',
                                data: otHours.length ? otHours : [0],
                                backgroundColor: '#f59e0b',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                labels: {
                                    color: chartTickColor
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                ticks: {
                                    color: chartTickColor
                                },
                                grid: {
                                    color: chartGridColor
                                },
                                title: {
                                    display: true,
                                    text: 'Hours',
                                    color: chartTickColor
                                }
                            }
                        }
                    }
                });

                // 4. Subjective Wellbeing Radar Chart (No White Tick Squares)
                const wellbeingChart = new Chart(document.getElementById('wellbeingChart'), {
                    type: 'radar',
                    data: {
                        labels: ['Mood', 'Energy', 'Work Stress'],
                        datasets: [{
                            label: scopeLabel,
                            data: wellbeingData,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16,185,129,0.2)',
                            pointBackgroundColor: '#10b981'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            r: {
                                min: 0,
                                max: 5,
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.22)'
                                },
                                angleLines: {
                                    color: 'rgba(148, 163, 184, 0.22)'
                                },
                                pointLabels: {
                                    color: chartTickColor,
                                    font: {
                                        size: 11,
                                        weight: 'bold'
                                    }
                                },
                                ticks: {
                                    stepSize: 1,
                                    showLabelBackdrop: false,
                                    color: chartTickColor,
                                    font: {
                                        size: 10
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });

                // 5. Organization Risk Distribution Doughnut Chart
                const riskChart = new Chart(document.getElementById('riskChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Low Risk', 'Moderate Risk', 'High Risk'],
                        datasets: [{
                            data: riskData,
                            backgroundColor: ['#10b981', '#f59e0b', '#e11d48']
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: chartTickColor
                                }
                            }
                        }
                    }
                });

                function safeFileName(prefix, ext) {
                    const slug = scopeLabel.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
                    return `${prefix}_${slug}.${ext}`;
                }

                function renderLastReportCard() {
                    try {
                        const saved = JSON.parse(localStorage.getItem('sehtms_last_hr_pdf') || 'null');
                        if (!saved) return;
                        document.getElementById('lastReportFilename').textContent = saved.filename;
                        document.getElementById('lastReportMeta').textContent =
                            `Generated ${saved.generatedAt} • ${saved.sizeLabel}`;
                        document.getElementById('lastReportStatus').textContent = '✓ Complete';
                        document.getElementById('lastReportPages').textContent = `${saved.pages} pages`;
                    } catch (e) {}
                }
                renderLastReportCard();

                function exportCSV() {
                    let csv = "Date,Avg Heart Rate (BPM),Avg SpO2 (%),Avg Sleep (Hrs),Avg Watch Stress (1-100)\n";
                    for (let i = 0; i < days.length; i++) {
                        csv +=
                            `"${days[i]}",${heartRate[i] ?? ''},${spo2Avg[i] ?? ''},${sleepAvg[i] ?? ''},${stressAvg[i] ?? ''}\n`;
                    }
                    const blob = new Blob([csv], {
                        type: 'text/csv'
                    });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = safeFileName('hr_health_report', 'csv');
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);
                }

                async function exportPDF() {
                    const {
                        jsPDF
                    } = window.jspdf;
                    const doc = new jsPDF({
                        orientation: 'landscape',
                        unit: 'mm',
                        format: 'a4'
                    });

                    doc.setFontSize(18);
                    doc.setTextColor(30, 41, 59);
                    doc.text('SEHTMS - HR Health & Burnout Report', 15, 18);

                    doc.setFontSize(10);
                    doc.setTextColor(100, 116, 139);
                    doc.text(`Scope: ${scopeLabel}  |  Generated: ${new Date().toLocaleDateString()}`, 15, 25);

                    doc.setFontSize(11);
                    doc.setTextColor(30, 41, 59);
                    doc.text('Heart Rate & SpO2 Trends', 15, 34);
                    doc.addImage(trendChart.toBase64Image(), 'PNG', 15, 37, 130, 70);

                    doc.text('Sleep Recovery vs. Watch Stress', 152, 34);
                    doc.addImage(sleepStressChart.toBase64Image(), 'PNG', 152, 37, 130, 70);

                    doc.setDrawColor(225, 29, 72);
                    doc.setFillColor(255, 241, 242);
                    doc.rect(15, 120, 267, 22, 'FD');
                    doc.setFontSize(10.5);
                    doc.setTextColor(225, 29, 72);
                    doc.text(pdfAlertLine, 20, 133);

                    doc.addPage();
                    doc.setFontSize(15);
                    doc.setTextColor(30, 41, 59);
                    doc.text(`Workload, Wellbeing & Risk Breakdown (${scopeLabel})`, 15, 18);

                    doc.setFontSize(11);
                    doc.text('Workload & Overtime Hours', 15, 30);
                    doc.addImage(workloadChart.toBase64Image(), 'PNG', 15, 33, 125, 70);

                    doc.text('Subjective Wellbeing Profile', 150, 30);
                    doc.addImage(wellbeingChart.toBase64Image(), 'PNG', 150, 33, 65, 65);

                    doc.text('Org Risk Distribution', 222, 30);
                    doc.addImage(riskChart.toBase64Image(), 'PNG', 222, 33, 60, 60);

                    const filename = safeFileName('HR_Health_Report', 'pdf');
                    const pdfBlob = doc.output('blob');
                    const sizeKb = Math.round(pdfBlob.size / 1024);
                    const sizeLabel = sizeKb >= 1024 ? `${(sizeKb / 1024).toFixed(1)} MB` : `${sizeKb} KB`;
                    const nowStr = new Date().toLocaleString('en-MY', {
                        month: 'short',
                        day: 'numeric',
                        hour: 'numeric',
                        minute: '2-digit',
                        hour12: true
                    });

                    localStorage.setItem('sehtms_last_hr_pdf', JSON.stringify({
                        filename,
                        generatedAt: nowStr,
                        sizeLabel,
                        pages: doc.getNumberOfPages()
                    }));
                    renderLastReportCard();

                    doc.save(filename);
                }
            </script>
        </div>
    </div>
</x-app-layout>