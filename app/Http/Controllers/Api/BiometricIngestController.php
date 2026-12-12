<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BurnoutAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BiometricIngestController extends Controller
{
    public function store(Request $request, BurnoutAiService $aiService)
    {
        Log::info('HC Webhook Payload:', $request->all());

        // 1. Handle HC Webhook (Health Connect JSON payload)
        if ($request->has('heart_rate') || $request->has('oxygen_saturation')) {
            $hrRecords   = is_array($request->input('heart_rate')) ? $request->input('heart_rate') : [];
            $spo2Records = is_array($request->input('oxygen_saturation')) ? $request->input('oxygen_saturation') : [];

            if (empty($hrRecords) && empty($spo2Records)) {
                return response()->json([
                    'status'  => 'skipped',
                    'message' => 'No heart rate or SpO2 records in payload',
                ], 200);
            }

            $latestRow = DB::table('biometric_logs')
                ->where('user_id', 4)
                ->orderByDesc('biometric_id')
                ->first();

            $bpm = null;
            $syncTime = now();

            if (!empty($hrRecords)) {
                $latestHr = $hrRecords[array_key_last($hrRecords)];
                $bpm = (int) round($latestHr['bpm'] ?? $latestHr['avg'] ?? 0);
                if (isset($latestHr['time'])) {
                    $syncTime = Carbon::parse($latestHr['time'])->setTimezone('Asia/Kuala_Lumpur');
                }
            }

            if ($bpm === null || $bpm < 30 || $bpm > 250) {
                $bpm = (int) ($latestRow->heart_rate_bpm ?? 78);
            }

            $spo2 = null;
            if (!empty($spo2Records)) {
                $latestSpo2 = $spo2Records[array_key_last($spo2Records)];
                $parsedSpo2 = (int) round($latestSpo2['percentage'] ?? $latestSpo2['spo2'] ?? 0);
                if ($parsedSpo2 >= 70 && $parsedSpo2 <= 100) {
                    $spo2 = $parsedSpo2;
                }
                if (empty($hrRecords) && isset($latestSpo2['time'])) {
                    $syncTime = Carbon::parse($latestSpo2['time'])->setTimezone('Asia/Kuala_Lumpur');
                }
            }

            if ($spo2 === null) {
                $spo2 = (int) ($latestRow->spo2 ?? 98);
            }

            $id = DB::table('biometric_logs')->insertGetId([
                'user_id'        => 4,
                'heart_rate_bpm' => $bpm,
                'spo2'           => $spo2,
                'stress_level'   => $latestRow->stress_level ?? null,
                'sleep_minutes'  => $latestRow->sleep_minutes ?? null,
                'sync_timestamp' => $syncTime,
            ], 'biometric_id');

            // Automatically recalculate AI burnout risk on every smartwatch sync
            $aiResult = $aiService->evaluateEmployee(4);

            return response()->json([
                'status'         => 'success',
                'source'         => 'health_connect',
                'biometric_id'   => $id,
                'heart_rate_bpm' => $bpm,
                'spo2'           => $spo2,
                'ai_score'       => $aiResult['calculated_score'],
                'ai_risk_level'  => $aiResult['risk_level'],
            ], 201);
        }

        // 2. Fallback direct JSON endpoint
        $validated = $request->validate([
            'heart_rate'    => 'required|integer|min:30|max:250',
            'spo2'          => 'nullable|integer|min:70|max:100',
            'stress_level'  => 'nullable|integer|min:1|max:100',
            'sleep_minutes' => 'nullable|integer|min:0|max:1440',
        ]);

        $id = DB::table('biometric_logs')->insertGetId([
            'user_id'        => 4,
            'heart_rate_bpm' => $validated['heart_rate'],
            'spo2'           => $validated['spo2'] ?? 98,
            'stress_level'   => $validated['stress_level'] ?? null,
            'sleep_minutes'  => $validated['sleep_minutes'] ?? null,
            'sync_timestamp' => now(),
        ], 'biometric_id');

        $aiResult = $aiService->evaluateEmployee(4);

        return response()->json([
            'status'        => 'success',
            'biometric_id'  => $id,
            'ai_score'      => $aiResult['calculated_score'],
            'ai_risk_level' => $aiResult['risk_level'],
        ], 201);
    }
}