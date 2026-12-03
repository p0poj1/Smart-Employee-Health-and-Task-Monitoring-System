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

        // Fetch employees only (excludes Manager and HR accounts)
        $users = \DB::table('users')->where('role', 'employee')->orderBy('name')->get();

        $members = [];
        $highRiskCount = 0;
        $totalOvertime = 0;

        foreach ($users as $u) {
            $latestBio = \DB::table('biometric_logs')->where('user_id', $u->id)->orderByDesc('biometric_id')->first();

            $latestWellbeing = \DB::table('wellbeing_checkins')
                ->where('user_id', $u->id)
                ->orderByDesc('checkin_date')
                ->orderByDesc('updated_at')
                ->first();

            $overtimeHrs = (float) \DB::table('task_logs')->where('user_id', $u->id)->sum('overtime_hours');

            $openTicketsCount = \DB::table('issue_tickets')->where('user_id', $u->id)->where('status', 'open')->count();

            $bpm = $latestBio->heart_rate_bpm ?? null;
            $spo2 = $latestBio->spo2 ?? null;
            $stress = $latestBio->stress_level ?? null;
            $sleepHrs = isset($latestBio->sleep_minutes) ? round($latestBio->sleep_minutes / 60, 1) : null;

            // Evaluate Burnout Risk Tier using the exact same rules as Employee Dashboard
            $tier = 'low';
            if (
                ($bpm !== null && $bpm > 100) ||
                ($spo2 !== null && $spo2 < 92) ||
                ($stress !== null && $stress >= 70) ||
                ($sleepHrs !== null && $sleepHrs < 5.0) ||
                $overtimeHrs > 8
            ) {
                $tier = 'high';
                $highRiskCount++;
            } elseif (
                ($bpm !== null && $bpm > 85) ||
                ($spo2 !== null && $spo2 < 95) ||
                ($stress !== null && $stress >= 40) ||
                ($sleepHrs !== null && $sleepHrs < 7.0) ||
                $overtimeHrs > 4
            ) {
                $tier = 'moderate';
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
                'bpm' => $bpm,
                'spo2' => $spo2,
                'stress' => $stress,
                'sleep_hrs' => $sleepHrs,
                'last_sync' => $latestBio->sync_timestamp ?? null,
                'wellbeing' => $latestWellbeing,
                'tier' => $tier,
                'open_tickets' => $openTicketsCount,
            ];
        }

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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            @if (session('success_manager'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-5 py-3.5 rounded-2xl shadow-sm">
                    {{ session('success_manager') }}
                </div>
            @endif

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

                <!-- Overtime Average -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition">
                    <div
                        class="flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider pb-2">
                        <span>Avg Team Overtime</span>
                        <span class="text-base text-amber-500">⏱️</span>
                    </div>
                    <div class="my-2 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-black text-amber-600 tracking-tight">+{{ number_format($avgOvertime, 1) }}</span>
                        <span class="text-xs font-bold text-slate-400 uppercase">Hours</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Logged across sprint tasks</p>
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

            <!-- 2. Team Capacity, Live Biometrics & Wellbeing Board -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div
                    class="p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-slate-800">Active Team Members &amp; Live Vitals</h3>
                        <p class="text-xs text-slate-500">Real-time monitoring combining logged workload, daily
                            wellbeing check-ins, and Xiaomi Band 9 Active telemetry.</p>
                    </div>
                    <span
                        class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        Showing {{ $memberCount }} Team {{ $memberCount === 1 ? 'Member' : 'Members' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead
                            class="bg-slate-50/70 text-xs uppercase font-bold text-slate-500 tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-5">Team Member</th>
                                <th class="px-6 py-5">Watch Telemetry</th>
                                <th class="px-6 py-5">Wellbeing Check-In</th>
                                <th class="px-6 py-5">Logged Overtime</th>
                                <th class="px-6 py-5">Burnout Risk Tier</th>
                                <th class="px-6 py-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($members as $m)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3.5">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 font-bold flex items-center justify-center text-xs shadow-sm">
                                                {{ $m['initials'] }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $m['name'] }}</p>
                                                <p class="text-xs text-slate-400">{{ $m['email'] }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($m['bpm'] !== null)
                                            <div class="space-y-1 text-xs">
                                                <div class="font-bold text-slate-800">
                                                    ❤️ {{ $m['bpm'] }} BPM &bull; 🩸 {{ $m['spo2'] ?? 98 }}%
                                                </div>
                                                <div class="text-slate-400 font-medium">
                                                    🧠 Stress: {{ $m['stress'] ?? '--' }} &bull; 🌙 Sleep:
                                                    {{ $m['sleep_hrs'] !== null ? $m['sleep_hrs'] . 'h' : '--' }}
                                                </div>
                                                @if ($m['last_sync'])
                                                    <div class="text-[11px] text-slate-400">
                                                        🕒 Synced:
                                                        {{ \Carbon\Carbon::parse($m['last_sync'])->format('M d, g:i A') }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">No watch sync yet</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($m['wellbeing'])
                                            <div class="text-xs space-y-1">
                                                <span class="font-semibold text-slate-700">
                                                    😊 Mood {{ $m['wellbeing']->mood_level }}/5 &bull; ⚡ Energy
                                                    {{ $m['wellbeing']->energy_level }}/5
                                                </span>
                                                <div class="text-slate-400">
                                                    🛡️ Work Stress: {{ $m['wellbeing']->stress_level }}/5
                                                    ({{ $m['wellbeing']->checkin_date }})
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Not checked in today</span>
                                        @endif
                                    </td>

                                    <td
                                        class="px-6 py-5 font-bold {{ $m['overtime'] > 8 ? 'text-rose-600' : 'text-slate-800' }}">
                                        +{{ number_format($m['overtime'], 1) }} hrs
                                        {{ $m['overtime'] > 8 ? '⚠️' : '' }}
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($m['tier'] === 'high')
                                            <span
                                                class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                High Risk (Tier 3)
                                            </span>
                                        @elseif ($m['tier'] === 'moderate')
                                            <span
                                                class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                Moderate Risk (Tier 2)
                                            </span>
                                        @else
                                            <span
                                                class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Low Risk (Tier 1)
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-right">
                                        <form action="{{ route('manager.relieve', $m['id']) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @if ($m['tier'] === 'high' || $m['open_tickets'] > 0)
                                                <button type="submit"
                                                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs shadow-sm shadow-rose-600/20 transition">
                                                    Relieve Tasks
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-xl text-xs transition">
                                                    Reassign Work
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. 2-Column Interactive Row (Synced with Employee Dashboard Layout) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

                <!-- Left Card: Recent Team Workload & Task Logs -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 space-y-6">
                    <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
                        <div
                            class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-sm">
                            📋
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-lg font-extrabold text-slate-800">Recent Team Workload Logs</h3>
                            <p class="text-xs text-slate-500">Latest daily tasks and overtime hours submitted by
                                employees.</p>
                        </div>
                    </div>

                    @if ($recentTasks->isEmpty())
                        <p class="text-xs text-slate-400 py-6 text-center">No task records logged yet.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($recentTasks as $task)
                                <div
                                    class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                                    <div class="space-y-1">
                                        <h4 class="font-bold text-slate-900 text-sm">{{ $task->task_title }}</h4>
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
</x-app-layout>