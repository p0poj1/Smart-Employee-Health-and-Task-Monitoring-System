<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        abort_if((Auth::user()->role ?? 'employee') !== 'employee', 403, 'Access denied: Employee portal only.');

        $userId = Auth::id();

        $weeklyOvertime = (float) DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('log_date', '>=', now('Asia/Kuala_Lumpur')->subDays(7)->toDateString())
            ->sum('overtime_hours');

        $lastTask = DB::table('task_logs')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('log_date')
            ->first();

        $lastWellbeing = DB::table('wellbeing_checkins')
            ->where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->orderByDesc('checkin_date')
            ->first();

        $latestAssessment = DB::table('burnout_assessments')
            ->where('user_id', $userId)
            ->orderByDesc('assessment_id')
            ->first();

        // Auto-generate initial assessment if none exists yet for this employee
        if (!$latestAssessment) {
            $this->runRiskAnalysis($userId);
            $latestAssessment = DB::table('burnout_assessments')
                ->where('user_id', $userId)
                ->orderByDesc('assessment_id')
                ->first();
        }

        return view('employee.dashboard', [
            'weeklyOvertime'   => $weeklyOvertime,
            'lastTask'         => $lastTask,
            'lastWellbeing'    => $lastWellbeing,
            'latestAssessment' => $latestAssessment,
        ]);
    }

    public function storeWorkload(Request $request)
    {
        abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

        $data = $request->validate([
            'task_title'     => 'required|string|max:150',
            'hours_spent'    => 'required|numeric|min:0|max:99.99',
            'overtime_hours' => 'required|numeric|min:0|max:99.99',
            'log_date'       => 'required|date',
        ]);

        $userId = Auth::id();

        DB::table('task_logs')->insert([
            'user_id'        => $userId,
            'task_title'     => $data['task_title'],
            'hours_spent'    => $data['hours_spent'],
            'overtime_hours' => $data['overtime_hours'],
            'log_date'       => $data['log_date'],
            'status'         => 'in_progress',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $this->runRiskAnalysis($userId);

        return back()->with('success_workload', '✅ Workload record saved and AI burnout score updated!');
    }

    public function storeWellbeing(Request $request)
    {
        abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

        $data = $request->validate([
            'mood_level'   => 'required|integer|min:1|max:5',
            'energy_level' => 'required|integer|min:1|max:5',
            'stress_level' => 'required|integer|min:1|max:5',
        ]);

        $userId = Auth::id();
        $today  = now('Asia/Kuala_Lumpur')->toDateString();

        DB::table('wellbeing_checkins')->updateOrInsert(
            ['user_id' => $userId, 'checkin_date' => $today],
            [
                'mood_level'   => $data['mood_level'],
                'energy_level' => $data['energy_level'],
                'stress_level' => $data['stress_level'],
                'updated_at'   => now(),
            ]
        );

        $this->runRiskAnalysis($userId);

        return back()->with('success_wellbeing', '✅ Wellbeing check-in confirmed and AI burnout score updated!');
    }

    public function storeIssue(Request $request)
    {
        abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

        $data = $request->validate([
            'subject'  => 'required|string|max:150',
            'category' => 'required|in:workload,blocker',
        ]);

        try {
            DB::table('issue_tickets')->insert([
                'user_id'    => Auth::id(),
                'subject'    => $data['subject'],
                'category'   => $data['category'],
                'status'     => 'open',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success_issue', '🚨 Issue reported successfully! Your manager has been notified.');
        } catch (\Exception $e) {
            return back()->with('error_issue', '❌ DB ERROR: ' . $e->getMessage());
        }
    }

    public function storeManualBiometrics(Request $request)
    {
        abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

        $data = $request->validate([
            'sleep_hours'  => 'required|numeric|min:0|max:24',
            'stress_level' => 'required|integer|min:1|max:100',
        ]);

        $userId       = Auth::id();
        $sleepMinutes = (int) round($data['sleep_hours'] * 60);

        $latest = DB::table('biometric_logs')
            ->where('user_id', $userId)
            ->orderByDesc('biometric_id')
            ->first();

        if ($latest) {
            DB::table('biometric_logs')
                ->where('biometric_id', $latest->biometric_id)
                ->update([
                    'stress_level'  => $data['stress_level'],
                    'sleep_minutes' => $sleepMinutes,
                ]);
        } else {
            DB::table('biometric_logs')->insert([
                'user_id'        => $userId,
                'heart_rate_bpm' => 78,
                'spo2'           => 98,
                'stress_level'   => $data['stress_level'],
                'sleep_minutes'  => $sleepMinutes,
                'sync_timestamp' => now(),
            ]);
        }

        $this->runRiskAnalysis($userId);

        return back()->with('success_biometric', '✅ Sleep hours & watch stress updated and AI score recalculated!');
    }

    public function resetManualBiometrics(Request $request)
    {
        abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

        $userId = Auth::id();

        $latest = DB::table('biometric_logs')
            ->where('user_id', $userId)
            ->orderByDesc('biometric_id')
            ->first();

        if ($latest) {
            DB::table('biometric_logs')
                ->where('biometric_id', $latest->biometric_id)
                ->update([
                    'stress_level'  => null,
                    'sleep_minutes' => null,
                ]);
        }

        $this->runRiskAnalysis($userId);

        return back()->with('success_biometric', '🔄 Sleep hours and watch stress reset to default (--).');
    }

    private function runRiskAnalysis(int $userId): void
    {
        // 1. Try running Python engine first if Python & mysql-connector are installed
        $scriptPath = base_path('python_engine/burnout_engine.py');
        if (file_exists($scriptPath)) {
            $output = @shell_exec('python ' . escapeshellarg($scriptPath) . ' ' . $userId . ' 2>&1');
            if ($output && str_contains($output, '"calculated_score"')) {
                return;
            }
        }

        // 2. Native PHP Fallback Engine (same 40/35/25 weighted formula)
        $bio = DB::table('biometric_logs')
            ->where('user_id', $userId)
            ->orderByDesc('biometric_id')
            ->first();

        $heartRate    = $bio->heart_rate_bpm ?? 75;
        $sleepMinutes = $bio->sleep_minutes ?? 420;

        $totalOt = (float) DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('log_date', '>=', now('Asia/Kuala_Lumpur')->subDays(7)->toDateString())
            ->sum('overtime_hours');

        $activeTasks = DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('status', 'in_progress')
            ->count();

        $checkin = DB::table('wellbeing_checkins')
            ->where('user_id', $userId)
            ->orderByDesc('checkin_date')
            ->orderByDesc('updated_at')
            ->first();

        $mood   = $checkin->mood_level ?? 4;
        $energy = $checkin->energy_level ?? 4;
        $stress = $checkin->stress_level ?? 2;

        $score   = 0.0;
        $recs    = [];
        $factors = [];

        // A. Biometrics Factor (Max 40)
        $sleepHours = $sleepMinutes / 60.0;
        if ($sleepHours < 5.0) {
            $score += 25;
            $factors[] = sprintf('critical sleep deficit (%.1f hrs)', $sleepHours);
            $recs[] = 'Sleep is below 5 hours. Aim for at least 7 hours of recovery tonight.';
        } elseif ($sleepHours < 6.5) {
            $score += 12;
            $factors[] = sprintf('short sleep (%.1f hrs)', $sleepHours);
            $recs[] = 'Sleep duration is slightly low. Try winding down 30 minutes earlier.';
        }

        if ($heartRate > 95) {
            $score += 15;
            $factors[] = "elevated heart rate ({$heartRate} bpm)";
            $recs[] = 'Resting heart rate is elevated. Take a 5-minute breathing break.';
        }

        // B. Workload & Overtime Factor (Max 35)
        if ($totalOt > 15) {
            $score += 25;
            $factors[] = sprintf('heavy overtime (%.1f hrs)', $totalOt);
            $recs[] = 'Weekly overtime exceeds 15 hours. Redistribute tasks or schedule recovery time.';
        } elseif ($totalOt > 8) {
            $score += 12;
            $factors[] = sprintf('moderate overtime (%.1f hrs)', $totalOt);
            $recs[] = 'Overtime is climbing. Take a 10-minute break every 2 hours.';
        }

        if ($activeTasks > 5) {
            $score += 10;
            $factors[] = "{$activeTasks} active tasks";
            $recs[] = 'Multiple tasks are running concurrently. Prioritize by deadline.';
        }

        // C. Subjective Wellbeing Factor (Max 25)
        if ($energy <= 2) {
            $score += 15;
            $factors[] = 'low energy level';
            $recs[] = 'Energy is low. Stay hydrated and avoid late-night work sessions.';
        }
        if ($mood <= 2 || $stress >= 4) {
            $score += 10;
            $factors[] = 'high workplace/emotional stress';
            $recs[] = 'Stress levels are elevated. Check in with your manager if workload feels heavy.';
        }

        $finalScore = round(min($score, 100.0), 2);
        $riskTier   = $finalScore >= 70 ? 'High' : ($finalScore >= 40 ? 'Moderate' : 'Low');

        if (empty($recs)) {
            $recs[] = 'Your workload and physiological balance are optimal. Keep it up!';
        }

        $aiSummary = "Burnout Score: {$finalScore}/100 ({$riskTier} Risk). "
            . (!empty($factors) ? 'Detected factors: ' . implode(', ', $factors) . '.' : 'All indicators are within healthy ranges.');

        DB::table('burnout_assessments')->insert([
            'user_id'          => $userId,
            'calculated_score' => $finalScore,
            'risk_tier'        => $riskTier,
            'recommendation'   => implode(' | ', $recs),
            'ai_summary'       => $aiSummary,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}