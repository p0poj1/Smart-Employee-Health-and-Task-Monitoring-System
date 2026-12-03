<x-app-layout>
    <x-slot name="header">
        <div class="py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-rose-50 text-rose-700 border border-rose-200">
                    Executive HR &amp; Governance
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    Organization Health &amp; Wearable Provisioning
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

        // 3. Organization-wide Risk Evaluation & Device Status (Employees Only)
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
            ->get();

        $overtimeByUser = \DB::table('task_logs')
            ->select('user_id', \DB::raw('SUM(overtime_hours) as total_ot'))
            ->groupBy('user_id')
            ->pluck('total_ot', 'user_id');

        $low = $med = $high = 0;
        $pairedCount = 0;
        $totalOrgOvertime = 0;
        $selectedUserTier = null;

        foreach ($perUser as $u) {
            if ($u->log_count > 0) {
                $pairedCount++;
            }
            $userOt = (float) ($overtimeByUser[$u->id] ?? 0);
            $totalOrgOvertime += $userOt;

            $tier = 'low';
            if (
                ($u->avg_hr !== null && $u->avg_hr >= $thresholds['max_hr']) ||
                ($u->avg_spo2 !== null && $u->avg_spo2 < $thresholds['min_spo2'] - 3) ||
                ($u->avg_stress !== null && $u->avg_stress >= 70) ||
                ($u->avg_sleep !== null && $u->avg_sleep < 5.0) ||
                $userOt > $thresholds['max_overtime']
            ) {
                $tier = 'high';
                $high++;
            } elseif (
                ($u->avg_hr !== null && $u->avg_hr >= $thresholds['max_hr'] - 10) ||
                ($u->avg_spo2 !== null && $u->avg_spo2 < $thresholds['min_spo2']) ||
                ($u->avg_stress !== null && $u->avg_stress >= 40) ||
                ($u->avg_sleep !== null && $u->avg_sleep < 7.0) ||
                $userOt > $thresholds['max_overtime'] / 2
            ) {
                $tier = 'med';
                $med++;
            } else {
                $low++;
            }

            if ($selectedUser && (int) $u->id === (int) $selectedUser->id) {
                $selectedUserTier = $tier;
            }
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

        // 5. Filtered Workload & Overtime Breakdown (task_logs)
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

                <!-- Avg Overtime (Dynamic from task_logs) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Avg Overtime / Member</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black text-amber-600 tracking-tight">{{ number_format($avgOvertimeOrg, 1) }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Limit threshold: {{ $thresholds['max_overtime'] }}
                        hrs</p>
                </div>

                <!-- Registered Watches (Dynamic from biometric_logs) -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Paired Smartwatches</span>
                        <span class="text-base text-indigo-500">⌚</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black text-indigo-600 tracking-tight">{{ $pairedCount }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Active Sync</span>
                    </div>
                    <p class="text-xs text-emerald-600 font-semibold leading-relaxed">1 Device per User Policy</p>
                </div>

            </div>

            <!-- 2. HR Analytics Filter Bar & Deep-Dive Charts -->
            <div class="space-y-6">
                <!-- Employee Filter Bar -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-extrabold text-slate-800">Analytics Scope: {{ $scopeLabel }}</h3>
                            @if ($selectedUserTier === 'high')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">High
                                    Risk (Tier 3)</span>
                            @elseif ($selectedUserTier === 'med')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">Moderate
                                    Risk (Tier 2)</span>
                            @elseif ($selectedUserTier === 'low')
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Low
                                    Risk (Tier 1)</span>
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
                    <!-- Heart Rate & SpO2 Trends -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Heart Rate &amp; SpO2 Trends</h3>
                        <p class="text-xs text-slate-500 mb-4">Live watch telemetry averages &mdash;
                            {{ $scopeLabel }}</p>
                        <canvas id="trendChart" height="220"></canvas>
                    </div>

                    <!-- Sleep Recovery & Watch Stress Trends -->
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
                    <!-- Workload & Overtime Breakdown -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Workload &amp; Overtime Breakdown</h3>
                        <p class="text-xs text-slate-500 mb-4">Standard vs. overtime hours logged in task_logs</p>
                        <canvas id="workloadChart" height="220"></canvas>
                    </div>

                    <!-- Subjective Wellbeing Radar -->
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
                    <!-- Risk Distribution -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-extrabold text-slate-800 mb-1">Organization Burnout Risk Distribution
                        </h3>
                        <p class="text-xs text-slate-500 mb-4">All monitored employees grouped by active risk threshold
                        </p>
                        <div class="max-w-xs mx-auto">
                            <canvas id="riskChart" height="220"></canvas>
                        </div>
                    </div>

                    <!-- High Risk Alerts + Export Card -->
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 flex flex-col justify-between space-y-6">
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
                                    Active Rules: HR &ge; {{ $thresholds['max_hr'] }} BPM &bull; SpO2 &lt;
                                    {{ $thresholds['min_spo2'] }}% &bull; Overtime &gt;
                                    {{ $thresholds['max_overtime'] }} hrs
                                </p>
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
                                Moderate and High fatigue tier alerts across this dashboard.</p>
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
                            <input type="number" step="0.5" name="max_overtime"
                                value="{{ $thresholds['max_overtime'] }}" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 bg-slate-50 transition">
                            <span class="text-[11px] text-slate-400 font-medium block">Flags alert if employee exceeds
                                this limit</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Minimum
                                Healthy SpO2 (%)</label>
                            <input type="number" name="min_spo2" value="{{ $thresholds['min_spo2'] }}" required
                                class="w-full text-sm rounded-xl border border-slate-200 px-4 py-3 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 bg-slate-50 transition">
                            <span class="text-[11px] text-slate-400 font-medium block">Blood oxygen saturation baseline
                                threshold</span>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Resting
                                Heart Rate Alert (BPM)</label>
                            <input type="number" name="max_hr" value="{{ $thresholds['max_hr'] }}" required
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

            <!-- 4. Smartwatch API Provisioning Section (Dynamic from users table) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6">
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">User Smartwatch Health Connect Sync Tokens
                        </h3>
                        <p class="text-xs text-slate-500">Each employee is assigned one dedicated wearable sync key for
                            their Xiaomi Smart Band 9 Active webhook pipeline.</p>
                    </div>
                    <span
                        class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        {{ $pairedCount }} / {{ count($perUser) }} Paired
                    </span>
                </div>

                <div class="space-y-4">
                    @foreach ($perUser as $u)
                        @php
                            $isPaired = $u->log_count > 0;
                            $syncKey =
                                strtoupper(preg_replace('/[^A-Za-z0-9]/', '', explode(' ', $u->name)[0])) .
                                '_BAND9_SYNC_' .
                                str_pad($u->id, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <div
                            class="p-6 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $u->name }}</h4>
                                    <span class="text-xs text-slate-500">({{ $u->email }})</span>
                                    @if ($isPaired)
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ● Watch Paired (1/1)
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            ○ Awaiting First Sync
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500">
                                    @if ($isPaired)
                                        Hardware: Xiaomi Smart Band 9 Active &bull; {{ $u->log_count }} telemetry
                                        log(s) synced
                                        @if ($u->last_sync)
                                            &bull; Last synced: <span
                                                class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($u->last_sync)->format('M d, g:i A') }}</span>
                                        @endif
                                    @else
                                        Hardware: Pending Health Connect Webhook sync
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm">
                                    <code
                                        class="text-xs font-mono text-slate-700 font-bold select-all">{{ $syncKey }}</code>
                                </div>
                                <button type="button"
                                    onclick="navigator.clipboard.writeText('{{ $syncKey }}'); alert('Copied Sync Key: {{ $syncKey }}')"
                                    class="py-2.5 px-5 bg-slate-800 hover:bg-slate-900 active:scale-[0.99] text-white text-xs font-bold rounded-xl transition shadow-sm">
                                    Copy Key
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

            <script>
                const scopeLabel = @json($scopeLabel);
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
                        scales: {
                            y: {
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'BPM'
                                }
                            },
                            y1: {
                                position: 'right',
                                min: 85,
                                max: 100,
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'SpO2 (%)'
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
                        scales: {
                            y: {
                                position: 'left',
                                min: 0,
                                max: 12,
                                title: {
                                    display: true,
                                    text: 'Sleep (Hrs)'
                                }
                            },
                            y1: {
                                position: 'right',
                                min: 0,
                                max: 100,
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'Stress (1-100)'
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
                        scales: {
                            x: {
                                stacked: true
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Hours'
                                }
                            }
                        }
                    }
                });

                // 4. Subjective Wellbeing Radar Chart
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
                                ticks: {
                                    stepSize: 1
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
                                position: 'bottom'
                            }
                        }
                    }
                });

                // Safe filename helper
                function safeFileName(prefix, ext) {
                    const slug = scopeLabel.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
                    return `${prefix}_${slug}.${ext}`;
                }

                // CSV Export (Includes HR, SpO2, Sleep, Stress)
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

                // Multi-Page PDF Export
                async function exportPDF() {
                    const {
                        jsPDF
                    } = window.jspdf;
                    const doc = new jsPDF({
                        orientation: 'landscape',
                        unit: 'mm',
                        format: 'a4'
                    });

                    // Page 1: Biometrics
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
                    doc.setFontSize(11);
                    doc.setTextColor(225, 29, 72);
                    doc.text(
                        'Organization Alert: {{ $high }} employee(s) currently in High Risk (Tier 3) based on active HR thresholds.',
                        20, 133);

                    // Page 2: Workload, Wellbeing & Risk Distribution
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

                    doc.save(safeFileName('HR_Health_Report', 'pdf'));
                }
            </script>

        </div>
    </div>
</x-app-layout>
