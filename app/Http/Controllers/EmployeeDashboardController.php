<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\BurnoutAiService;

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

        $taskPk = Schema::hasColumn('task_logs', 'task_id') ? 'task_id' : 'id';

     $activeTasks = DB::table('task_logs')
         ->where('user_id', $userId)
         ->whereIn('status', ['in_progress', 'pending'])
         ->select("{$taskPk} as id", 'task_title', 'hours_spent', 'overtime_hours', 'log_date')
         ->orderByDesc('log_date')
         ->orderByDesc($taskPk)
         ->get();

     return view('employee.dashboard', [
         'weeklyOvertime'   => $weeklyOvertime,
         'lastTask'         => $lastTask,
         'lastWellbeing'    => $lastWellbeing,
         'latestAssessment' => $latestAssessment,
         'activeTasks'      => $activeTasks,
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

    public function completeTask(Request $request, $id)
 {
     abort_if(($request->user()->role ?? 'employee') !== 'employee', 403);

     $userId = Auth::id();
     $taskPk = Schema::hasColumn('task_logs', 'task_id') ? 'task_id' : 'id';

     DB::table('task_logs')
         ->where($taskPk, $id)
         ->where('user_id', $userId)
         ->update([
             'status'     => 'completed',
             'updated_at' => now(),
         ]);

     $this->runRiskAnalysis($userId);

     return back()->with('success_workload', '✅ Task marked as completed and AI burnout score updated!');
 }

    private function runRiskAnalysis($userId)
{
    return app(BurnoutAiService::class)->evaluateEmployee((int) $userId);
}
}