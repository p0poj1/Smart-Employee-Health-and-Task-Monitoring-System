<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $weeklyOvertime = DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('log_date', '>=', now()->subDays(7)->toDateString())
            ->sum('overtime_hours');

        $latestAssessment = DB::table('burnout_assessments')
            ->where('user_id', $userId)
            ->orderByDesc('assessment_id')
            ->first();

        return view('employee.dashboard', [
            'weeklyOvertime'   => $weeklyOvertime,
            'latestAssessment' => $latestAssessment,
        ]);
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'task_title'     => 'required|string|max:150',
            'hours_spent'    => 'required|numeric|min:0|max:24',
            'overtime_hours' => 'required|numeric|min:0|max:24',
            'log_date'       => 'required|date',
        ]);

        $userId = Auth::id();

        DB::table('task_logs')->insert([
            'user_id'        => $userId,
            'task_title'     => $validated['task_title'],
            'hours_spent'    => $validated['hours_spent'],
            'overtime_hours' => $validated['overtime_hours'],
            'log_date'       => $validated['log_date'],
            'status'         => 'in_progress',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $this->runRiskAnalysis($userId);

        return back()->with('success', 'Rekod tugasan berjaya disimpan dan skor AI dikemas kini!');
    }

    public function storeWellbeing(Request $request)
    {
        $validated = $request->validate([
            'mood_level'   => 'required|integer|min:1|max:5',
            'energy_level' => 'required|integer|min:1|max:5',
            'stress_level' => 'required|integer|min:1|max:5',
        ]);

        $userId = Auth::id();

        DB::table('wellbeing_checkins')->insert([
            'user_id'      => $userId,
            'mood_level'   => $validated['mood_level'],
            'energy_level' => $validated['energy_level'],
            'stress_level' => $validated['stress_level'],
            'checkin_date' => now()->toDateString(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $this->runRiskAnalysis($userId);

        return back()->with('success', 'Wellbeing check-in harian disimpan dan analisis AI telah dikemas kini!');
    }

    public function storeBlocker(Request $request)
    {
        $validated = $request->validate([
            'subject'  => 'required|string|max:200',
            'category' => 'required|string|max:100',
        ]);

        DB::table('issue_tickets')->insert([
            'user_id'     => Auth::id(),
            'subject'     => $validated['subject'],
            'category'    => $validated['category'],
            'status'      => 'open',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return back()->with('success', 'Laporan blocker telah dihantar kepada pengurus!');
    }

    private function runRiskAnalysis(int $userId): void
    {
        // 1. Jika skrip Python tersedia & Python dipasang, cuba jalankan skrip Python dahulu
        $scriptPath = base_path('python_engine/burnout_engine.py');
        if (file_exists($scriptPath)) {
            $output = @shell_exec('python ' . escapeshellarg($scriptPath) . ' ' . $userId . ' 2>&1');
            if ($output && str_contains($output, '"calculated_score"')) {
                return;
            }
        }

        // 2. Enjin Pengiraan Risiko & Cadangan AI Terbina Dalam (PHP Native)
        $bio = DB::table('biometric_logs')
            ->where('user_id', $userId)
            ->orderByDesc('biometric_id')
            ->first();

        $heartRate = $bio->heart_rate_bpm ?? 75;
        $sleepMinutes = $bio->sleep_minutes ?? 420;

        $totalOt = (float) DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('log_date', '>=', now()->subDays(7)->toDateString())
            ->sum('overtime_hours');

        $activeTasks = DB::table('task_logs')
            ->where('user_id', $userId)
            ->where('status', 'in_progress')
            ->count();

        $checkin = DB::table('wellbeing_checkins')
            ->where('user_id', $userId)
            ->orderByDesc('checkin_id')
            ->first();

        $mood = $checkin->mood_level ?? 4;
        $energy = $checkin->energy_level ?? 4;
        $stress = $checkin->stress_level ?? 2;

        $score = 0.0;
        $recs = [];
        $factors = [];

        // A. Faktor Biometrik (Max 40)
        $sleepHours = $sleepMinutes / 60.0;
        if ($sleepHours < 5.0) {
            $score += 25;
            $factors[] = sprintf('tidur kritikal (%.1f jam)', $sleepHours);
            $recs[] = 'Tidur kurang dari 5 jam. Sasarkan rehat minimum 7 jam malam ini.';
        } elseif ($sleepHours < 6.5) {
            $score += 12;
            $factors[] = sprintf('tidur singkat (%.1f jam)', $sleepHours);
            $recs[] = 'Tempoh tidur agak singkat. Cuba tidur 30 minit lebih awal.';
        }

        if ($heartRate > 95) {
            $score += 15;
            $factors[] = "degupan jantung tinggi ({$heartRate} bpm)";
            $recs[] = 'Kadar degupan jantung rehat tinggi. Ambil masa 5 minit untuk latihan pernafasan.';
        }

        // B. Faktor Overtime & Tugasan (Max 35)
        if ($totalOt > 15) {
            $score += 25;
            $factors[] = sprintf('overtime tinggi (%.1f jam)', $totalOt);
            $recs[] = 'Overtime melebihi 15 jam minggu ini. Agihkan semula tugasan atau jadualkan rehat.';
        } elseif ($totalOt > 8) {
            $score += 12;
            $factors[] = sprintf('overtime sederhana (%.1f jam)', $totalOt);
            $recs[] = 'Overtime mula meningkat. Ambil rehat pendek 10 minit setiap 2 jam.';
        }

        if ($activeTasks > 5) {
            $score += 10;
            $factors[] = "{$activeTasks} tugasan aktif";
            $recs[] = 'Banyak tugasan sedang berjalan serentak. Susun keutamaan mengikut tarikh akhir.';
        }

        // C. Faktor Wellbeing Check-in (Max 25)
        if ($energy <= 2) {
            $score += 15;
            $factors[] = 'tahap tenaga rendah';
            $recs[] = 'Tahap tenaga rendah. Pastikan hidrasi mencukupi dan elakkan kerja lewat malam.';
        }
        if ($mood <= 2 || $stress >= 4) {
            $score += 10;
            $factors[] = 'tekanan emosi/kerja tinggi';
            $recs[] = 'Tahap tekanan meningkat. Bincang dengan pengurus jika beban kerja terlalu berat.';
        }

        $finalScore = round(min($score, 100.0), 2);
        $riskTier = $finalScore >= 70 ? 'High' : ($finalScore >= 40 ? 'Moderate' : 'Low');

        if (empty($recs)) {
            $recs[] = 'Keseimbangan kerja dan kesihatan anda berada pada tahap optimum. Teruskan!';
        }

        $aiSummary = "Skor burnout: {$finalScore}/100 ({$riskTier} Risk). "
            . (!empty($factors) ? 'Faktor dikesan: ' . implode(', ', $factors) . '.' : 'Semua indikator berada dalam paras sihat.');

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