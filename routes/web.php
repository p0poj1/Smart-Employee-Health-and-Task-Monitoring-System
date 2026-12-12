<?php

use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\ProfileController;
use App\Services\BurnoutAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Role-Based Central Dispatcher
Route::get('/dashboard', function () {
    $role = auth()->user()->role ?? 'employee';

    return match ($role) {
        'manager' => redirect()->route('manager.dashboard'),
        'hr'      => redirect()->route('hr.dashboard'),
        default   => redirect()->route('employee.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected Role Routes
Route::middleware(['auth'])->group(function () {

    // ==========================================
    // EMPLOYEE PORTAL & AI ENGINE ROUTES
    // ==========================================
    Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
    Route::post('/employee/checkin/workload', [EmployeeDashboardController::class, 'storeWorkload'])->name('employee.checkin.workload');
    Route::post('/employee/checkin/wellbeing', [EmployeeDashboardController::class, 'storeWellbeing'])->name('employee.checkin.wellbeing');
    Route::post('/employee/report-issue', [EmployeeDashboardController::class, 'storeIssue'])->name('employee.report.issue');
    Route::post('/employee/biometrics/manual', [EmployeeDashboardController::class, 'storeManualBiometrics'])->name('employee.biometrics.manual');
    Route::post('/employee/biometrics/reset', [EmployeeDashboardController::class, 'resetManualBiometrics'])->name('employee.biometrics.reset');
    Route::post('/employee/tasks/{id}/complete', [EmployeeDashboardController::class, 'completeTask'])->name('employee.tasks.complete');

    // ==========================================
    // MANAGER PORTAL & SUPERVISORY ROUTES
    // ==========================================
    Route::get('/manager/dashboard', function (BurnoutAiService $aiService) {
        abort_if(auth()->user()->role !== 'manager', 403, 'Access denied: Manager portal only.');
        $teamAi = $aiService->getTeamInsights();
        return view('manager.dashboard', compact('teamAi'));
    })->name('manager.dashboard');

    Route::post('/manager/tickets/{id}/resolve', function ($id) {
        abort_if(auth()->user()->role !== 'manager', 403);

        $pk = Schema::hasColumn('issue_tickets', 'ticket_id') ? 'ticket_id' : 'id';

        DB::table('issue_tickets')
            ->where($pk, $id)
            ->update([
                'status'     => 'resolved',
                'updated_at' => now(),
            ]);

        return back()->with('success_manager', '✅ Ticket marked as resolved.');
    })->name('manager.tickets.resolve');

    Route::post('/manager/relieve/{userId}', function ($userId, BurnoutAiService $aiService) {
        abort_if(auth()->user()->role !== 'manager', 403);

        $employee = DB::table('users')->where('id', $userId)->first();

        DB::table('task_logs')
            ->where('user_id', $userId)
            ->whereIn('status', ['in_progress', 'pending'])
            ->update([
                'status'     => 'completed',
                'updated_at' => now(),
            ]);

        DB::table('issue_tickets')
            ->where('user_id', $userId)
            ->where('status', 'open')
            ->update([
                'status'     => 'resolved',
                'updated_at' => now(),
            ]);

        // Re-evaluate employee automatically after manager intervention
        $aiService->evaluateEmployee((int) $userId);

        $name = $employee->name ?? 'Employee';
        return back()->with('success_manager', "✅ Workload relief initiated for {$name}. Active tasks & open strain tickets cleared, and AI risk refreshed.");
    })->name('manager.relieve');

    // ==========================================
    // HR PORTAL & GOVERNANCE ROUTES
    // ==========================================
    Route::get('/hr/dashboard', function (BurnoutAiService $aiService) {
        abort_if(auth()->user()->role !== 'hr', 403, 'Access denied: HR portal only.');
        $aiBriefing = $aiService->getOrganizationBriefing();
        return view('hr.dashboard', compact('aiBriefing'));
    })->name('hr.dashboard');

    Route::post('/hr/thresholds', function (Request $request, BurnoutAiService $aiService) {
        abort_if($request->user()->role !== 'hr', 403);

        $data = $request->validate([
            'max_overtime' => 'required|numeric|min:1|max:40',
            'min_spo2'     => 'required|integer|min:80|max:100',
            'max_hr'       => 'required|integer|min:60|max:180',
        ]);

        file_put_contents(storage_path('app/hr_thresholds.json'), json_encode($data, JSON_PRETTY_PRINT));

        // Automatically recalculate AI burnout scores for ALL employees under the new HR rules
        $count = $aiService->evaluateAllEmployees();

        return back()->with('success_thresholds', "✅ Global thresholds saved & Automated AI re-assessed {$count} employee(s)!");
    })->name('hr.thresholds.save');

    // Default Breeze Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';