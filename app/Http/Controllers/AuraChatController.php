<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AuraChatController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'vitals'  => ['nullable', 'array'],
        ]);

        $apiKey = env('GROQ_API_KEY');
        if (empty($apiKey)) {
            return response()->json([
                'ok'       => false,
                'fallback' => true,
                'reason'   => 'missing_api_key',
            ]);
        }

        $user = Auth::user();
        $firstName = explode(' ', trim($user->name ?? 'Employee'))[0];
        $v = $validated['vitals'] ?? [];

        $bpm      = isset($v['bpm']) && $v['bpm'] !== null ? $v['bpm'] . ' BPM' : 'not synced yet';
        $spo2     = isset($v['spo2']) && $v['spo2'] !== null ? $v['spo2'] . '%' : 'not synced yet';
        $stress   = isset($v['stress']) && $v['stress'] !== null ? $v['stress'] . '/100' : 'not logged';
        $sleep    = isset($v['sleepHrs']) && $v['sleepHrs'] !== null ? $v['sleepHrs'] . ' hours' : 'not logged';
        $aiScore  = $v['aiScore'] ?? 0;
        $aiTier   = $v['aiTier'] ?? 'Low';
        $aiNotes  = $v['aiSummary'] ?? 'Within normal baseline thresholds.';
        $overtime = $v['weeklyOvertime'] ?? 0;
        $tasks    = $v['activeTasks'] ?? 0;

        $systemPrompt = <<<PROMPT
You are Aura, an empathetic, concise AI wellness co-pilot inside SEHTMS (Smart Employee Health & Task Monitoring System).
You are chatting with {$firstName}. Use their live telemetry and workload snapshot below when relevant:
- Burnout AI Score: {$aiScore}/100 ({$aiTier} Risk) — {$aiNotes}
- Heart Rate: {$bpm} | SpO2: {$spo2}
- Watch Stress Index: {$stress} | Last Night Sleep: {$sleep}
- Active Tasks: {$tasks} | Weekly Overtime: +{$overtime} hours

Rules:
1. If the employee mentions multiple topics in one message (e.g., sleep, hydration, stress, workload, heart rate), address ALL of them clearly in one well-structured reply.
2. Keep replies brief (3–5 short sentences or concise bullet points), warm, practical, and easy to read in a small chat widget.
3. Reference their actual numbers naturally when helpful, and suggest SEHTMS tools (logging sleep, marking tasks done, or taking a 2-minute break in Aura Recharge Studio) when stressed or tired.
4. Reply in the same language the employee uses (English, Bahasa Melayu, or Manglish).
5. Give general workplace wellness tips only — never diagnose medical conditions or recommend medication.
PROMPT;

        $primaryModel = env('GROQ_MODEL', 'openai/gpt-oss-20b');
        $modelsToTry = array_values(array_unique([$primaryModel, 'openai/gpt-oss-20b', 'openai/gpt-oss-120b']));
        $lastError = 'groq_unreachable';

        foreach ($modelsToTry as $model) {
            $result = $this->callGroq($apiKey, $model, $systemPrompt, $validated['message']);
            if ($result['ok']) {
                return response()->json([
                    'ok'    => true,
                    'reply' => $result['reply'],
                    'model' => $model,
                ]);
            }
            $lastError = $result['error'] ?? $lastError;
        }

        return response()->json([
            'ok'       => false,
            'fallback' => true,
            'reason'   => $lastError,
        ]);
    }

public function songGuide(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt'     => ['required', 'string', 'max:250'],
            'instrument' => ['nullable', 'string', 'max:40'],
        ]);

        $apiKey = env('GROQ_API_KEY');
        if (empty($apiKey)) {
            return response()->json([
                'ok'       => false,
                'fallback' => true,
                'reason'   => 'missing_api_key',
            ]);
        }

        $instrument = $validated['instrument'] ?? 'Celtic Lyre';

        $systemPrompt = <<<PROMPT
You are Aura Harmony, a skilled music arranger for a 21-key diatonic C-Major / A-Minor instrument (range C3 to B5, white keys only).
The user currently selected: {$instrument}.

Rules:
1. Arrange the ACTUAL recognizable main hook, chorus, or famous intro of the exact song requested, transposed to C major or A minor (white keys C3-B5 only).
2. NEVER output a plain scale (like C4 D4 E4 F4 G4 A4 B4) or copy a generic nursery rhyme for a different song.
3. Explicitly state WHICH part of the song you arranged (e.g. Chorus, Main Hook, Intro, Bridge, Verse 1).
4. Give every note a beat length AND a short lyric syllable (for vocal songs, e.g. Hap-, py, Birth-, day) or beat number (for instrumentals, e.g. 1, 2, 3, 4) using NOTE:BEATS:CUE format, and use _:BEATS for rests.
5. Keep the arrangement between 16 and 32 tokens and set a realistic BPM (between 70 and 150).
6. Recommend the best instrument from: Celtic Lyre, Warm Piano, Wood Kalimba, or Japanese Koto.
7. Reply strictly in this format:
Song: <Exact Song Title & Artist>
Section: <Exact Song Part, e.g. Chorus / Intro / Main Hook>
Best Instrument: <Instrument Name>
BPM: <number>
Tip: <1 short rhythm/feel tip>
[NOTES]<space-separated tokens like G4:0.75:Hap- G4:0.25:py A4:1:Birth- G4:1:day _:0.5>[/NOTES]
PROMPT;

        $modelsToTry = ['openai/gpt-oss-120b', 'openai/gpt-oss-20b'];

        foreach ($modelsToTry as $model) {
            $result = $this->callGroq($apiKey, $model, $systemPrompt, $validated['prompt'], 'medium', 1500, 0.7);
            if ($result['ok']) {
                return response()->json([
                    'ok'    => true,
                    'reply' => $result['reply'],
                    'model' => $model,
                ]);
            }
        }

        return response()->json([
            'ok'       => false,
            'fallback' => true,
            'reason'   => 'groq_unreachable',
        ]);
    }

    private function callGroq(
        string $apiKey,
        string $model,
        string $systemPrompt,
        string $userMessage,
        string $reasoningEffort = 'low',
        int $maxTokens = 1024,
        float $temperature = 0.6
    ): array {
        $endpoint = 'https://api.groq.com/openai/v1/chat/completions';
        $payload = [
            'model'                 => $model,
            'messages'              => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userMessage],
            ],
            'temperature'           => $temperature,
            'max_completion_tokens' => $maxTokens,
            'reasoning_effort'      => $reasoningEffort,
            'include_reasoning'     => false,
        ];

        $attempt = function (bool $withoutVerify) use ($apiKey, $endpoint, $payload) {
            $client = Http::withToken($apiKey)->acceptJson()->timeout(18);
            if ($withoutVerify) {
                $client = $client->withoutVerifying();
            }
            return $client->post($endpoint, $payload);
        };

        try {
            $response = $attempt(false);
        } catch (\Throwable $e) {
            try {
                $response = $attempt(true);
            } catch (\Throwable $retryErr) {
                return ['ok' => false, 'error' => $retryErr->getMessage()];
            }
        }

        if ($response->successful()) {
            $content = trim((string) $response->json('choices.0.message.content', ''));
            if ($content !== '') {
                return ['ok' => true, 'reply' => $content];
            }
            return ['ok' => false, 'error' => 'empty_content'];
        }

        return [
            'ok'    => false,
            'error' => $response->status() . ': ' . ($response->json('error.message') ?? 'request_failed'),
        ];
    }
}
