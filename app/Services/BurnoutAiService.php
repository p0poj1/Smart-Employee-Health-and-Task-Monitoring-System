<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BurnoutAiService
{
    /**
     * Load live HR rules from storage/app/hr_thresholds.json
     */
    public function getThresholds(): array
    {
        $file = storage_path('app/hr_thresholds.json');
        $defaults = [
            'max_overtime' => 8,
            'min_spo2'     => 95,
            'max_hr'       => 95,
        ];

        if (!file_exists($file)) {
            return $defaults;
        }

        $decoded = json_decode(file_get_contents($file), true);
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    /**
     * Automatically assess one employee and save the result to burnout_assessments
     */
    public function evaluateEmployee(int $userId): array
    {
        $now = Carbon::now('Asia/Kuala_Lumpur');
        $sevenDaysAgo = $now->copy()->subDays(7)->toDateString();
        $thresholds = $this->getThresholds();

        // 1. Latest Biometrics
        $bio = DB::table('biometric_logs')
            ->where('user_id', $userId)
            ->orderByDesc('biometric_id')
            ->first();

        // 2. Last 7 Days Workload & Overtime
        $weeklyOvertime = (float) DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('log_date', '>=', $sevenDaysAgo)
            ->sum('overtime_hours');

        $activeTasksQuery = DB::table('task_logs')->where('user_id', $userId);
        if (Schema::hasColumn('task_logs', 'status')) {
            $activeTasks = (int) $activeTasksQuery
                ->whereIn('status', ['in_progress', 'pending'])
                ->count();
        } else {
            $activeTasks = (int) $activeTasksQuery
                ->where('log_date', '>=', $sevenDaysAgo)
                ->count();
        }

        // 3. Latest Subjective Wellbeing Check-in
        $wbPk = Schema::hasColumn('wellbeing_checkins', 'checkin_id') ? 'checkin_id' : 'id';
        $wb = DB::table('wellbeing_checkins')
            ->where('user_id', $userId)
            ->orderByDesc($wbPk)
            ->first();

        $triggers = [];
        $advice = [];

        // --- A. BIOMETRICS (Max 40 pts) ---
        $bioPoints = 0;
        $sleepHours = ($bio && $bio->sleep_minutes !== null) ? round($bio->sleep_minutes / 60, 1) : null;
        $hr = $bio->heart_rate_bpm ?? null;
        $spo2 = $bio->spo2 ?? null;
        $watchStress = $bio->stress_level ?? null;

        if ($sleepHours !== null) {
            if ($sleepHours < 5.0) {
                $bioPoints += 20;
                $triggers[] = "Severe sleep deficit ({$sleepHours} hrs)";
                $advice[] = 'Prioritize at least 7 hours of recovery sleep tonight.';
            } elseif ($sleepHours < 6.5) {
                $bioPoints += 10;
                $triggers[] = "Below-target sleep ({$sleepHours} hrs)";
                $advice[] = 'Aim for an earlier wind-down routine to improve sleep recovery.';
            }
        }

        if ($hr !== null) {
            if ($hr >= $thresholds['max_hr']) {
                $bioPoints += 15;
                $triggers[] = "Elevated heart rate ({$hr} BPM)";
                $advice[] = 'Take a 10-minute breathing break away from screens.';
            } elseif ($hr >= ($thresholds['max_hr'] - 10)) {
                $bioPoints += 7;
                $triggers[] = "Borderline heart rate ({$hr} BPM)";
            }
        }

        if ($spo2 !== null && $spo2 < $thresholds['min_spo2']) {
            $bioPoints += ($spo2 < $thresholds['min_spo2'] - 3) ? 10 : 5;
            $triggers[] = "Low SpO2 ({$spo2}%)";
            $advice[] = 'Step away to a well-ventilated space and re-check blood oxygen.';
        }

        if ($watchStress !== null && $watchStress >= 45) {
            $bioPoints += ($watchStress >= 70) ? 10 : 5;
            $triggers[] = "High watch stress ({$watchStress}/100)";
        }
        $bioPoints = min(40, $bioPoints);

        // --- B. WORKLOAD & OVERTIME (Max 35 pts) ---
        $workloadPoints = 0;
        $otLimit = (float) $thresholds['max_overtime'];

        if ($weeklyOvertime >= ($otLimit * 1.5)) {
            $workloadPoints += 25;
            $triggers[] = "Critical 7-day overtime ({$weeklyOvertime} hrs)";
            $advice[] = 'Request immediate workload redistribution from your manager.';
        } elseif ($weeklyOvertime > $otLimit) {
            $workloadPoints += 18;
            $triggers[] = "Overtime exceeded limit ({$weeklyOvertime} hrs)";
            $advice[] = 'Pause non-urgent tasks and avoid extra overtime this week.';
        } elseif ($weeklyOvertime > ($otLimit / 2)) {
            $workloadPoints += 8;
            $triggers[] = "Rising weekly overtime ({$weeklyOvertime} hrs)";
        }

        if ($activeTasks > 5) {
            $workloadPoints += 10;
            $triggers[] = "High active workload ({$activeTasks} tasks)";
            $advice[] = 'Focus on closing 1-2 priority tasks before accepting new work.';
        }
        $workloadPoints = min(35, $workloadPoints);

        // --- C. SUBJECTIVE WELLBEING (Max 25 pts) ---
        $wellbeingPoints = 0;
        if ($wb) {
            if (($wb->energy_level ?? 5) <= 2) {
                $wellbeingPoints += 10;
                $triggers[] = "Low energy ({$wb->energy_level}/5)";
            }
            if (($wb->mood_level ?? 5) <= 2) {
                $wellbeingPoints += 8;
                $triggers[] = "Low mood ({$wb->mood_level}/5)";
            }
            if (($wb->stress_level ?? 1) >= 4) {
                $wellbeingPoints += 10;
                $triggers[] = "High self-reported stress ({$wb->stress_level}/5)";
                $advice[] = 'Log any project blockers so your manager can step in early.';
            }
        }
        $wellbeingPoints = min(25, $wellbeingPoints);

        // --- FINAL SCORE & TIER ---
        $score = min(100, $bioPoints + $workloadPoints + $wellbeingPoints);
        $riskLevel = $score >= 70 ? 'High' : ($score >= 40 ? 'Moderate' : 'Low');

        $aiSummary = empty($triggers)
            ? 'All biometric, workload, and wellbeing indicators are within healthy HR thresholds.'
            : 'Automated AI detected: ' . implode('; ', $triggers) . '.';

        $recommendation = empty($advice)
            ? 'Great balance! Maintain your current pace, hydration, and regular sleep schedule.'
            : implode(' ', array_unique($advice));

        // --- SAVE TO burnout_assessments (Auto-detects your exact column names) ---
        if (Schema::hasTable('burnout_assessments')) {
            $cols = Schema::getColumnListing('burnout_assessments');
            $payload = ['user_id' => $userId];

            foreach (['calculated_score', 'risk_score', 'burnout_score', 'score'] as $c) {
                if (in_array($c, $cols, true)) {
                    $payload[$c] = $score;
                }
            }
            foreach (['risk_level', 'risk_tier', 'tier'] as $c) {
                if (in_array($c, $cols, true)) {
                    $payload[$c] = $riskLevel;
                }
            }
            foreach (['ai_summary', 'summary'] as $c) {
                if (in_array($c, $cols, true)) {
                    $payload[$c] = $aiSummary;
                }
            }
            foreach (['recommendation', 'recommendations'] as $c) {
                if (in_array($c, $cols, true)) {
                    $payload[$c] = $recommendation;
                }
            }
            if (in_array('assessed_at', $cols, true)) {
                $payload['assessed_at'] = $now;
            }
            if (in_array('created_at', $cols, true)) {
                $payload['created_at'] = $now;
            }
            if (in_array('updated_at', $cols, true)) {
                $payload['updated_at'] = $now;
            }

            DB::table('burnout_assessments')->insert($payload);
        }

        return [
            'user_id'          => $userId,
            'calculated_score' => $score,
            'risk_level'       => $riskLevel,
            'ai_summary'       => $aiSummary,
            'recommendation'   => $recommendation,
            'assessed_at'      => $now->toDateTimeString(),
        ];
    }

    /**
     * Re-run automated AI for EVERY employee (used by HR threshold save & background scheduler)
     */
    public function evaluateAllEmployees(): int
    {
        $employeeIds = DB::table('users')
            ->where('role', 'employee')
            ->pluck('id');

        foreach ($employeeIds as $id) {
            $this->evaluateEmployee((int) $id);
        }

        return $employeeIds->count();
    }

    /**
     * Get live AI triage list for the Manager Dashboard (sorted highest risk first)
     */
    public function getTeamInsights(): array
    {
        $employees = DB::table('users')
            ->where('role', 'employee')
            ->orderBy('name')
            ->get();

        $pk = Schema::hasColumn('burnout_assessments', 'assessment_id') ? 'assessment_id' : 'id';
        $cols = Schema::hasTable('burnout_assessments')
            ? Schema::getColumnListing('burnout_assessments')
            : [];

        $scoreCol = collect(['calculated_score', 'risk_score', 'burnout_score', 'score'])
            ->first(fn($c) => in_array($c, $cols, true));
        $tierCol = collect(['risk_level', 'risk_tier', 'tier'])
            ->first(fn($c) => in_array($c, $cols, true));
        $summaryCol = collect(['ai_summary', 'summary'])
            ->first(fn($c) => in_array($c, $cols, true));

        $results = [];

        foreach ($employees as $emp) {
            $latest = DB::table('burnout_assessments')
                ->where('user_id', $emp->id)
                ->orderByDesc($pk)
                ->first();

            // Auto-assess on the fly if this employee has never been scored yet
            if (!$latest) {
                $fresh = $this->evaluateEmployee((int) $emp->id);
                $score = $fresh['calculated_score'];
                $tier = $fresh['risk_level'];
                $summary = $fresh['ai_summary'];
                $updated = $fresh['assessed_at'];
            } else {
                $score = $scoreCol ? (int) ($latest->{$scoreCol} ?? 0) : 0;
                $tier = $tierCol ? (string) ($latest->{$tierCol} ?? 'Low') : ($score >= 70 ? 'High' : ($score >= 40 ? 'Moderate' : 'Low'));
                $summary = $summaryCol ? (string) ($latest->{$summaryCol} ?? '') : '';
                $updated = $latest->assessed_at ?? $latest->created_at ?? null;
            }

            $openTickets = DB::table('issue_tickets')
                ->where('user_id', $emp->id)
                ->where('status', 'open')
                ->count();

            $managerAction = match (strtolower($tier)) {
                'high' => "Immediate 1-on-1 check-in required. Click 'Relieve Workload' and redistribute overtime tasks.",
                'moderate' => 'Monitor weekly overtime closely and help clear pending blockers before fatigue escalates.',
                default => 'Healthy operating range. Maintain current sprint capacity.',
            };

            $results[] = [
                'user_id'        => $emp->id,
                'name'           => $emp->name,
                'email'          => $emp->email,
                'score'          => $score,
                'tier'           => ucfirst(strtolower($tier)),
                'summary'        => $summary,
                'open_tickets'   => $openTickets,
                'manager_action' => $managerAction,
                'updated_at'     => $updated,
            ];
        }

        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
        return $results;
    }

    /**
     * Get live Executive AI Briefing for the HR Dashboard
     */
    public function getOrganizationBriefing(): array
    {
        $team = $this->getTeamInsights();
        $total = count($team);

        $high = count(array_filter($team, fn($e) => strtolower($e['tier']) === 'high'));
        $moderate = count(array_filter($team, fn($e) => strtolower($e['tier']) === 'moderate'));
        $low = count(array_filter($team, fn($e) => strtolower($e['tier']) === 'low'));

        $avgBurnout = $total > 0
            ? (int) round(array_sum(array_column($team, 'score')) / $total)
            : 0;
        $healthScore = max(0, min(100, 100 - $avgBurnout));

        $highestRiskEmp = $team[0] ?? null;

        if ($high > 0) {
            $headline = "{$high} of {$total} monitored employee(s) are currently flagged in High Burnout Risk.";
            $policyAdvice = "Priority focus: {$highestRiskEmp['name']} ({$highestRiskEmp['score']}/100). Notify managers to trigger workload relief and review weekly overtime caps.";
        } elseif ($moderate > 0) {
            $headline = "No High-Risk alerts, but {$moderate} employee(s) show early Moderate fatigue signals.";
            $policyAdvice = 'Encourage regular wellbeing check-ins and keep weekly overtime below your configured HR threshold.';
        } else {
            $headline = 'Organization workforce health is stable with zero elevated burnout alerts.';
            $policyAdvice = 'Current HR thresholds and workload distribution are performing well.';
        }

        return [
            'total'          => $total,
            'high'           => $high,
            'moderate'       => $moderate,
            'low'            => $low,
            'avg_burnout'    => $avgBurnout,
            'health_score'   => $healthScore,
            'headline'       => $headline,
            'policy_advice'  => $policyAdvice,
            'highest_risk'   => $highestRiskEmp,
            'team'           => $team,
        ];
    }
}