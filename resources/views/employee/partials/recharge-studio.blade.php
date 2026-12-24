<!-- Aura Recharge Studio — Anime Twilight & Neon-Pastel Edition (100% Offline) -->
@php
    $rsStressVal = null;
    $rsSleepVal = null;
    $rsRiskLevel = '';

    if (isset($latestBiometric) && is_object($latestBiometric)) {
        $rsStressVal = $latestBiometric->stress_level ?? null;
        $rsSleepVal = $latestBiometric->sleep_hours ?? null;
    } elseif (isset($biometric) && is_object($biometric)) {
        $rsStressVal = $biometric->stress_level ?? null;
        $rsSleepVal = $biometric->sleep_hours ?? null;
    }

    if (isset($ai) && is_array($ai)) {
        $rsRiskLevel = strtolower((string) ($ai['risk_level'] ?? ''));
    }

    if (($rsStressVal !== null && $rsStressVal >= 70) || in_array($rsRiskLevel, ['high', 'critical'])) {
        $rsSuggestPreset = 'calm_office';
        $rsSuggestTitle = 'High Strain Detected — Calm Office Shield';
        $rsSuggestReason = 'Green Noise (~500Hz) + soft Midnight Rain to mask office chatter and lower mental load.';
    } elseif ($rsSleepVal !== null && $rsSleepVal > 0 && $rsSleepVal < 6.5) {
        $rsSuggestPreset = 'recovery';
        $rsSuggestTitle = 'Low Sleep Recovery — Gentle Unwind';
        $rsSuggestReason = 'Pink Noise + Twilight Ocean waves for soft break recovery without jarring highs.';
    } else {
        $rsSuggestPreset = 'office_focus';
        $rsSuggestTitle = 'Recommended for Office Work — Green Noise';
        $rsSuggestReason = 'Green Noise centers near ~500Hz to gently blend out nearby conversations while you work.';
    }
@endphp

<style>
    @keyframes rsAuroraShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes rsFloatSlow {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes rsSteamRise {
        0% {
            transform: translateY(4px) scale(0.9);
            opacity: 0;
        }

        45% {
            opacity: 0.9;
        }

        100% {
            transform: translateY(-16px) scale(1.15);
            opacity: 0;
        }
    }

    @keyframes rsTilePop {
        0% {
            transform: scale(0.75);
        }

        60% {
            transform: scale(1.12);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes rsHoloSheen {
        0% {
            background-position: -200% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }

    @keyframes rsEqDance {

        0%,
        100% {
            transform: scaleY(0.28);
        }

        50% {
            transform: scaleY(1);
        }
    }

    .rs-aurora-bg {
        background: linear-gradient(125deg, #0f172a, #1e1b4b, #312e81, #4c1d95, #1e293b);
        background-size: 300% 300%;
        animation: rsAuroraShift 12s ease infinite;
    }

    .rs-anime-accent {
        background: linear-gradient(90deg, #f472b6, #a78bfa, #38bdf8, #f472b6);
        background-size: 250% 100%;
        animation: rsAuroraShift 6s ease infinite;
    }

    .rs-glass-panel {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 243, 255, 0.9));
    }

    .rs-float {
        animation: rsFloatSlow 3.6s ease-in-out infinite;
    }

    .rs-tile-reveal {
        animation: rsTilePop 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .rs-steam-1 {
        animation: rsSteamRise 2.2s ease-out infinite;
    }

    .rs-steam-2 {
        animation: rsSteamRise 2.2s ease-out 0.65s infinite;
    }

    .rs-steam-3 {
        animation: rsSteamRise 2.2s ease-out 1.3s infinite;
    }

    .rs-card-perspective {
        perspective: 1000px;
    }

    .rs-card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        transform-style: preserve-3d;
    }

    .rs-card-flipped .rs-card-inner {
        transform: rotateY(180deg);
    }

    .rs-card-face {
        position: absolute;
        inset: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }

    .rs-card-back {
        transform: rotateY(180deg);
    }

    .rs-holo-card {
        background: linear-gradient(135deg, #312e81 0%, #6d28d9 45%, #db2777 100%);
        position: relative;
        overflow: hidden;
    }

    .rs-holo-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 30%, rgba(255, 255, 255, 0.28) 50%, transparent 70%);
        background-size: 200% 100%;
        animation: rsHoloSheen 4.5s linear infinite;
        pointer-events: none;
    }

    .rs-eq-bar {
        width: 4px;
        height: 18px;
        border-radius: 999px;
        transform-origin: bottom;
        transition: opacity 0.25s ease;
    }

    .rs-eq-playing .rs-eq-b1 {
        animation: rsEqDance 0.72s ease-in-out infinite;
    }

    .rs-eq-playing .rs-eq-b2 {
        animation: rsEqDance 0.56s ease-in-out 0.15s infinite;
    }

    .rs-eq-playing .rs-eq-b3 {
        animation: rsEqDance 0.85s ease-in-out 0.3s infinite;
    }

    .rs-eq-playing .rs-eq-b4 {
        animation: rsEqDance 0.62s ease-in-out 0.45s infinite;
    }

    /* ===== AURA HARMONY (4 THEMED INSTRUMENTS + CONSISTENT ANIMATIONS) ===== */
    .rs-hmny-stage {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        transition: background 0.45s ease, border-color 0.45s ease, box-shadow 0.45s ease;
    }

    .rs-hmny-theme-lyre {
        background: radial-gradient(circle at 50% 18%, rgba(52, 211, 153, 0.24), transparent 56%),
            linear-gradient(155deg, #062127 0%, #0d3a3a 48%, #102a43 100%);
        border: 1px solid rgba(52, 211, 153, 0.35);
        --hmny-accent: #34d399;
        --hmny-accent-soft: rgba(52, 211, 153, 0.32);
        --hmny-ring: #6ee7b7;
        --hmny-pad-bg: rgba(255, 253, 245, 0.94);
        --hmny-pad-text: #0f766e;
    }

    .rs-hmny-theme-piano {
        background: radial-gradient(circle at 50% 15%, rgba(251, 191, 36, 0.22), transparent 55%),
            linear-gradient(155deg, #16111c 0%, #271b30 48%, #1a1523 100%);
        border: 1px solid rgba(251, 191, 36, 0.36);
        --hmny-accent: #fbbf24;
        --hmny-accent-soft: rgba(251, 191, 36, 0.32);
        --hmny-ring: #fde68a;
        --hmny-pad-bg: rgba(255, 252, 244, 0.96);
        --hmny-pad-text: #78350f;
    }

    .rs-hmny-theme-kalimba {
        background: radial-gradient(circle at 50% 25%, rgba(245, 158, 11, 0.26), transparent 58%),
            linear-gradient(155deg, #27150c 0%, #432415 50%, #24160f 100%);
        border: 1px solid rgba(251, 146, 60, 0.38);
        --hmny-accent: #fb923c;
        --hmny-accent-soft: rgba(251, 146, 60, 0.34);
        --hmny-ring: #fdba74;
        --hmny-pad-bg: rgba(255, 247, 237, 0.95);
        --hmny-pad-text: #9a3412;
    }

    .rs-hmny-theme-koto {
        background: radial-gradient(circle at 50% 18%, rgba(244, 114, 182, 0.28), transparent 58%),
            linear-gradient(155deg, #1b0b24 0%, #36133a 48%, #1e1336 100%);
        border: 1px solid rgba(244, 114, 182, 0.4);
        --hmny-accent: #f472b6;
        --hmny-accent-soft: rgba(244, 114, 182, 0.36);
        --hmny-ring: #f9a8d4;
        --hmny-pad-bg: rgba(255, 245, 250, 0.95);
        --hmny-pad-text: #9d174d;
    }

    .rs-hmny-staff-row {
        position: relative;
        display: grid;
        grid-template-columns: 34px repeat(7, minmax(0, 1fr));
        gap: 0.5rem;
        align-items: center;
    }

    .rs-hmny-staff-row::before {
        content: "";
        position: absolute;
        left: 36px;
        right: 6px;
        top: 50%;
        height: 18px;
        transform: translateY(-50%);
        background: repeating-linear-gradient(to bottom,
                rgba(255, 255, 255, 0.16) 0px,
                rgba(255, 255, 255, 0.16) 1px,
                transparent 1px,
                transparent 5px);
        pointer-events: none;
        z-index: 0;
    }

    .rs-hmny-pad {
        position: relative;
        z-index: 1;
        width: 100%;
        aspect-ratio: 1 / 1;
        max-width: 60px;
        margin: 0 auto;
        border-radius: 9999px;
        background: var(--hmny-pad-bg);
        color: var(--hmny-pad-text);
        border: 2px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 4px 12px rgba(2, 6, 23, 0.38), inset 0 -3px 6px rgba(15, 23, 42, 0.12);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        transition: transform 0.11s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.14s ease, border-color 0.14s ease, background 0.14s ease;
    }

    .rs-hmny-pad:hover {
        transform: translateY(-2px) scale(1.04);
        border-color: var(--hmny-ring);
        box-shadow: 0 0 14px var(--hmny-accent-soft), 0 6px 14px rgba(2, 6, 23, 0.4);
    }

    .rs-hmny-pad.is-pressed {
        transform: scale(0.88);
        border-color: var(--hmny-accent);
        background: #ffffff;
        box-shadow: 0 0 0 4px var(--hmny-accent-soft), 0 0 22px var(--hmny-accent);
    }

    .rs-hmny-pad.is-guide-next {
        border-color: #fde047;
        box-shadow: 0 0 0 3px rgba(253, 224, 71, 0.65), 0 0 20px rgba(250, 204, 21, 0.85);
        animation: rsHmnyGuidePulse 1.1s ease-in-out infinite;
    }

    @keyframes rsHmnyGuidePulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.09);
        }
    }

    .rs-hmny-keycap {
        position: absolute;
        top: -5px;
        right: -4px;
        min-width: 19px;
        height: 19px;
        padding: 0 4px;
        border-radius: 6px;
        background: #0f172a;
        color: #f8fafc;
        border: 1.5px solid var(--hmny-ring);
        font-size: 9px;
        font-weight: 900;
        line-height: 16px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
        transition: background 0.12s ease, color 0.12s ease;
    }

    .rs-hmny-pad.is-pressed .rs-hmny-keycap {
        background: var(--hmny-accent);
        color: #0f172a;
    }

    .rs-hmny-ripple {
        position: absolute;
        width: 58px;
        height: 58px;
        margin-left: -29px;
        margin-top: -29px;
        border-radius: 9999px;
        border: 2.5px solid var(--hmny-ring);
        box-shadow: 0 0 14px var(--hmny-accent);
        pointer-events: none;
        animation: rsHmnyRippleOut 0.55s ease-out forwards;
    }

    @keyframes rsHmnyRippleOut {
        0% {
            transform: scale(0.75);
            opacity: 0.95;
        }

        100% {
            transform: scale(1.85);
            opacity: 0;
        }
    }

    .rs-hmny-particle {
        position: absolute;
        pointer-events: none;
        will-change: transform, opacity;
        animation: rsHmnyParticleFloat var(--p-dur, 1.05s) cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes rsHmnyParticleFloat {
        0% {
            transform: translate(-50%, -50%) translate(0px, 0px) rotate(var(--p-rot0, 0deg)) scale(0.6);
            opacity: 0;
        }

        18% {
            opacity: 1;
        }

        100% {
            transform: translate(-50%, -50%) translate(var(--p-dx, 0px), var(--p-dy, -75px)) rotate(var(--p-rot1, 35deg)) scale(1.12);
            opacity: 0;
        }
    }

    .rs-hmny-inst-btn {
        border-radius: 0.75rem;
        padding: 0.45rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 800;
        transition: all 0.18s ease;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
    }

    .rs-hmny-inst-btn:hover {
        transform: translateY(-1px);
    }

    .rs-hmny-inst-btn.is-active-lyre {
        background: linear-gradient(90deg, #059669, #0d9488);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .rs-hmny-inst-btn.is-active-piano {
        background: linear-gradient(90deg, #d97706, #9333ea);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
    }

    .rs-hmny-inst-btn.is-active-kalimba {
        background: linear-gradient(90deg, #c2410c, #d97706);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(194, 65, 12, 0.3);
    }

    .rs-hmny-inst-btn.is-active-koto {
        background: linear-gradient(90deg, #db2777, #7c3aed);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(219, 39, 119, 0.3);
    }

    /* ===== CAFÉ MEMORY & NOISE GUIDE ACTIVE PILLS (Zero Build Needed) ===== */
    .rs-mem-pack-active-all {
        background: linear-gradient(90deg, #d946ef, #6366f1);
        color: #ffffff;
        border-color: transparent;
    }

    .rs-mem-pack-active-meals {
        background: linear-gradient(90deg, #ec4899, #f59e0b);
        color: #ffffff;
        border-color: transparent;
    }

    .rs-mem-pack-active-drinks {
        background: linear-gradient(90deg, #38bdf8, #06b6d4);
        color: #ffffff;
        border-color: transparent;
    }

    .rs-mem-pack-active-desserts {
        background: linear-gradient(90deg, #10b981, #14b8a6);
        color: #ffffff;
        border-color: transparent;
    }

    .rs-noise-guide-card {
        border-radius: 0.9rem;
        padding: 0.7rem 0.85rem;
        text-align: left;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .rs-noise-guide-card:hover {
        transform: translateY(-1px);
    }

    .rs-noise-guide-active-green {
        border: 1.5px solid #10b981;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(20, 184, 166, 0.05));
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.14);
    }

    .rs-noise-guide-active-brown {
        border: 1.5px solid #f59e0b;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(244, 63, 94, 0.05));
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.14);
    }

    .rs-noise-guide-active-pink {
        border: 1.5px solid #ec4899;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.12), rgba(168, 85, 247, 0.05));
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.14);
    }
</style>

<div id="aura-recharge-studio"
    class="rounded-3xl shadow-xl border border-indigo-200/80 overflow-hidden bg-white scroll-mt-8">

    <!-- Animated Neon Top Accent Line -->
    <div class="h-1.5 w-full rs-anime-accent"></div>

    <!-- Anime Twilight Aurora Header -->
    <div class="rs-aurora-bg p-6 sm:px-8 text-white relative overflow-hidden">
        <div class="pointer-events-none absolute -top-12 -right-12 w-52 h-52 rounded-full bg-fuchsia-500/25 blur-3xl">
        </div>
        <div class="pointer-events-none absolute -bottom-16 left-1/3 w-56 h-56 rounded-full bg-cyan-400/20 blur-3xl">
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-2xl rs-anime-accent p-[2px] shadow-lg shadow-fuchsia-500/20 shrink-0 rs-float">
                    <div class="w-full h-full rounded-[14px] bg-slate-950/90 flex items-center justify-center text-2xl">
                        ✨
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h3 class="text-xl font-black tracking-tight text-white">Aura Recharge Studio</h3>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-fuchsia-500/25 text-fuchsia-200 border border-fuchsia-400/40">
                            Chill Lounge
                        </span>
                    </div>
                    <p class="text-xs text-indigo-200/90 mt-0.5">
                        Step out of work mode for 2 minutes — cozy games, playable instruments, lo-fi soundscapes, and
                        interactive hanabi fireworks.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" id="rs-audio-pill" onclick="rsMuteAllSounds()"
                    class="hidden items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-400/20 text-emerald-200 border border-emerald-400/40 hover:bg-rose-500/30 hover:text-rose-100 hover:border-rose-400/50 backdrop-blur-md transition">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    <span>Soundscape On &bull; Stop</span>
                </button>

                <span id="rs-break-counter"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold bg-white/10 text-indigo-100 border border-white/20 backdrop-blur-md shadow-sm">
                    ✦ 0 Breaks Taken Today
                </span>
            </div>
        </div>

        <!-- 5 Glowing Anime Pill Tabs -->
        <div class="relative z-10 flex items-center gap-2 overflow-x-auto pt-5 pb-1">
            <button type="button" data-rs-tab="hangman" onclick="switchRechargeTab('hangman')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap transition bg-gradient-to-r from-fuchsia-500 via-purple-500 to-indigo-500 text-white shadow-lg shadow-fuchsia-500/30 border border-white/25">
                ☕ Cozy Hangman
            </button>
            <button type="button" data-rs-tab="harmony" onclick="switchRechargeTab('harmony')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🎵 Aura Harmony
            </button>
            <button type="button" data-rs-tab="memory" onclick="switchRechargeTab('memory')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🍰 Café Memory
            </button>
            <button type="button" data-rs-tab="mixer" onclick="switchRechargeTab('mixer')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🎧 Lo-Fi Calm Mixer
            </button>
            <button type="button" data-rs-tab="hanabi" onclick="switchRechargeTab('hanabi')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🎆 Hanabi Sky
            </button>
        </div>
    </div>

    <!-- Main Studio Body -->
    <div class="p-6 sm:p-8 rs-glass-panel">

        <!-- ======================================================= -->
        <!-- TAB 1: COZY HANGMAN (Malaysian Kopitiam & Kuih Edition) -->
        <!-- ======================================================= -->
        <div id="rs-panel-hangman" class="rs-panel space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mr-1">Menu:</span>
                    <button type="button" onclick="rsSetHangmanPack('all')" data-hm-pack="all"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-fuchsia-500 to-indigo-500 text-white shadow-sm transition">
                        🇲🇾 All Mix
                    </button>
                    <button type="button" onclick="rsSetHangmanPack('mains')" data-hm-pack="mains"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-amber-300 hover:text-amber-700 transition">
                        🍛 Local Eats
                    </button>
                    <button type="button" onclick="rsSetHangmanPack('drinks')" data-hm-pack="drinks"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 hover:text-sky-700 transition">
                        🧋 Kopitiam Drinks
                    </button>
                    <button type="button" onclick="rsSetHangmanPack('kuih')" data-hm-pack="kuih"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition">
                        🍡 Kuih &amp; Desserts
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="rsShowHangmanHint()"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 transition">
                        💡 Free Hint
                    </button>
                    <button type="button" onclick="rsStartHangman()"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-900 hover:bg-indigo-700 text-white shadow-sm transition">
                        ↻ New Word
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">
                <!-- Left: Glowing Kopitiam Warmth Meter -->
                <div
                    class="relative overflow-hidden rounded-2xl p-6 text-center space-y-3 bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white border border-purple-500/30 shadow-lg">
                    <div
                        class="pointer-events-none absolute -top-8 -right-8 w-28 h-28 rounded-full bg-pink-500/25 blur-2xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-8 -left-8 w-28 h-28 rounded-full bg-amber-400/20 blur-2xl">
                    </div>

                    <div id="rs-hm-steam-wrap"
                        class="relative z-10 h-6 flex items-end justify-center gap-2.5 text-amber-200/90 text-sm font-bold select-none">
                        <span class="rs-steam-1 inline-block">〜</span>
                        <span class="rs-steam-2 inline-block">〜</span>
                        <span class="rs-steam-3 inline-block">〜</span>
                    </div>

                    <div id="rs-hm-cup-icon" class="relative z-10 text-5xl leading-none select-none rs-float">☕</div>

                    <div class="relative z-10 space-y-1.5 pt-2">
                        <div class="flex justify-between text-[11px] font-bold text-indigo-200">
                            <span>Teh Tarik Warmth</span>
                            <span id="rs-hm-warmth-text" class="text-amber-300">6 / 6 Toasty</span>
                        </div>
                        <div class="w-full bg-white/15 rounded-full h-2.5 overflow-hidden p-[2px]">
                            <div id="rs-hm-warmth-bar"
                                class="h-full rounded-full transition-all duration-300 bg-gradient-to-r from-pink-400 via-amber-400 to-yellow-300"
                                style="width: 100%">
                            </div>
                        </div>
                    </div>
                    <p class="relative z-10 text-[11px] text-indigo-200/80">
                        Guess the Malaysian treat before your teh tarik goes iced!
                    </p>
                </div>

                <!-- Right: Starter Clue + Word Tiles + Keyboard -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span id="rs-hm-starter-clue"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-fuchsia-50 to-amber-50 text-fuchsia-800 border border-fuchsia-200 shadow-sm">
                            ✨ Starter Clue: First letter revealed!
                        </span>
                        <span id="rs-hm-word-meta"
                            class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        </span>
                    </div>

                    <div id="rs-hm-hint-box"
                        class="hidden px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-50 to-fuchsia-50 border border-indigo-200 text-xs font-bold text-indigo-800">
                    </div>

                    <div id="rs-hm-status"
                        class="hidden px-4 py-3 rounded-xl text-xs sm:text-sm font-bold flex flex-wrap items-center justify-between gap-2">
                    </div>

                    <div id="rs-hm-word"
                        class="flex flex-wrap items-center justify-center gap-2 py-4 px-3 rounded-2xl bg-white/80 border border-indigo-100 shadow-inner min-h-[76px] select-none">
                    </div>

                    <div id="rs-hm-keyboard" class="flex flex-wrap justify-center gap-1.5 max-w-xl mx-auto">
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 2: AURA HARMONY (Full-Width 3x7 Instrument + Songs) -->
        <!-- ======================================================= -->
        <div id="rs-panel-harmony" class="rs-panel hidden space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="text-sm font-extrabold text-slate-800">Aura Harmony</h4>
                        <span id="rs-hmny-active-label"
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            🪶 Celtic Lyre
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Play on your physical keyboard (<strong>Q–U</strong> High, <strong>A–J</strong> Mid,
                        <strong>Z–M</strong> Low) or click any note pad.
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" onclick="rsSetHarmonyInstrument('lyre')" data-hmny-inst="lyre"
                        class="rs-hmny-inst-btn is-active-lyre">
                        🪶 Celtic Lyre
                    </button>
                    <button type="button" onclick="rsSetHarmonyInstrument('piano')" data-hmny-inst="piano"
                        class="rs-hmny-inst-btn">
                        🎹 Warm Piano
                    </button>
                    <button type="button" onclick="rsSetHarmonyInstrument('kalimba')" data-hmny-inst="kalimba"
                        class="rs-hmny-inst-btn">
                        🪵 Wood Kalimba
                    </button>
                    <button type="button" onclick="rsSetHarmonyInstrument('koto')" data-hmny-inst="koto"
                        class="rs-hmny-inst-btn">
                        🌸 Japanese Koto
                    </button>
                    <button type="button" id="rs-hmny-sound-btn" onclick="rsToggleHarmonySound()"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-slate-700 border border-slate-200 transition">
                        🔊 Sound On
                    </button>
                </div>
            </div>

            <div id="rs-hmny-stage"
                class="rs-hmny-stage rs-hmny-theme-lyre p-5 sm:p-7 shadow-xl flex flex-col justify-between">
                <div id="rs-hmny-bg-art"
                    class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-25 transition-opacity duration-500 z-0">
                </div>
                <div id="rs-hmny-fx-layer" class="pointer-events-none absolute inset-0 overflow-hidden z-20"></div>

                <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 pb-4">
                    <span id="rs-hmny-now-playing"
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-black/30 text-white/90 border border-white/15 backdrop-blur-sm">
                        ✦ Press Q–U, A–J, or Z–M on your keyboard
                    </span>
                    <span id="rs-hmny-notes-count"
                        class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-white/10 text-white border border-white/15 backdrop-blur-sm">
                        ♪ 0 Notes Played
                    </span>
                </div>

                <div id="rs-hmny-grid" class="relative z-10 space-y-4 w-full max-w-2xl mx-auto py-3"></div>

                <div id="rs-hmny-follow-bar"
                    class="hidden relative z-10 mt-5 p-3.5 rounded-xl bg-black/35 border border-white/15 backdrop-blur-md space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-extrabold text-amber-300">🎼 Play-Along:</span>
                            <span id="rs-hmny-follow-title" class="text-[11px] font-bold text-white"></span>
                            <span id="rs-hmny-follow-tip" class="text-[10px] text-white/70"></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="rs-hmny-preview-btn" onclick="rsToggleHarmonyPreview()"
                                class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-emerald-500 hover:bg-emerald-400 text-slate-950 transition">
                                ▶ Auto Preview
                            </button>
                            <button type="button" onclick="rsResetHarmonyFollow()"
                                class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white/15 hover:bg-white/25 text-white transition">
                                ↻ Restart
                            </button>
                            <button type="button" onclick="rsClearHarmonyFollow()"
                                class="px-2.5 py-1 rounded-lg text-[10px] font-bold text-white/70 hover:text-white transition">
                                ✕
                            </button>
                        </div>
                    </div>
                    <div id="rs-hmny-follow-keys" class="flex flex-wrap items-center gap-1"></div>
                </div>
            </div>

            <div
                class="flex flex-wrap items-center justify-between gap-2.5 px-4 py-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                    🎼 Quick Play-Along Melodies:
                </span>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="rsLoadPresetSong('twinkle')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 transition">
                        ⭐ Twinkle Star
                    </button>
                    <button type="button" onclick="rsLoadPresetSong('rasasayang')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-100 transition">
                        🇲🇾 Rasa Sayang
                    </button>
                    <button type="button" onclick="rsLoadPresetSong('canon')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-100 transition">
                        🪶 Canon in D
                    </button>
                    <button type="button" onclick="rsLoadPresetSong('spirited')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-pink-50 hover:bg-pink-100 text-pink-700 border border-pink-100 transition">
                        🌸 Always With Me
                    </button>
                    <button type="button" onclick="rsLoadPresetSong('birthday')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-fuchsia-50 hover:bg-fuchsia-100 text-fuchsia-700 border border-fuchsia-100 transition">
                        🎂 Happy Birthday
                    </button>
                    <button type="button" onclick="rsLoadPresetSong('ode')"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-100 transition">
                        🎹 Ode to Joy
                    </button>
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 3: CAFÉ MEMORY MATCH (36-Icon Culinary Variety)     -->
        <!-- ======================================================= -->
        <div id="rs-panel-memory" class="rs-panel hidden space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Café Memory Match</h4>
                    <p class="text-xs text-slate-500">
                        Draws 6 fresh pairs every round from 36 meals, café drinks &amp; desserts — zero timer, pure
                        chill.
                    </p>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span id="rs-mem-stats"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 border border-indigo-200">
                        Pairs: 0 / 6 &bull; Moves: 0
                    </span>
                    <button type="button" onclick="rsStartMemory()"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-900 hover:bg-indigo-600 text-white shadow-sm transition">
                        ↻ Fresh Deal
                    </button>
                </div>
            </div>

            <!-- Culinary Pack Filter Pills + Live Match Callout -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mr-1">Pack:</span>
                    <button type="button" onclick="rsSetMemoryPack('all')" data-mem-pack="all"
                        class="rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold border shadow-sm transition rs-mem-pack-active-all">
                        🍽️ Grand Café Mix (36)
                    </button>
                    <button type="button" onclick="rsSetMemoryPack('meals')" data-mem-pack="meals"
                        class="rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-amber-300 hover:text-amber-700 transition">
                        🍜 Meals &amp; Street
                    </button>
                    <button type="button" onclick="rsSetMemoryPack('drinks')" data-mem-pack="drinks"
                        class="rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 hover:text-sky-700 transition">
                        🧋 Drinks &amp; Café
                    </button>
                    <button type="button" onclick="rsSetMemoryPack('desserts')" data-mem-pack="desserts"
                        class="rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition">
                        🍰 Desserts &amp; Bakery
                    </button>
                </div>

                <span id="rs-mem-last-match"
                    class="hidden px-3 py-1 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                </span>
            </div>

            <div id="rs-mem-status"
                class="hidden px-4 py-3 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold text-center">
            </div>

            <div
                class="rounded-2xl p-5 sm:p-7 bg-gradient-to-br from-indigo-50/90 via-white to-fuchsia-50/80 border border-indigo-100 shadow-inner">
                <div id="rs-mem-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-3 sm:gap-4 max-w-xl mx-auto">
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 4: LO-FI CALM MIXER (Office Guide + Aura Suggests)  -->
        <!-- ======================================================= -->
        <div id="rs-panel-mixer" class="rs-panel hidden space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Lo-Fi Ambient Soundscape Mixer</h4>
                    <p class="text-xs text-slate-500">
                        Mix soothing synthesized audio offline — customize any channel freely to match your personal
                        taste.
                    </p>
                </div>
                <button type="button" onclick="rsMuteAllSounds()"
                    class="px-4 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 border border-slate-200 transition">
                    🔇 Mute All
                </button>
            </div>

            <!-- Optional 1-Click Aura Suggests Banner (Non-Intrusive, Ties into SEHTMS) -->
            <div
                class="p-4 rounded-2xl bg-gradient-to-r from-indigo-50 via-white to-emerald-50 border border-indigo-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
                <div class="flex items-start sm:items-center gap-3">
                    <span
                        class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-fuchsia-500 text-white flex items-center justify-center text-base shadow-sm shrink-0">
                        ✨
                    </span>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span
                                class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider bg-indigo-100 text-indigo-700">
                                Aura Suggests (Optional)
                            </span>
                            <span class="text-xs font-extrabold text-slate-800">{{ $rsSuggestTitle }}</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-0.5">{{ $rsSuggestReason }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="rsApplySuggestedMix('{{ $rsSuggestPreset }}')"
                        class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-gradient-to-r from-emerald-500 to-teal-500 hover:opacity-95 text-white shadow-sm transition">
                        ▶ Try Mix
                    </button>
                </div>
            </div>

            <!-- Always-Visible Noise Color Guide (Click Any Card to Select & Switch) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <button type="button" id="rs-guide-green" onclick="rsPickNoiseColor('green', true)"
                    class="rs-noise-guide-card rs-noise-guide-active-green">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800">🌿 Green Noise</span>
                        <span
                            class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Best for Office
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">
                        Centered near ~500Hz to softly mask office voices &amp; open-desk chatter.
                    </p>
                </button>

                <button type="button" id="rs-guide-brown" onclick="rsPickNoiseColor('brown', true)"
                    class="rs-noise-guide-card bg-white border border-slate-200">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800">🤎 Brown Noise</span>
                        <span
                            class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                            Deep Solo Focus
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">
                        Warm, deep low-frequency rumble ideal for solo coding or heavy reading.
                    </p>
                </button>

                <button type="button" id="rs-guide-pink" onclick="rsPickNoiseColor('pink', true)"
                    class="rs-noise-guide-card bg-white border border-slate-200">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-800">💗 Pink Noise</span>
                        <span
                            class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-pink-100 text-pink-800 border border-pink-200">
                            Break &amp; Recovery
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">
                        Balanced waterfall spectrum tuned for winding down and short eye-rest breaks.
                    </p>
                </button>
            </div>

            <!-- 4 Interactive Soundscape Channels -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Soft Rain -->
                <div id="rs-card-rain"
                    class="p-5 rounded-2xl bg-white border border-slate-200 space-y-4 transition duration-300 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sky-400 to-cyan-500 text-white flex items-center justify-center text-xl shadow-md shadow-sky-400/25 shrink-0">🌧️</span>
                            <div>
                                <h5 class="text-sm font-extrabold text-slate-800">Midnight Rain</h5>
                                <p class="text-[11px] text-slate-500">Soft rainfall on a neon city window</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div id="rs-eq-rain" class="flex items-end gap-0.5 h-5 opacity-25">
                                <span class="rs-eq-bar rs-eq-b1 bg-sky-500"></span>
                                <span class="rs-eq-bar rs-eq-b2 bg-cyan-400"></span>
                                <span class="rs-eq-bar rs-eq-b3 bg-sky-500"></span>
                                <span class="rs-eq-bar rs-eq-b4 bg-indigo-400"></span>
                            </div>
                            <button type="button" id="rs-btn-rain" onclick="rsToggleAmbient('rain')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-sky-500 hover:text-white transition">
                                Play
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-bold text-slate-400">Vol</span>
                        <input type="range" id="rs-vol-rain" min="0" max="100" value="45"
                            oninput="rsSetAmbientVol('rain', this.value)"
                            class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-sky-500">
                        <span id="rs-vol-lbl-rain"
                            class="text-[11px] font-bold text-slate-600 w-8 text-right">45%</span>
                    </div>
                </div>

                <!-- Ocean Waves -->
                <div id="rs-card-ocean"
                    class="p-5 rounded-2xl bg-white border border-slate-200 space-y-4 transition duration-300 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-500 text-white flex items-center justify-center text-xl shadow-md shadow-indigo-500/25 shrink-0">🌊</span>
                            <div>
                                <h5 class="text-sm font-extrabold text-slate-800">Twilight Ocean</h5>
                                <p class="text-[11px] text-slate-500">Slow coastal waves for calm breathing</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div id="rs-eq-ocean" class="flex items-end gap-0.5 h-5 opacity-25">
                                <span class="rs-eq-bar rs-eq-b1 bg-indigo-500"></span>
                                <span class="rs-eq-bar rs-eq-b2 bg-blue-400"></span>
                                <span class="rs-eq-bar rs-eq-b3 bg-indigo-500"></span>
                                <span class="rs-eq-bar rs-eq-b4 bg-purple-400"></span>
                            </div>
                            <button type="button" id="rs-btn-ocean" onclick="rsToggleAmbient('ocean')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-indigo-500 hover:text-white transition">
                                Play
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-bold text-slate-400">Vol</span>
                        <input type="range" id="rs-vol-ocean" min="0" max="100" value="50"
                            oninput="rsSetAmbientVol('ocean', this.value)"
                            class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-500">
                        <span id="rs-vol-lbl-ocean"
                            class="text-[11px] font-bold text-slate-600 w-8 text-right">50%</span>
                    </div>
                </div>

                <!-- Lo-Fi Focus Noise (Green Default / Brown / Pink) -->
                <div id="rs-card-brown"
                    class="p-5 rounded-2xl bg-white border border-slate-200 space-y-3.5 transition duration-300 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span id="rs-noise-icon"
                                class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white flex items-center justify-center text-xl shadow-md shadow-emerald-400/25 shrink-0">🌿</span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h5 class="text-sm font-extrabold text-slate-800">Lo-Fi Focus Noise</h5>
                                    <span id="rs-noise-badge"
                                        class="px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Office Pick
                                    </span>
                                </div>
                                <p id="rs-noise-desc" class="text-[11px] text-slate-500 truncate">
                                    500Hz nature breeze — blocks office chatter
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <div id="rs-eq-brown" class="flex items-end gap-0.5 h-5 opacity-25">
                                <span class="rs-eq-bar rs-eq-b1 bg-emerald-500"></span>
                                <span class="rs-eq-bar rs-eq-b2 bg-teal-400"></span>
                                <span class="rs-eq-bar rs-eq-b3 bg-emerald-500"></span>
                                <span class="rs-eq-bar rs-eq-b4 bg-cyan-400"></span>
                            </div>
                            <button type="button" id="rs-btn-brown" onclick="rsToggleAmbient('brown')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-emerald-500 hover:text-white transition">
                                Play
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <label for="rs-noise-color"
                            class="text-[11px] font-bold text-slate-400 shrink-0">Color</label>
                        <select id="rs-noise-color" onchange="rsChangeNoiseColor(this.value)"
                            class="flex-1 text-xs font-bold rounded-xl border border-slate-200 bg-slate-50 text-slate-700 px-3 py-1.5 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-300/30 transition">
                            <option value="green" selected>🌿 Green Noise — Best for Office (~500Hz)</option>
                            <option value="brown">🤎 Brown Noise — Deep Solo Focus</option>
                            <option value="pink">💗 Pink Noise — Break &amp; Recovery</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-bold text-slate-400">Vol</span>
                        <input type="range" id="rs-vol-brown" min="0" max="100" value="40"
                            oninput="rsSetAmbientVol('brown', this.value)"
                            class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-500">
                        <span id="rs-vol-lbl-brown"
                            class="text-[11px] font-bold text-slate-600 w-8 text-right">40%</span>
                    </div>
                </div>

                <!-- Meditation Chime -->
                <div id="rs-card-chime"
                    class="p-5 rounded-2xl bg-white border border-slate-200 space-y-4 transition duration-300 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-11 h-11 rounded-2xl bg-gradient-to-br from-fuchsia-500 to-purple-600 text-white flex items-center justify-center text-xl shadow-md shadow-fuchsia-500/25 shrink-0">🔔</span>
                            <div>
                                <h5 class="text-sm font-extrabold text-slate-800">Sakura Wind Chime</h5>
                                <p class="text-[11px] text-slate-500">Soft 528Hz harmonic bell every 12s</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <div id="rs-eq-chime" class="flex items-end gap-0.5 h-5 opacity-25 mr-1">
                                <span class="rs-eq-bar rs-eq-b1 bg-fuchsia-500"></span>
                                <span class="rs-eq-bar rs-eq-b2 bg-purple-400"></span>
                                <span class="rs-eq-bar rs-eq-b3 bg-pink-400"></span>
                                <span class="rs-eq-bar rs-eq-b4 bg-purple-500"></span>
                            </div>
                            <button type="button" onclick="rsRingChimeOnce()"
                                class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-fuchsia-50 text-fuchsia-700 border border-fuchsia-200 hover:bg-fuchsia-100 transition">
                                Ring
                            </button>
                            <button type="button" id="rs-btn-chime" onclick="rsToggleAmbient('chime')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-fuchsia-600 hover:text-white transition">
                                Loop
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-bold text-slate-400">Vol</span>
                        <input type="range" id="rs-vol-chime" min="0" max="100" value="55"
                            oninput="rsSetAmbientVol('chime', this.value)"
                            class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-fuchsia-500">
                        <span id="rs-vol-lbl-chime"
                            class="text-[11px] font-bold text-slate-600 w-8 text-right">55%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 5: HANABI SKY (Interactive Anime Fireworks & Stars) -->
        <!-- ======================================================= -->
        <div id="rs-panel-hanabi" class="rs-panel hidden space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Hanabi Festival Sky</h4>
                    <p class="text-xs text-slate-500">
                        Click or tap anywhere in the night sky to launch themed anime fireworks with unique sounds &amp;
                        scenery!
                    </p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <select id="rs-hanabi-style"
                        class="text-xs font-bold rounded-xl border border-indigo-200 bg-white text-indigo-700 px-3 py-1.5 focus:border-fuchsia-400 focus:ring-2 focus:ring-fuchsia-300/30 transition">
                        <option value="mix">🌈 Rainbow Mix</option>
                        <option value="hanabi">🎆 Classic Hanabi</option>
                        <option value="star">⭐ Starbursts</option>
                        <option value="sakura">🌸 Sakura Rings</option>
                    </select>
                    <button type="button" id="rs-hanabi-auto-btn" onclick="rsToggleHanabiAuto()"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 transition">
                        ✨ Auto Show: Off
                    </button>
                    <button type="button" id="rs-hanabi-sfx-btn" onclick="rsToggleHanabiSfx()"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-slate-700 border border-slate-200 transition">
                        🔊 SFX On
                    </button>
                    <button type="button" onclick="rsLaunchGrandFinale()"
                        class="px-4 py-1.5 rounded-xl text-xs font-extrabold rs-anime-accent text-white shadow-md shadow-fuchsia-500/25 hover:opacity-95 active:scale-95 transition">
                        🎉 Grand Finale
                    </button>
                </div>
            </div>

            <div id="rs-hanabi-wrap"
                class="relative rounded-2xl overflow-hidden border border-fuchsia-400/35 shadow-xl h-[310px] sm:h-[340px] cursor-crosshair select-none"
                style="background: linear-gradient(180deg, #050816 0%, #111538 52%, #2b164c 84%, #4a1942 100%);">
                <canvas id="rs-hanabi-canvas" class="w-full h-full block"></canvas>

                <div
                    class="pointer-events-none absolute top-3.5 left-4 right-4 flex items-center justify-between gap-2">
                    <span id="rs-hanabi-prompt"
                        class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/10 text-indigo-100 border border-white/15 backdrop-blur-md">
                        ✨ Tap anywhere to launch fireworks!
                    </span>
                    <span id="rs-hanabi-count"
                        class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-fuchsia-500/25 text-fuchsia-100 border border-fuchsia-300/30 backdrop-blur-md">
                        🎆 0 Launched
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function() {
        // ============================================================
        // SHARED: DAILY BREAK COUNTER + SYNTHESIZED WEB AUDIO ENGINE
        // ============================================================
        const rsTodayKey = 'sehtms_recharge_breaks_' + new Date().toISOString().slice(0, 10);
        let rsAudioCtx = null;

        function rsGetAudioCtx() {
            if (!rsAudioCtx) {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (AudioCtx) rsAudioCtx = new AudioCtx();
            }
            if (rsAudioCtx && rsAudioCtx.state === 'suspended') {
                rsAudioCtx.resume();
            }
            return rsAudioCtx;
        }

        function rsRenderBreakCount() {
            const count = Number(localStorage.getItem(rsTodayKey) || 0);
            const el = document.getElementById('rs-break-counter');
            if (el) {
                el.textContent = `✦ ${count} ${count === 1 ? 'Break' : 'Breaks'} Taken Today`;
            }
        }

        function rsAddBreak() {
            const next = Number(localStorage.getItem(rsTodayKey) || 0) + 1;
            localStorage.setItem(rsTodayKey, String(next));
            rsRenderBreakCount();
        }

        function rsEscapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function rsPlaySoftNote(freq, duration = 0.22, vol = 0.08) {
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, ctx.currentTime);
                gain.gain.setValueAtTime(0.0001, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(vol, ctx.currentTime + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + duration);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + duration + 0.02);
            } catch (e) {}
        }

        function rsPlayVictoryChord() {
            rsPlaySoftNote(523.25, 0.28, 0.07);
            setTimeout(() => rsPlaySoftNote(659.25, 0.3, 0.07), 110);
            setTimeout(() => rsPlaySoftNote(783.99, 0.42, 0.07), 220);
        }

        // ============================================================
        // TAB SWITCHING (GLOWING ACTIVE ANIME PILL)
        // ============================================================
        window.switchRechargeTab = function(tabName) {
            document.querySelectorAll('.rs-panel').forEach((p) => p.classList.add('hidden'));
            const target = document.getElementById('rs-panel-' + tabName);
            if (target) target.classList.remove('hidden');

            document.querySelectorAll('.rs-tab-btn').forEach((btn) => {
                const isActive = btn.getAttribute('data-rs-tab') === tabName;
                btn.className = isActive ?
                    'rs-tab-btn px-4 py-2 rounded-xl text-xs font-extrabold whitespace-nowrap transition bg-gradient-to-r from-fuchsia-500 via-purple-500 to-indigo-500 text-white shadow-lg shadow-fuchsia-500/30 border border-white/25' :
                    'rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20';
            });

            if (tabName !== 'harmony' && typeof rsStopHarmonyPreview === 'function') {
                rsStopHarmonyPreview();
            }

            if (tabName === 'hanabi') {
                rsStartHanabiLoop();
            } else {
                rsStopHanabiLoop();
            }
        };

        // ============================================================
        // TAB 1: COZY HANGMAN (MALAYSIAN KOPITIAM + PHYSICAL KEYBOARD)
        // ============================================================
        const hmPacks = {
            mains: [{
                    word: 'NASI LEMAK',
                    hint: 'Fragrant coconut rice, spicy sambal, ikan bilis & egg!'
                },
                {
                    word: 'ROTI CANAI',
                    hint: 'Crispy flaky flatbread dipped in dhal or curry.'
                },
                {
                    word: 'SATAY',
                    hint: 'Charcoal-grilled skewers served with peanut sauce & ketupat.'
                },
                {
                    word: 'RENDANG',
                    hint: 'Rich, slow-cooked spiced meat dish served during Raya.'
                },
                {
                    word: 'LAKSA',
                    hint: 'Tangy Penang or creamy curry noodle soup.'
                },
                {
                    word: 'MEE GORENG',
                    hint: 'Classic Mamak wok-fried yellow noodles.'
                },
                {
                    word: 'MURTABAK',
                    hint: 'Savory folded flatbread stuffed with spiced meat & egg.'
                },
                {
                    word: 'ROJAK',
                    hint: 'Sweet-spicy fruit & fritter salad with thick peanut glaze.'
                },
                {
                    word: 'NASI KERABU',
                    hint: 'East Coast blue butterfly-pea rice with ulam & keropok.'
                },
                {
                    word: 'OTAK OTAK',
                    hint: 'Spiced grilled fish paste wrapped in banana leaf.'
                },
                {
                    word: 'NASI KANDAR',
                    hint: 'Steamed rice flooded with mixed Penang curries (kuah banjir!).'
                },
                {
                    word: 'CHAR KUEY TEOW',
                    hint: 'Smoky wok-fried flat rice noodles with prawns & chives.'
                }
            ],
            drinks: [{
                    word: 'TEH TARIK',
                    hint: 'Malaysia\'s iconic frothy pulled milk tea.'
                },
                {
                    word: 'MILO AIS',
                    hint: 'Iced chocolate malt drink everyone orders at the mamak.'
                },
                {
                    word: 'KOPI O',
                    hint: 'Bold traditional kopitiam black coffee with sugar.'
                },
                {
                    word: 'BANDUNG',
                    hint: 'Sweet pink rose-syrup condensed milk drink.'
                },
                {
                    word: 'SIRAP LIMAU',
                    hint: 'Refreshing iced rose syrup topped with fresh lime juice.'
                },
                {
                    word: 'CHAM',
                    hint: 'Half coffee, half milk tea kopitiam combo.'
                },
                {
                    word: 'NESLO',
                    hint: 'Iced blend of Nescafe and Milo for extra energy.'
                },
                {
                    word: 'AIR KELAPA',
                    hint: 'Chilled fresh coconut water straight from the shell.'
                },
                {
                    word: 'TEH O AIS',
                    hint: 'Crisp iced black tea without milk.'
                },
                {
                    word: 'SOYA CINCAU',
                    hint: 'Sweet soy milk loaded with black grass jelly.'
                },
                {
                    word: 'LIMAU AIS',
                    hint: 'Zesty iced calamansi lime juice on a hot afternoon.'
                },
                {
                    word: 'BARLI AIS',
                    hint: 'Cooling homemade iced barley drink.'
                }
            ],
            kuih: [{
                    word: 'ONDE ONDE',
                    hint: 'Green pandan balls filled with bursting gula melaka!'
                },
                {
                    word: 'KARIPAP',
                    hint: 'Crispy spiral pastry pocket stuffed with potato curry.'
                },
                {
                    word: 'KUIH LAPIS',
                    hint: 'Colorful steamed layered pudding you peel layer by layer.'
                },
                {
                    word: 'SERI MUKA',
                    hint: 'Sweet green pandan custard layered over glutinous rice.'
                },
                {
                    word: 'CENDOL',
                    hint: 'Shaved ice with green pandan jelly, santan & gula melaka.'
                },
                {
                    word: 'AIS KACANG',
                    hint: 'Rainbow shaved ice mountain with red beans, corn & jelly.'
                },
                {
                    word: 'APAM BALIK',
                    hint: 'Crispy folded pancake with crushed peanuts & sweet corn.'
                },
                {
                    word: 'PISANG GORENG',
                    hint: 'Golden crispy deep-fried banana fritters for tea time.'
                },
                {
                    word: 'KUIH KETAYAP',
                    hint: 'Green pandan crepe rolled with sweet grated coconut.'
                },
                {
                    word: 'CEKODOK',
                    hint: 'Warm, fluffy mashed banana fritter balls.'
                },
                {
                    word: 'BAHULU',
                    hint: 'Light, golden traditional mini sponge cakes.'
                },
                {
                    word: 'DODOL',
                    hint: 'Chewy, sweet toffee-like traditional festive delicacy.'
                }
            ]
        };

        const hmPackStyles = {
            all: 'from-fuchsia-500 to-indigo-500',
            mains: 'from-pink-500 to-amber-500',
            drinks: 'from-sky-400 to-cyan-500',
            kuih: 'from-emerald-500 to-teal-500'
        };

        let hmCurrentPack = 'all';
        let hmTarget = {
            word: '',
            hint: ''
        };
        let hmGuessed = new Set();
        let hmStarterLetter = '';
        let hmWrong = 0;
        const hmMaxWrong = 6;
        let hmFinished = false;

        window.rsSetHangmanPack = function(pack) {
            hmCurrentPack = pack;
            document.querySelectorAll('.rs-hm-pack').forEach((btn) => {
                const key = btn.getAttribute('data-hm-pack');
                const active = key === pack;
                btn.className = active ?
                    `rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r ${hmPackStyles[key]} text-white shadow-sm transition` :
                    'rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-700 transition';
            });
            rsStartHangman();
        };

        window.rsStartHangman = function() {
            const list = hmCurrentPack === 'all' ? [...hmPacks.mains, ...hmPacks.drinks, ...hmPacks.kuih] :
                (hmPacks[hmCurrentPack] || hmPacks.mains);

            let pick;
            do {
                pick = list[Math.floor(Math.random() * list.length)];
            } while (list.length > 1 && pick.word === hmTarget.word);

            hmTarget = pick;
            hmGuessed = new Set();
            hmWrong = 0;
            hmFinished = false;

            hmStarterLetter = hmTarget.word.trim().charAt(0);
            if (hmStarterLetter) hmGuessed.add(hmStarterLetter);

            const wordParts = hmTarget.word.trim().split(/\s+/);
            const letterCount = hmTarget.word.replace(/\s+/g, '').length;
            const clueEl = document.getElementById('rs-hm-starter-clue');
            const metaEl = document.getElementById('rs-hm-word-meta');
            if (clueEl) clueEl.textContent =
                `✨ Starter Clue: Starts with "${hmStarterLetter}" • Type A–Z on Keyboard`;
            if (metaEl) metaEl.textContent =
                `${wordParts.length} ${wordParts.length === 1 ? 'Word' : 'Words'} • ${letterCount} Letters`;

            const hintBox = document.getElementById('rs-hm-hint-box');
            const statusBox = document.getElementById('rs-hm-status');
            if (hintBox) {
                hintBox.classList.add('hidden');
                hintBox.textContent = '';
            }
            if (statusBox) {
                statusBox.classList.add('hidden');
                statusBox.innerHTML = '';
            }

            rsRenderHangman(hmStarterLetter);
        };

        window.rsShowHangmanHint = function() {
            const hintBox = document.getElementById('rs-hm-hint-box');
            if (!hintBox) return;
            hintBox.textContent = '💡 Hint: ' + hmTarget.hint;
            hintBox.classList.remove('hidden');
        };

        function rsRenderHangman(lastLetter = null) {
            const remaining = Math.max(0, hmMaxWrong - hmWrong);
            const pct = Math.round((remaining / hmMaxWrong) * 100);

            const bar = document.getElementById('rs-hm-warmth-bar');
            const text = document.getElementById('rs-hm-warmth-text');
            const steamWrap = document.getElementById('rs-hm-steam-wrap');
            const cup = document.getElementById('rs-hm-cup-icon');

            if (bar) {
                bar.style.width = pct + '%';
                bar.className = remaining >= 4 ?
                    'h-full rounded-full transition-all duration-300 bg-gradient-to-r from-pink-400 via-amber-400 to-yellow-300' :
                    remaining >= 2 ?
                    'h-full rounded-full transition-all duration-300 bg-gradient-to-r from-orange-400 to-amber-300' :
                    'h-full rounded-full transition-all duration-300 bg-gradient-to-r from-sky-400 to-cyan-300';
            }
            if (text) {
                text.textContent = remaining >= 4 ? `${remaining} / 6 Toasty` :
                    remaining >= 1 ? `${remaining} / 6 Cooling` : '0 / 6 Iced!';
            }
            if (steamWrap) {
                if (remaining === 0) {
                    steamWrap.innerHTML = '<span class="text-cyan-300 text-xs">❄️ ❄️</span>';
                } else {
                    const curls = remaining >= 5 ? 3 : remaining >= 3 ? 2 : 1;
                    let s = '';
                    for (let i = 1; i <= curls; i++) s += `<span class="rs-steam-${i} inline-block">〜</span>`;
                    steamWrap.innerHTML = s;
                }
            }
            if (cup) cup.textContent = remaining > 0 ? '☕' : '🧊';

            const wordEl = document.getElementById('rs-hm-word');
            if (wordEl) {
                wordEl.innerHTML = hmTarget.word.split('').map((ch) => {
                    if (ch === ' ') return '<span class="w-4 inline-block"></span>';
                    const revealed = hmGuessed.has(ch) || hmFinished;
                    const bounce = lastLetter === ch ? 'rs-tile-reveal' : '';
                    return `<span class="w-8 h-10 sm:w-10 sm:h-11 rounded-xl border-2 flex items-center justify-center text-sm sm:text-base font-black transition ${bounce} ${
                        revealed
                            ? 'bg-gradient-to-br from-indigo-500 to-fuchsia-500 border-indigo-300 text-white shadow-md shadow-indigo-500/20'
                            : 'bg-slate-50 border-indigo-200/70 text-transparent'
                    }">${revealed ? ch : '_'}</span>`;
                }).join('');
            }

            const kbEl = document.getElementById('rs-hm-keyboard');
            if (kbEl) {
                const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
                kbEl.innerHTML = letters.map((l) => {
                    const used = hmGuessed.has(l);
                    const hit = used && hmTarget.word.includes(l);
                    const flash = lastLetter === l ? 'scale-110 ring-2 ring-fuchsia-400' : '';
                    let cls =
                        'bg-white hover:bg-gradient-to-br hover:from-indigo-500 hover:to-fuchsia-500 hover:text-white hover:border-transparent text-slate-700 border-slate-200 shadow-sm hover:-translate-y-0.5';
                    if (hit) cls =
                        'bg-gradient-to-br from-emerald-400 to-teal-500 text-white border-emerald-400 shadow-sm';
                    else if (used) cls = 'bg-slate-100 text-slate-300 border-slate-100';

                    return `<button type="button" ${used || hmFinished ? 'disabled' : ''} onclick="rsGuessLetter('${l}')"
                        class="w-8 h-9 sm:w-9 sm:h-9 rounded-xl border text-xs font-extrabold transition ${cls} ${flash}">
                        ${l}
                    </button>`;
                }).join('');
            }
        }

        window.rsGuessLetter = function(letter) {
            if (hmFinished || hmGuessed.has(letter)) return;
            hmGuessed.add(letter);

            if (hmTarget.word.includes(letter)) {
                rsPlaySoftNote(620, 0.14, 0.055);
            } else {
                hmWrong++;
                rsPlaySoftNote(240, 0.15, 0.045);
            }

            const uniqueLetters = [...new Set(hmTarget.word.replace(/\s+/g, '').split(''))];
            const won = uniqueLetters.every((ch) => hmGuessed.has(ch));
            const lost = hmWrong >= hmMaxWrong;

            if (won || lost) {
                hmFinished = true;
                const statusBox = document.getElementById('rs-hm-status');
                if (won) {
                    rsAddBreak();
                    rsPlayVictoryChord();
                    statusBox.className =
                        'px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold flex flex-wrap items-center justify-between gap-2 bg-gradient-to-r from-emerald-50 to-cyan-50 border border-emerald-200 text-emerald-800';
                    statusBox.innerHTML =
                        `<span>✨ Warm &amp; cozy! You nailed <strong>${hmTarget.word}</strong>! <span class="text-[11px] font-semibold opacity-75">(Press Enter for next)</span></span>
                        <button type="button" onclick="rsStartHangman()" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-xs font-extrabold hover:opacity-95 shadow-sm">Play Again</button>`;
                } else {
                    statusBox.className =
                        'px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold flex flex-wrap items-center justify-between gap-2 bg-gradient-to-r from-amber-50 to-pink-50 border border-amber-200 text-amber-900';
                    statusBox.innerHTML =
                        `<span>🧊 Teh tarik went iced — it was <strong>${hmTarget.word}</strong>. <span class="text-[11px] font-semibold opacity-75">(Press Enter to retry)</span></span>
                        <button type="button" onclick="rsStartHangman()" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-pink-500 to-amber-500 text-white text-xs font-extrabold hover:opacity-95 shadow-sm">Fresh Cup</button>`;
                }
            }

            rsRenderHangman(letter);
        };

        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey || e.altKey || e.repeat) return;
            const activeTag = document.activeElement?.tagName;
            if (activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT' || document
                .activeElement?.isContentEditable) return;

            const hmPanel = document.getElementById('rs-panel-hangman');
            if (!hmPanel || hmPanel.classList.contains('hidden')) return;

            if (hmFinished && e.key === 'Enter') {
                e.preventDefault();
                rsStartHangman();
                return;
            }
            if (/^[a-zA-Z]$/.test(e.key)) {
                e.preventDefault();
                rsGuessLetter(e.key.toUpperCase());
            }
        });

        // ============================================================
        // TAB 2: AURA HARMONY (100% OFFLINE 3x7 INSTRUMENT + SONGBOOK)
        // ============================================================
        let rsHmnyInstrument = 'lyre';
        let rsHmnySoundOn = true;
        let rsHmnyNotesPlayed = 0;
        let rsHmnyFollowSeq = [];
        let rsHmnyFollowIdx = 0;
        let rsHmnyFollowBpm = 104;
        let rsHmnyPreviewTimer = null;

        const rsHmnyRows = [{
                clef: '𝄞',
                octaveTag: 'High',
                notes: [{
                        key: 'Q',
                        solfege: 'do',
                        note: 'C5',
                        freq: 523.25,
                        sym: '①'
                    },
                    {
                        key: 'W',
                        solfege: 're',
                        note: 'D5',
                        freq: 587.33,
                        sym: '②'
                    },
                    {
                        key: 'E',
                        solfege: 'mi',
                        note: 'E5',
                        freq: 659.25,
                        sym: '③'
                    },
                    {
                        key: 'R',
                        solfege: 'fa',
                        note: 'F5',
                        freq: 698.46,
                        sym: '④'
                    },
                    {
                        key: 'T',
                        solfege: 'so',
                        note: 'G5',
                        freq: 783.99,
                        sym: '⑤'
                    },
                    {
                        key: 'Y',
                        solfege: 'la',
                        note: 'A5',
                        freq: 880.00,
                        sym: '⑥'
                    },
                    {
                        key: 'U',
                        solfege: 'ti',
                        note: 'B5',
                        freq: 987.77,
                        sym: '⑦'
                    }
                ]
            },
            {
                clef: '𝄡',
                octaveTag: 'Mid',
                notes: [{
                        key: 'A',
                        solfege: 'do',
                        note: 'C4',
                        freq: 261.63,
                        sym: '1'
                    },
                    {
                        key: 'S',
                        solfege: 're',
                        note: 'D4',
                        freq: 293.66,
                        sym: '2'
                    },
                    {
                        key: 'D',
                        solfege: 'mi',
                        note: 'E4',
                        freq: 329.63,
                        sym: '3'
                    },
                    {
                        key: 'F',
                        solfege: 'fa',
                        note: 'F4',
                        freq: 349.23,
                        sym: '4'
                    },
                    {
                        key: 'G',
                        solfege: 'so',
                        note: 'G4',
                        freq: 392.00,
                        sym: '5'
                    },
                    {
                        key: 'H',
                        solfege: 'la',
                        note: 'A4',
                        freq: 440.00,
                        sym: '6'
                    },
                    {
                        key: 'J',
                        solfege: 'ti',
                        note: 'B4',
                        freq: 493.88,
                        sym: '7'
                    }
                ]
            },
            {
                clef: '𝄢',
                octaveTag: 'Low',
                notes: [{
                        key: 'Z',
                        solfege: 'do',
                        note: 'C3',
                        freq: 130.81,
                        sym: '1̣'
                    },
                    {
                        key: 'X',
                        solfege: 're',
                        note: 'D3',
                        freq: 146.83,
                        sym: '2̣'
                    },
                    {
                        key: 'C',
                        solfege: 'mi',
                        note: 'E3',
                        freq: 164.81,
                        sym: '3̣'
                    },
                    {
                        key: 'V',
                        solfege: 'fa',
                        note: 'F3',
                        freq: 174.61,
                        sym: '4̣'
                    },
                    {
                        key: 'B',
                        solfege: 'so',
                        note: 'G3',
                        freq: 196.00,
                        sym: '5̣'
                    },
                    {
                        key: 'N',
                        solfege: 'la',
                        note: 'A3',
                        freq: 220.00,
                        sym: '6̣'
                    },
                    {
                        key: 'M',
                        solfege: 'ti',
                        note: 'B3',
                        freq: 246.94,
                        sym: '7̣'
                    }
                ]
            }
        ];

        const rsHmnyKeyMap = {};
        const rsHmnyPitchToKey = {};
        rsHmnyRows.forEach((row) => {
            row.notes.forEach((n) => {
                rsHmnyKeyMap[n.key] = n;
                rsHmnyPitchToKey[n.note] = n.key;
            });
        });

        function rsParseTimedNotation(notationStr) {
            const tokens = String(notationStr || '').trim().split(/[\s,]+/).filter(Boolean);
            const steps = [];

            tokens.forEach((tok) => {
                if (tok === '|') {
                    steps.push({
                        rest: true,
                        beats: 0.5
                    });
                    return;
                }
                const parts = tok.split(':');
                const sym = parts[0].toUpperCase();
                const rawBeats = parts[1] ? parseFloat(parts[1]) : 1;
                const beats = isNaN(rawBeats) ? 1 : Math.min(4, Math.max(0.25, rawBeats));
                const cue = parts[2] ? parts[2].replace(/[_]+/g, ' ').trim() : '';

                if (sym === '_' || sym === '-' || sym === 'REST') {
                    steps.push({
                        rest: true,
                        beats
                    });
                    return;
                }

                const key = rsHmnyPitchToKey[sym] || (rsHmnyKeyMap[sym] ? sym : null);
                if (key) steps.push({
                    key,
                    beats,
                    cue
                });
            });

            return steps;
        }

        const rsHmnyThemes = {
            lyre: {
                name: 'Celtic Lyre',
                badge: '🪶 Celtic Lyre',
                badgeCls: 'px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200',
                svg: `<svg viewBox="0 0 420 260" class="w-full h-full max-w-[440px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M125 225 C95 160, 82 82, 130 34 C148 16, 174 26, 166 52 C158 76, 134 90, 146 168" stroke="#6ee7b7" stroke-width="7" stroke-linecap="round"/>
                    <path d="M295 225 C325 160, 338 82, 290 34 C272 16, 246 26, 254 52 C262 76, 286 90, 274 168" stroke="#6ee7b7" stroke-width="7" stroke-linecap="round"/>
                    <path d="M115 222 Q210 250 305 222 Q285 180 210 185 Q135 180 115 222 Z" fill="#10b981" fill-opacity="0.28" stroke="#a7f3d0" stroke-width="4"/>
                    <line x1="138" y1="48" x2="282" y2="48" stroke="#fde68a" stroke-width="5" stroke-linecap="round"/>
                    <line x1="168" y1="50" x2="168" y2="195" stroke="#d1fae5" stroke-width="1.6"/>
                    <line x1="185" y1="50" x2="185" y2="192" stroke="#d1fae5" stroke-width="1.6"/>
                    <line x1="202" y1="50" x2="202" y2="190" stroke="#d1fae5" stroke-width="1.6"/>
                    <line x1="218" y1="50" x2="218" y2="190" stroke="#d1fae5" stroke-width="1.6"/>
                    <line x1="235" y1="50" x2="235" y2="192" stroke="#d1fae5" stroke-width="1.6"/>
                    <line x1="252" y1="50" x2="252" y2="195" stroke="#d1fae5" stroke-width="1.6"/>
                    <circle cx="210" cy="212" r="14" stroke="#fde68a" stroke-width="2.5"/>
                </svg>`
            },
            piano: {
                name: 'Warm Piano',
                badge: '🎹 Warm Piano',
                badgeCls: 'px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200',
                svg: `<svg viewBox="0 0 460 260" class="w-full h-full max-w-[460px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M60 190 L60 72 C60 32, 165 24, 210 68 C242 100, 295 86, 345 104 C395 122, 412 152, 410 190 Z" fill="#fbbf24" fill-opacity="0.16" stroke="#fde68a" stroke-width="4"/>
                    <rect x="60" y="190" width="350" height="36" rx="6" fill="#fffbeb" fill-opacity="0.22" stroke="#fde68a" stroke-width="3"/>
                    <rect x="92" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="116" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="158" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="182" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="206" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="250" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="274" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="316" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <rect x="340" y="190" width="14" height="22" rx="2" fill="#fde68a" fill-opacity="0.55"/>
                    <path d="M90 128 Q185 88 265 130 T415 112" stroke="#fde68a" stroke-width="2" stroke-dasharray="6 6" opacity="0.6"/>
                    <text x="118" y="116" fill="#fde68a" font-family="Georgia, serif" font-style="italic" font-size="42" opacity="0.55">𝄞</text>
                </svg>`
            },
            kalimba: {
                name: 'Wood Kalimba',
                badge: '🪵 Wood Kalimba',
                badgeCls: 'px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-900 border border-amber-300',
                svg: `<svg viewBox="0 0 420 260" class="w-full h-full max-w-[420px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="108" y="20" width="204" height="222" rx="34" fill="#ea580c" fill-opacity="0.22" stroke="#fdba74" stroke-width="5"/>
                    <circle cx="210" cy="172" r="34" fill="#1c0d07" fill-opacity="0.65" stroke="#fed7aa" stroke-width="3.5"/>
                    <circle cx="210" cy="172" r="42" stroke="#fdba74" stroke-width="1.5" stroke-dasharray="5 5"/>
                    <line x1="126" y1="62" x2="294" y2="62" stroke="#fed7aa" stroke-width="5" stroke-linecap="round"/>
                    <rect x="142" y="42" width="7" height="72" rx="3.5" fill="#fed7aa" fill-opacity="0.65"/>
                    <rect x="158" y="42" width="7" height="84" rx="3.5" fill="#fed7aa" fill-opacity="0.7"/>
                    <rect x="174" y="42" width="7" height="96" rx="3.5" fill="#fed7aa" fill-opacity="0.75"/>
                    <rect x="190" y="42" width="7" height="106" rx="3.5" fill="#fed7aa" fill-opacity="0.8"/>
                    <rect x="206" y="42" width="8" height="114" rx="4" fill="#fde68a" fill-opacity="0.9"/>
                    <rect x="223" y="42" width="7" height="106" rx="3.5" fill="#fed7aa" fill-opacity="0.8"/>
                    <rect x="239" y="42" width="7" height="96" rx="3.5" fill="#fed7aa" fill-opacity="0.75"/>
                    <rect x="255" y="42" width="7" height="84" rx="3.5" fill="#fed7aa" fill-opacity="0.7"/>
                    <rect x="271" y="42" width="7" height="72" rx="3.5" fill="#fed7aa" fill-opacity="0.65"/>
                </svg>`
            },
            koto: {
                name: 'Japanese Koto',
                badge: '🌸 Japanese Koto',
                badgeCls: 'px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-50 text-pink-700 border border-pink-200',
                svg: `<svg viewBox="0 0 480 260" class="w-full h-full max-w-[480px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="385" cy="58" r="32" fill="#fbcfe8" fill-opacity="0.22" stroke="#f9a8d4" stroke-width="2"/>
                    <path d="M26 104 Q240 82 454 104 L446 176 Q240 198 34 176 Z" fill="#db2777" fill-opacity="0.2" stroke="#f9a8d4" stroke-width="4"/>
                    <line x1="44" y1="114" x2="436" y2="114" stroke="#fbcfe8" stroke-width="1.5"/>
                    <line x1="42" y1="126" x2="438" y2="126" stroke="#fbcfe8" stroke-width="1.5"/>
                    <line x1="40" y1="138" x2="440" y2="138" stroke="#fbcfe8" stroke-width="1.5"/>
                    <line x1="42" y1="150" x2="438" y2="150" stroke="#fbcfe8" stroke-width="1.5"/>
                    <line x1="44" y1="162" x2="436" y2="162" stroke="#fbcfe8" stroke-width="1.5"/>
                    <polygon points="150,118 158,108 166,118" fill="#fde68a" fill-opacity="0.8"/>
                    <polygon points="196,130 204,120 212,130" fill="#fde68a" fill-opacity="0.8"/>
                    <polygon points="244,142 252,132 260,142" fill="#fde68a" fill-opacity="0.8"/>
                    <polygon points="292,154 300,144 308,154" fill="#fde68a" fill-opacity="0.8"/>
                    <polygon points="338,166 346,156 354,166" fill="#fde68a" fill-opacity="0.8"/>
                </svg>`
            }
        };

        const rsHmnyPresets = {
            twinkle: {
                title: 'Twinkle Twinkle Little Star',
                section: 'Opening Verse',
                instrument: 'kalimba',
                bpm: 112,
                tip: 'Hold every 7th note for 2 beats.',
                notation: 'C4:1:Twin- C4:1:kle G4:1:lit- G4:1:tle A4:1:star A4:1:how G4:2:I F4:1:won- F4:1:der E4:1:what E4:1:you D4:1:are D4:1:— C4:2:!'
            },
            rasasayang: {
                title: 'Rasa Sayang',
                section: 'Main Chorus',
                instrument: 'lyre',
                bpm: 118,
                tip: 'Bouncy Malaysian folk swing.',
                notation: 'C4:0.5:Ra- E4:0.5:sa G4:1:sa- G4:0.5:yang A4:0.5:hey G4:1.5:ra- _:0.5 F4:0.5:sa E4:0.5:sa- D4:0.5:yang E4:0.5:sa- F4:1:yang F4:0.5:eh G4:0.5:li- F4:1:hat E4:0.5:non- D4:0.5:a C4:2:jauh'
            },
            canon: {
                title: 'Canon in D (C-Major)',
                section: 'Main Theme',
                instrument: 'lyre',
                bpm: 86,
                tip: 'Slow flowing harp pulse.',
                notation: 'E5:1.5:1 D5:0.5:2 C5:1.5:3 B4:0.5:4 A4:1.5:1 G4:0.5:2 A4:1:3 B4:1:4 C5:1:1 G4:0.5:2 A4:0.5:3 E4:1:4 F4:1:1 C4:1:2 F4:1:3 G4:2:4'
            },
            spirited: {
                title: 'Always With Me (Spirited Away)',
                section: 'Main Chorus',
                instrument: 'koto',
                bpm: 126,
                tip: 'Gentle 3/4 waltz feel.',
                notation: 'C4:0.5:1 D4:0.5:2 E4:1:3 C4:1:1 G4:2:2-3 E4:1:1 D4:1:2 G4:2:3 D4:1:1 C4:1:2 A3:2:3 E4:1:1 D4:1:2 C4:1.5:3 D4:0.5:& E4:1:1 F4:1:2 G4:2:3'
            },
            birthday: {
                title: 'Happy Birthday',
                section: 'Full Verse',
                instrument: 'piano',
                bpm: 116,
                tip: 'Quick double pickup on G4.',
                notation: 'G4:0.75:Hap- G4:0.25:py A4:1:Birth- G4:1:day C5:1:to B4:2:you _:0.5 G4:0.75:Hap- G4:0.25:py A4:1:Birth- G4:1:day D5:1:to C5:2:you'
            },
            ode: {
                title: 'Ode to Joy (Beethoven)',
                section: 'Main Theme',
                instrument: 'piano',
                bpm: 120,
                tip: 'Warm, steady phrasing.',
                notation: 'E4:1:1 E4:1:2 F4:1:3 G4:1:4 G4:1:1 F4:1:2 E4:1:3 D4:1:4 C4:1:1 C4:1:2 D4:1:3 E4:1:4 E4:1.5:1 D4:0.5:2 D4:2:3-4'
            }
        };

        function rsPlayHarmonySynth(freq, beats = 1) {
            if (!rsHmnySoundOn) return;
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const now = ctx.currentTime;
                const sustain = Math.min(2.2, Math.max(0.75, beats * 0.95));

                if (rsHmnyInstrument === 'lyre') {
                    const filter = ctx.createBiquadFilter();
                    filter.type = 'lowpass';
                    filter.frequency.setValueAtTime(Math.min(4800, freq * 6), now);
                    filter.frequency.exponentialRampToValueAtTime(Math.max(400, freq * 1.8), now + 0.85 * sustain);

                    const master = ctx.createGain();
                    master.gain.setValueAtTime(0.0008, now);
                    master.gain.exponentialRampToValueAtTime(0.18, now + 0.009);
                    master.gain.exponentialRampToValueAtTime(0.0008, now + 1.2 * sustain);

                    const osc1 = ctx.createOscillator();
                    osc1.type = 'triangle';
                    osc1.frequency.setValueAtTime(freq, now);

                    const osc2 = ctx.createOscillator();
                    const g2 = ctx.createGain();
                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(freq * 2, now);
                    g2.gain.setValueAtTime(0.24, now);

                    osc1.connect(filter);
                    osc2.connect(g2);
                    g2.connect(filter);
                    filter.connect(master);
                    master.connect(ctx.destination);

                    osc1.start(now);
                    osc2.start(now);
                    osc1.stop(now + 1.25 * sustain);
                    osc2.stop(now + 1.25 * sustain);
                } else if (rsHmnyInstrument === 'piano') {
                    const filter = ctx.createBiquadFilter();
                    filter.type = 'lowpass';
                    filter.frequency.setValueAtTime(Math.min(5200, freq * 7), now);
                    filter.frequency.exponentialRampToValueAtTime(Math.max(500, freq * 2.2), now + 0.95 * sustain);

                    const master = ctx.createGain();
                    master.gain.setValueAtTime(0.0008, now);
                    master.gain.exponentialRampToValueAtTime(0.20, now + 0.006);
                    master.gain.exponentialRampToValueAtTime(0.08, now + 0.25 * sustain);
                    master.gain.exponentialRampToValueAtTime(0.0008, now + 1.4 * sustain);

                    [{
                            mult: 1,
                            type: 'sine',
                            vol: 1.0
                        },
                        {
                            mult: 2,
                            type: 'triangle',
                            vol: 0.30
                        },
                        {
                            mult: 3,
                            type: 'sine',
                            vol: 0.09
                        }
                    ].forEach((h) => {
                        const o = ctx.createOscillator();
                        const g = ctx.createGain();
                        o.type = h.type;
                        o.frequency.setValueAtTime(freq * h.mult, now);
                        g.gain.setValueAtTime(h.vol, now);
                        o.connect(g);
                        g.connect(filter);
                        o.start(now);
                        o.stop(now + 1.45 * sustain);
                    });

                    filter.connect(master);
                    master.connect(ctx.destination);
                } else if (rsHmnyInstrument === 'kalimba') {
                    const body = ctx.createOscillator();
                    const bodyGain = ctx.createGain();
                    body.type = 'sine';
                    body.frequency.setValueAtTime(freq, now);
                    bodyGain.gain.setValueAtTime(0.0008, now);
                    bodyGain.gain.exponentialRampToValueAtTime(0.22, now + 0.007);
                    bodyGain.gain.exponentialRampToValueAtTime(0.0008, now + 0.95 * sustain);
                    body.connect(bodyGain);
                    bodyGain.connect(ctx.destination);
                    body.start(now);
                    body.stop(now + 1.0 * sustain);

                    const tine = ctx.createOscillator();
                    const tineGain = ctx.createGain();
                    tine.type = 'triangle';
                    tine.frequency.setValueAtTime(freq * 2.92, now);
                    tineGain.gain.setValueAtTime(0.0008, now);
                    tineGain.gain.exponentialRampToValueAtTime(0.055, now + 0.004);
                    tineGain.gain.exponentialRampToValueAtTime(0.0006, now + 0.11);
                    tine.connect(tineGain);
                    tineGain.connect(ctx.destination);
                    tine.start(now);
                    tine.stop(now + 0.13);
                } else {
                    const osc = ctx.createOscillator();
                    osc.type = 'sawtooth';
                    osc.frequency.setValueAtTime(freq * 0.985, now);
                    osc.frequency.exponentialRampToValueAtTime(freq, now + 0.032);

                    const filter = ctx.createBiquadFilter();
                    filter.type = 'lowpass';
                    filter.Q.value = 3.0;
                    filter.frequency.setValueAtTime(Math.min(5400, freq * 6.5), now);
                    filter.frequency.exponentialRampToValueAtTime(Math.max(380, freq * 1.4), now + 0.65 * sustain);

                    const gain = ctx.createGain();
                    gain.gain.setValueAtTime(0.0008, now);
                    gain.gain.exponentialRampToValueAtTime(0.14, now + 0.006);
                    gain.gain.exponentialRampToValueAtTime(0.0008, now + 1.15 * sustain);

                    osc.connect(filter);
                    filter.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 1.2 * sustain);
                }
            } catch (e) {}
        }

        function rsSpawnHarmonyParticles(padEl) {
            const stage = document.getElementById('rs-hmny-stage');
            const fxLayer = document.getElementById('rs-hmny-fx-layer');
            if (!stage || !fxLayer || !padEl) return;

            const stageRect = stage.getBoundingClientRect();
            const padRect = padEl.getBoundingClientRect();
            const cx = padRect.left - stageRect.left + padRect.width / 2;
            const cy = padRect.top - stageRect.top + padRect.height / 2;

            const ripple = document.createElement('span');
            ripple.className = 'rs-hmny-ripple';
            ripple.style.left = cx + 'px';
            ripple.style.top = cy + 'px';
            fxLayer.appendChild(ripple);
            setTimeout(() => ripple.remove(), 580);

            for (let i = 0; i < 3; i++) {
                const p = document.createElement('span');
                p.className = 'rs-hmny-particle';
                p.style.left = (cx + (Math.random() - 0.5) * 18) + 'px';
                p.style.top = (cy + (Math.random() - 0.5) * 12) + 'px';

                p.style.setProperty('--p-dx', ((Math.random() - 0.5) * 70).toFixed(1) + 'px');
                p.style.setProperty('--p-dy', (-52 - Math.random() * 48).toFixed(1) + 'px');
                p.style.setProperty('--p-rot0', ((Math.random() - 0.5) * 30).toFixed(0) + 'deg');
                p.style.setProperty('--p-rot1', ((Math.random() - 0.5) * 95).toFixed(0) + 'deg');
                p.style.setProperty('--p-dur', (0.85 + Math.random() * 0.45).toFixed(2) + 's');

                if (rsHmnyInstrument === 'lyre') {
                    const col = i % 2 === 0 ? '#6ee7b7' : '#fde68a';
                    p.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M20 4C13 4 7 9 5 18C12 17 18 12 20 4Z" fill="${col}" fill-opacity="0.88"/>
                        <path d="M4 20L15 9" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>`;
                } else if (rsHmnyInstrument === 'piano') {
                    const glyphs = ['♪', '♫', '♬', '𝄞'];
                    p.textContent = glyphs[Math.floor(Math.random() * glyphs.length)];
                    p.style.fontFamily = 'Georgia, "Times New Roman", serif';
                    p.style.fontStyle = 'italic';
                    p.style.fontWeight = '700';
                    p.style.fontSize = (16 + Math.floor(Math.random() * 8)) + 'px';
                    p.style.color = i % 2 === 0 ? '#fde68a' : '#fffbeb';
                    p.style.textShadow = '0 0 10px rgba(251, 191, 36, 0.85)';
                } else if (rsHmnyInstrument === 'kalimba') {
                    const icons = ['✦', '✧', '❖'];
                    p.textContent = icons[i % icons.length];
                    p.style.fontSize = (13 + Math.floor(Math.random() * 7)) + 'px';
                    p.style.color = i % 2 === 0 ? '#fdba74' : '#fde047';
                    p.style.textShadow = '0 0 12px rgba(251, 146, 60, 0.9)';
                } else {
                    const col = i % 2 === 0 ? '#f9a8d4' : '#fbcfe8';
                    p.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M12 3C16.5 6 19 11.5 16 17C14 19.5 12 21 12 21C12 21 10 19.5 8 17C5 11.5 7.5 6 12 3Z" fill="${col}" fill-opacity="0.92"/>
                        <path d="M12 3L11.3 6.2L12.7 6.2Z" fill="#db2777" fill-opacity="0.45"/>
                    </svg>`;
                }

                fxLayer.appendChild(p);
                setTimeout(() => p.remove(), 1350);
            }
        }

        function rsRenderHarmonyGrid() {
            const grid = document.getElementById('rs-hmny-grid');
            if (!grid) return;

            grid.innerHTML = rsHmnyRows.map((row) => {
                const padsHtml = row.notes.map((n) => `
                    <button type="button" id="rs-hmny-pad-${n.key}" data-hmny-key="${n.key}"
                        onpointerdown="rsTriggerHarmonyKey('${n.key}')"
                        class="rs-hmny-pad">
                        <span class="rs-hmny-keycap">${n.key}</span>
                        <span class="text-xs sm:text-sm font-black leading-none">${n.sym}</span>
                        <span class="text-[10px] font-extrabold opacity-80 leading-tight mt-0.5">${n.solfege}</span>
                    </button>
                `).join('');

                return `
                    <div class="rs-hmny-staff-row">
                        <div class="flex flex-col items-center justify-center text-white/75 select-none">
                            <span class="text-lg leading-none">${row.clef}</span>
                            <span class="text-[8px] font-bold uppercase tracking-wider opacity-75">${row.octaveTag}</span>
                        </div>
                        ${padsHtml}
                    </div>
                `;
            }).join('');

            rsUpdateHarmonyGuideHighlight();
        }

        window.rsSetHarmonyInstrument = function(instKey) {
            if (!rsHmnyThemes[instKey]) return;
            rsHmnyInstrument = instKey;

            const stage = document.getElementById('rs-hmny-stage');
            const bgArt = document.getElementById('rs-hmny-bg-art');
            const label = document.getElementById('rs-hmny-active-label');
            const theme = rsHmnyThemes[instKey];

            if (stage) stage.className =
                `rs-hmny-stage rs-hmny-theme-${instKey} p-5 sm:p-7 shadow-xl flex flex-col justify-between`;
            if (bgArt) bgArt.innerHTML = theme.svg;
            if (label) {
                label.textContent = theme.badge;
                label.className = theme.badgeCls;
            }

            document.querySelectorAll('.rs-hmny-inst-btn').forEach((btn) => {
                const key = btn.getAttribute('data-hmny-inst');
                btn.className = key === instKey ? `rs-hmny-inst-btn is-active-${key}` :
                    'rs-hmny-inst-btn';
            });
        };

        window.rsToggleHarmonySound = function() {
            rsHmnySoundOn = !rsHmnySoundOn;
            const btn = document.getElementById('rs-hmny-sound-btn');
            if (btn) btn.textContent = rsHmnySoundOn ? '🔊 Sound On' : '🔇 Sound Off';
        };

        function rsAdvancePastRests() {
            while (rsHmnyFollowIdx < rsHmnyFollowSeq.length && rsHmnyFollowSeq[rsHmnyFollowIdx].rest) {
                rsHmnyFollowIdx++;
            }
        }

        window.rsTriggerHarmonyKey = function(keyChar, fromPreview = false, beats = 1, activeCue = '') {
            const k = String(keyChar || '').toUpperCase();
            const noteObj = rsHmnyKeyMap[k];
            if (!noteObj) return;

            rsPlayHarmonySynth(noteObj.freq, beats);

            const pad = document.getElementById('rs-hmny-pad-' + k);
            if (pad) {
                pad.classList.add('is-pressed');
                rsSpawnHarmonyParticles(pad);
                clearTimeout(pad._pressTimer);
                pad._pressTimer = setTimeout(() => pad.classList.remove('is-pressed'), 160);
            }

            let cueText = activeCue;
            if (!fromPreview && rsHmnyFollowSeq.length > 0 && rsHmnyFollowIdx < rsHmnyFollowSeq.length) {
                rsAdvancePastRests();
                const currentStep = rsHmnyFollowSeq[rsHmnyFollowIdx];
                if (currentStep && !currentStep.rest && currentStep.key === k) {
                    if (!cueText && currentStep.cue) cueText = currentStep.cue;
                    rsHmnyFollowIdx++;
                    rsAdvancePastRests();
                    if (rsHmnyFollowIdx >= rsHmnyFollowSeq.length) {
                        rsAddBreak();
                        setTimeout(rsPlayVictoryChord, 220);
                    }
                    rsUpdateHarmonyGuideHighlight();
                }
            }

            rsHmnyNotesPlayed++;
            const countEl = document.getElementById('rs-hmny-notes-count');
            const nowEl = document.getElementById('rs-hmny-now-playing');
            if (countEl) countEl.textContent = `♪ ${rsHmnyNotesPlayed} Notes Played`;
            if (nowEl) {
                const cueSuffix = cueText ? ` • "${cueText}"` : '';
                nowEl.textContent =
                    `♪ ${rsHmnyThemes[rsHmnyInstrument].name} • Key [${k}] (${noteObj.solfege} / ${noteObj.note})${cueSuffix}`;
            }
            if (rsHmnyNotesPlayed % 24 === 0 && !fromPreview) rsAddBreak();
        };

        function rsUpdateHarmonyGuideHighlight() {
            document.querySelectorAll('.rs-hmny-pad.is-guide-next').forEach((el) => el.classList.remove(
                'is-guide-next'));

            const keysWrap = document.getElementById('rs-hmny-follow-keys');
            if (!keysWrap || rsHmnyFollowSeq.length === 0) return;

            const current = rsHmnyFollowIdx < rsHmnyFollowSeq.length ? rsHmnyFollowSeq[rsHmnyFollowIdx] : null;
            if (current && !current.rest) {
                const targetPad = document.getElementById('rs-hmny-pad-' + current.key);
                if (targetPad) targetPad.classList.add('is-guide-next');
            }

            keysWrap.innerHTML = rsHmnyFollowSeq.map((step, idx) => {
                if (step.rest)
                return `<span class="px-1 text-[11px] font-black text-white/40 select-none self-center">|</span>`;
                let cls = 'bg-white/10 text-white/80 border-white/15';
                if (idx < rsHmnyFollowIdx) cls = 'bg-emerald-400/25 text-emerald-200 border-emerald-400/40';
                else if (idx === rsHmnyFollowIdx) cls =
                    'bg-amber-300 text-slate-950 border-amber-200 font-black scale-105 shadow';
                const cue = step.beats <= 0.6 ? '·' : (step.beats >= 1.5 ? '—' : '');
                const subLabel = step.cue ?
                    `<span class="block text-[8px] leading-tight opacity-85 font-semibold tracking-tight">${rsEscapeHtml(step.cue)}</span>` :
                    '';
                return `<span class="inline-flex flex-col items-center px-2 py-0.5 rounded-md border text-[10px] font-bold transition ${cls}" title="${step.beats} beat(s)">
                    <span>${step.key}${cue}</span>
                    ${subLabel}
                </span>`;
            }).join('') + (rsHmnyFollowIdx >= rsHmnyFollowSeq.length ?
                '<span class="ml-1.5 text-[10px] font-extrabold text-emerald-300 self-center">✨ Song Complete!</span>' :
                '');
        }

        window.rsLoadPresetSong = function(presetId) {
            const song = rsHmnyPresets[presetId];
            if (!song) return;

            rsStopHarmonyPreview();
            const cleanSteps = rsParseTimedNotation(song.notation);
            if (cleanSteps.length === 0) return;

            if (song.instrument && rsHmnyThemes[song.instrument]) rsSetHarmonyInstrument(song.instrument);

            rsHmnyFollowSeq = cleanSteps;
            rsHmnyFollowIdx = 0;
            rsHmnyFollowBpm = song.bpm || 104;
            rsAdvancePastRests();

            const bar = document.getElementById('rs-hmny-follow-bar');
            const titleEl = document.getElementById('rs-hmny-follow-title');
            const tipEl = document.getElementById('rs-hmny-follow-tip');
            if (titleEl) titleEl.textContent = `${song.title} • [${song.section}] • ${rsHmnyFollowBpm} BPM`;
            if (tipEl) tipEl.textContent = song.tip ? `(${song.tip})` : '';
            if (bar) bar.classList.remove('hidden');

            rsUpdateHarmonyGuideHighlight();
        };

        window.rsResetHarmonyFollow = function() {
            rsStopHarmonyPreview();
            rsHmnyFollowIdx = 0;
            rsAdvancePastRests();
            rsUpdateHarmonyGuideHighlight();
        };

        window.rsClearHarmonyFollow = function() {
            rsStopHarmonyPreview();
            rsHmnyFollowSeq = [];
            rsHmnyFollowIdx = 0;
            const bar = document.getElementById('rs-hmny-follow-bar');
            if (bar) bar.classList.add('hidden');
            rsUpdateHarmonyGuideHighlight();
        };

        function rsStopHarmonyPreview() {
            if (rsHmnyPreviewTimer) {
                clearTimeout(rsHmnyPreviewTimer);
                rsHmnyPreviewTimer = null;
            }
            const btn = document.getElementById('rs-hmny-preview-btn');
            if (btn) btn.textContent = '▶ Auto Preview';
        }

        window.rsToggleHarmonyPreview = function() {
            if (rsHmnyPreviewTimer) {
                rsStopHarmonyPreview();
                return;
            }
            if (rsHmnyFollowSeq.length === 0) return;
            if (rsHmnyFollowIdx >= rsHmnyFollowSeq.length) rsHmnyFollowIdx = 0;

            const btn = document.getElementById('rs-hmny-preview-btn');
            if (btn) btn.textContent = '⏹ Stop';

            const beatMs = 60000 / rsHmnyFollowBpm;

            const scheduleNext = () => {
                if (rsHmnyFollowIdx >= rsHmnyFollowSeq.length) {
                    rsStopHarmonyPreview();
                    return;
                }
                const step = rsHmnyFollowSeq[rsHmnyFollowIdx];
                if (!step.rest) rsTriggerHarmonyKey(step.key, true, step.beats, step.cue || '');
                rsHmnyFollowIdx++;
                rsUpdateHarmonyGuideHighlight();
                rsHmnyPreviewTimer = setTimeout(scheduleNext, Math.max(120, Math.round(beatMs * (step
                    .beats || 1))));
            };

            scheduleNext();
        };

        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey || e.altKey || e.repeat) return;
            const activeTag = document.activeElement?.tagName;
            if (activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT' || document
                .activeElement?.isContentEditable) return;

            const hPanel = document.getElementById('rs-panel-harmony');
            if (!hPanel || hPanel.classList.contains('hidden')) return;

            const k = e.key.toUpperCase();
            if (rsHmnyKeyMap[k]) {
                e.preventDefault();
                rsTriggerHarmonyKey(k);
            }
        });

        function rsInitHarmony() {
            rsRenderHarmonyGrid();
            rsSetHarmonyInstrument('lyre');
        }

        // ============================================================
        // TAB 3: CAFÉ MEMORY MATCH (36-ICON CULINARY POOL + PACKS)
        // ============================================================
        const rsMemPacks = {
            meals: [{
                    icon: '🍜',
                    name: 'Ramen'
                },
                {
                    icon: '🍛',
                    name: 'Curry Rice'
                },
                {
                    icon: '🍣',
                    name: 'Sushi'
                },
                {
                    icon: '🍕',
                    name: 'Pizza'
                },
                {
                    icon: '🍔',
                    name: 'Burger'
                },
                {
                    icon: '🌮',
                    name: 'Taco'
                },
                {
                    icon: '🥟',
                    name: 'Dumpling'
                },
                {
                    icon: '🍤',
                    name: 'Tempura'
                },
                {
                    icon: '🍝',
                    name: 'Pasta'
                },
                {
                    icon: '🍗',
                    name: 'Fried Chicken'
                },
                {
                    icon: '🥪',
                    name: 'Sandwich'
                },
                {
                    icon: '🍲',
                    name: 'Hotpot'
                }
            ],
            drinks: [{
                    icon: '☕',
                    name: 'Espresso'
                },
                {
                    icon: '🧋',
                    name: 'Boba Tea'
                },
                {
                    icon: '🍵',
                    name: 'Matcha'
                },
                {
                    icon: '🍹',
                    name: 'Mocktail'
                },
                {
                    icon: '🧃',
                    name: 'Juice Box'
                },
                {
                    icon: '🥛',
                    name: 'Oat Milk'
                },
                {
                    icon: '🍋',
                    name: 'Iced Lemon'
                },
                {
                    icon: '🥥',
                    name: 'Coconut'
                },
                {
                    icon: '🥤',
                    name: 'Iced Soda'
                },
                {
                    icon: '🫖',
                    name: 'Jasmine Tea'
                },
                {
                    icon: '🍓',
                    name: 'Berry Shake'
                },
                {
                    icon: '🍫',
                    name: 'Hot Cocoa'
                }
            ],
            desserts: [{
                    icon: '🍰',
                    name: 'Shortcake'
                },
                {
                    icon: '🧁',
                    name: 'Cupcake'
                },
                {
                    icon: '🍩',
                    name: 'Donut'
                },
                {
                    icon: '🍪',
                    name: 'Choco Cookie'
                },
                {
                    icon: '🍨',
                    name: 'Gelato'
                },
                {
                    icon: '🍮',
                    name: 'Caramel Flan'
                },
                {
                    icon: '🥐',
                    name: 'Croissant'
                },
                {
                    icon: '🧇',
                    name: 'Waffle'
                },
                {
                    icon: '🥞',
                    name: 'Pancakes'
                },
                {
                    icon: '🥧',
                    name: 'Apple Pie'
                },
                {
                    icon: '🍡',
                    name: 'Dango'
                },
                {
                    icon: '🍦',
                    name: 'Soft Serve'
                }
            ]
        };

        let rsMemCurrentPack = 'all';
        let rsMemCards = [];
        let rsMemOpen = [];
        let rsMemMatched = 0;
        let rsMemMoves = 0;
        let rsMemLocked = false;

        function rsShuffleArray(arr) {
            const copy = [...arr];
            for (let i = copy.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [copy[i], copy[j]] = [copy[j], copy[i]];
            }
            return copy;
        }

        window.rsSetMemoryPack = function(pack) {
            rsMemCurrentPack = pack;
            document.querySelectorAll('.rs-mem-pack').forEach((btn) => {
                const key = btn.getAttribute('data-mem-pack');
                const active = key === pack;
                btn.className = active ?
                    `rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold border shadow-sm transition rs-mem-pack-active-${key}` :
                    'rs-mem-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-700 transition';
            });
            rsStartMemory();
        };

        window.rsStartMemory = function() {
            const pool = rsMemCurrentPack === 'all' ? [...rsMemPacks.meals, ...rsMemPacks.drinks, ...rsMemPacks
                    .desserts
                ] :
                (rsMemPacks[rsMemCurrentPack] || rsMemPacks.meals);

            // Pick 6 random items from the chosen pool so every game feels fresh
            const chosenSix = rsShuffleArray(pool).slice(0, 6);
            rsMemCards = rsShuffleArray([...chosenSix, ...chosenSix]);
            rsMemOpen = [];
            rsMemMatched = 0;
            rsMemMoves = 0;
            rsMemLocked = false;

            const stats = document.getElementById('rs-mem-stats');
            const status = document.getElementById('rs-mem-status');
            const lastMatch = document.getElementById('rs-mem-last-match');
            if (stats) stats.textContent = 'Pairs: 0 / 6 • Moves: 0';
            if (status) status.classList.add('hidden');
            if (lastMatch) lastMatch.classList.add('hidden');

            const grid = document.getElementById('rs-mem-grid');
            if (!grid) return;

            grid.innerHTML = rsMemCards.map((item, idx) => `
                <button type="button" id="rs-mem-${idx}" onclick="rsFlipCard(${idx})"
                    class="rs-card-perspective h-24 sm:h-28 w-full focus:outline-none group">
                    <div class="rs-card-inner">
                        <div class="rs-card-face rs-holo-card rounded-2xl border-2 border-fuchsia-300/50 flex flex-col items-center justify-center text-white shadow-md group-hover:-translate-y-0.5 transition">
                            <span class="text-xl drop-shadow">✦</span>
                            <span class="text-[9px] font-extrabold tracking-widest uppercase text-fuchsia-200/90 mt-1">Café</span>
                        </div>
                        <div id="rs-mem-face-${idx}" class="rs-card-face rs-card-back rounded-2xl bg-gradient-to-br from-white to-indigo-50 border-2 border-indigo-200 flex flex-col items-center justify-center shadow-md px-1">
                            <span class="text-3xl sm:text-4xl leading-none">${item.icon}</span>
                            <span class="text-[10px] font-extrabold text-slate-600 mt-1.5 leading-tight truncate max-w-full">${rsEscapeHtml(item.name)}</span>
                        </div>
                    </div>
                </button>
            `).join('');
        };

        window.rsFlipCard = function(idx) {
            if (rsMemLocked) return;
            const cardEl = document.getElementById('rs-mem-' + idx);
            if (!cardEl || cardEl.classList.contains('rs-card-flipped')) return;

            cardEl.classList.add('rs-card-flipped');
            rsMemOpen.push(idx);
            rsPlaySoftNote(460, 0.1, 0.045);

            if (rsMemOpen.length === 2) {
                rsMemMoves++;
                const [first, second] = rsMemOpen;
                if (rsMemCards[first].icon === rsMemCards[second].icon) {
                    rsMemMatched++;
                    const matchedItem = rsMemCards[first];

                    [first, second].forEach((mIdx) => {
                        const face = document.getElementById('rs-mem-face-' + mIdx);
                        if (face) {
                            face.className =
                                'rs-card-face rs-card-back rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-cyan-50 border-2 border-emerald-400 flex flex-col items-center justify-center shadow-lg shadow-emerald-400/20 px-1';
                        }
                    });

                    const lastMatch = document.getElementById('rs-mem-last-match');
                    if (lastMatch) {
                        lastMatch.textContent = `✨ Matched: ${matchedItem.icon} ${matchedItem.name}!`;
                        lastMatch.classList.remove('hidden');
                    }

                    rsMemOpen = [];
                    rsPlaySoftNote(659.25, 0.22, 0.065);

                    if (rsMemMatched === 6) {
                        rsAddBreak();
                        setTimeout(rsPlayVictoryChord, 120);
                        const status = document.getElementById('rs-mem-status');
                        if (status) {
                            status.textContent =
                                `🍰 Order complete! All 6 café pairs matched in ${rsMemMoves} moves — hit Fresh Deal for a new menu!`;
                            status.classList.remove('hidden');
                        }
                    }
                } else {
                    rsMemLocked = true;
                    setTimeout(() => {
                        const c1 = document.getElementById('rs-mem-' + first);
                        const c2 = document.getElementById('rs-mem-' + second);
                        if (c1) c1.classList.remove('rs-card-flipped');
                        if (c2) c2.classList.remove('rs-card-flipped');
                        rsMemOpen = [];
                        rsMemLocked = false;
                    }, 680);
                }

                const stats = document.getElementById('rs-mem-stats');
                if (stats) stats.textContent = `Pairs: ${rsMemMatched} / 6 • Moves: ${rsMemMoves}`;
            }
        };

        // ============================================================
        // TAB 4: LO-FI CALM MIXER (GREEN DEFAULT + GUIDE + AURA SUGGESTS)
        // ============================================================
        let rsSelectedNoiseColor = 'green';

        const rsNoiseProfiles = {
            green: {
                icon: '🌿',
                badge: 'Office Pick',
                badgeCls: 'px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200',
                desc: '500Hz nature breeze — blocks office chatter',
                iconBg: 'from-emerald-400 to-teal-500 shadow-emerald-400/25',
                border: 'border-emerald-400 bg-gradient-to-br from-emerald-50/90 to-white shadow-md shadow-emerald-400/15'
            },
            brown: {
                icon: '🎧',
                badge: 'Solo Focus',
                badgeCls: 'px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200',
                desc: 'Deep cozy rumble for solo coding & reading',
                iconBg: 'from-amber-400 to-rose-500 shadow-amber-400/25',
                border: 'border-amber-400 bg-gradient-to-br from-amber-50/90 to-white shadow-md shadow-amber-400/15'
            },
            pink: {
                icon: '💗',
                badge: 'Recovery',
                badgeCls: 'px-1.5 py-0.5 rounded-full text-[9px] font-extrabold bg-pink-50 text-pink-700 border border-pink-200',
                desc: 'Balanced soft waterfall for break & unwind',
                iconBg: 'from-pink-400 to-fuchsia-500 shadow-pink-400/25',
                border: 'border-pink-400 bg-gradient-to-br from-pink-50/90 to-white shadow-md shadow-pink-400/15'
            }
        };

        const rsAmbient = {
            rain: {
                active: false,
                vol: 0.45,
                nodes: null
            },
            ocean: {
                active: false,
                vol: 0.50,
                nodes: null
            },
            brown: {
                active: false,
                vol: 0.40,
                nodes: null
            },
            chime: {
                active: false,
                vol: 0.55,
                timer: null
            }
        };

        const rsActiveCardBorders = {
            rain: 'border-sky-400 bg-gradient-to-br from-sky-50/90 to-white shadow-md shadow-sky-400/15',
            ocean: 'border-indigo-400 bg-gradient-to-br from-indigo-50/90 to-white shadow-md shadow-indigo-400/15',
            brown: rsNoiseProfiles.green.border,
            chime: 'border-fuchsia-400 bg-gradient-to-br from-fuchsia-50/90 to-white shadow-md shadow-fuchsia-400/15'
        };

        function rsCreatePinkBuffer(ctx, seconds = 4) {
            const len = ctx.sampleRate * seconds;
            const buf = ctx.createBuffer(1, len, ctx.sampleRate);
            const data = buf.getChannelData(0);
            let b0 = 0,
                b1 = 0,
                b2 = 0,
                b3 = 0,
                b4 = 0,
                b5 = 0,
                b6 = 0;
            for (let i = 0; i < len; i++) {
                const white = Math.random() * 2 - 1;
                b0 = 0.99886 * b0 + white * 0.0555179;
                b1 = 0.99332 * b1 + white * 0.0750759;
                b2 = 0.96900 * b2 + white * 0.1538520;
                b3 = 0.86650 * b3 + white * 0.3104856;
                b4 = 0.55000 * b4 + white * 0.5329522;
                b5 = -0.7616 * b5 - white * 0.0168980;
                data[i] = (b0 + b1 + b2 + b3 + b4 + b5 + b6 + white * 0.5362) * 0.05;
                b6 = white * 0.115926;
            }
            return buf;
        }

        function rsCreateBrownBuffer(ctx, seconds = 4) {
            const len = ctx.sampleRate * seconds;
            const buf = ctx.createBuffer(1, len, ctx.sampleRate);
            const data = buf.getChannelData(0);
            let lastOut = 0.0;
            for (let i = 0; i < len; i++) {
                const white = Math.random() * 2 - 1;
                data[i] = (lastOut + 0.02 * white) / 1.02;
                lastOut = data[i];
                data[i] *= 2.8;
            }
            return buf;
        }

        function rsCreateWhiteBuffer(ctx, seconds = 4) {
            const len = ctx.sampleRate * seconds;
            const buf = ctx.createBuffer(1, len, ctx.sampleRate);
            const data = buf.getChannelData(0);
            for (let i = 0; i < len; i++) {
                data[i] = (Math.random() * 2 - 1) * 0.45;
            }
            return buf;
        }

        function rsSyncNoiseGuideCards(color) {
            ['green', 'brown', 'pink'].forEach((c) => {
                const el = document.getElementById('rs-guide-' + c);
                if (!el) return;
                el.className = c === color ?
                    `rs-noise-guide-card rs-noise-guide-active-${c}` :
                    'rs-noise-guide-card bg-white border border-slate-200';
            });
        }

        window.rsChangeNoiseColor = function(color) {
            rsSelectedNoiseColor = rsNoiseProfiles[color] ? color : 'green';
            const profile = rsNoiseProfiles[rsSelectedNoiseColor];
            rsActiveCardBorders.brown = profile.border;

            const descEl = document.getElementById('rs-noise-desc');
            const iconEl = document.getElementById('rs-noise-icon');
            const badgeEl = document.getElementById('rs-noise-badge');
            const selectEl = document.getElementById('rs-noise-color');

            if (selectEl && selectEl.value !== rsSelectedNoiseColor) selectEl.value = rsSelectedNoiseColor;
            if (descEl) descEl.textContent = profile.desc;
            if (badgeEl) {
                badgeEl.textContent = profile.badge;
                badgeEl.className = profile.badgeCls;
            }
            if (iconEl) {
                iconEl.textContent = profile.icon;
                iconEl.className =
                    `w-11 h-11 rounded-2xl bg-gradient-to-br ${profile.iconBg} text-white flex items-center justify-center text-xl shadow-md shrink-0`;
            }

            rsSyncNoiseGuideCards(rsSelectedNoiseColor);

            if (rsAmbient.brown.active) {
                rsToggleAmbient('brown');
                rsToggleAmbient('brown');
            }
        };

        // Clicking one of the 3 Noise Guide cards selects that color and starts it if paused
        window.rsPickNoiseColor = function(color, autoPlay = false) {
            rsChangeNoiseColor(color);
            if (autoPlay && !rsAmbient.brown.active) {
                rsToggleAmbient('brown');
            }
        };

        // Optional 1-Click "Aura Suggests" Mix (never auto-runs; user chooses when to click)
        window.rsApplySuggestedMix = function(presetKey) {
            rsMuteAllSounds();

            const setSlider = (key, val) => {
                const input = document.getElementById('rs-vol-' + key);
                if (input) input.value = val;
                rsSetAmbientVol(key, val);
            };

            if (presetKey === 'calm_office') {
                rsChangeNoiseColor('green');
                setSlider('brown', 42);
                setSlider('rain', 35);
                rsToggleAmbient('brown');
                rsToggleAmbient('rain');
            } else if (presetKey === 'recovery') {
                rsChangeNoiseColor('pink');
                setSlider('brown', 38);
                setSlider('ocean', 46);
                rsToggleAmbient('brown');
                rsToggleAmbient('ocean');
            } else {
                // Default: Office Focus (Green Noise + subtle Rain)
                rsChangeNoiseColor('green');
                setSlider('brown', 45);
                setSlider('rain', 28);
                rsToggleAmbient('brown');
                rsToggleAmbient('rain');
            }
        };

        window.rsRingChimeOnce = function() {
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const now = ctx.currentTime;
                const level = Math.max(0.05, rsAmbient.chime.vol * 0.22);

                [528, 1056].forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now);
                    gain.gain.setValueAtTime(0.0001, now);
                    gain.gain.exponentialRampToValueAtTime(idx === 0 ? level : level * 0.3, now + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + 3.2);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 3.3);
                });
            } catch (e) {}
        };

        function rsSyncAudioPill() {
            const anyPlaying = Object.values(rsAmbient).some((ch) => ch.active);
            const pill = document.getElementById('rs-audio-pill');
            if (!pill) return;
            if (anyPlaying) {
                pill.classList.remove('hidden');
                pill.classList.add('inline-flex');
            } else {
                pill.classList.add('hidden');
                pill.classList.remove('inline-flex');
            }
        }

        function rsUpdateMixerUI(key) {
            const active = rsAmbient[key].active;
            const btn = document.getElementById('rs-btn-' + key);
            const card = document.getElementById('rs-card-' + key);
            const eq = document.getElementById('rs-eq-' + key);

            if (btn) {
                btn.textContent = key === 'chime' ? (active ? 'Stop' : 'Loop') : (active ? 'Playing' : 'Play');
                btn.className = active ?
                    'px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white shadow-sm hover:opacity-95 transition' :
                    'px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-indigo-600 hover:text-white transition';
            }
            if (card) {
                card.className = active ?
                    `p-5 rounded-2xl border-2 space-y-3.5 transition duration-300 ${rsActiveCardBorders[key]}` :
                    'p-5 rounded-2xl bg-white border border-slate-200 space-y-3.5 transition duration-300 shadow-sm';
            }
            if (eq) {
                if (active) {
                    eq.classList.add('rs-eq-playing', 'opacity-100');
                    eq.classList.remove('opacity-25');
                } else {
                    eq.classList.remove('rs-eq-playing', 'opacity-100');
                    eq.classList.add('opacity-25');
                }
            }
            rsSyncAudioPill();
        }

        window.rsToggleAmbient = function(key) {
            const ch = rsAmbient[key];
            if (!ch) return;

            if (ch.active) {
                ch.active = false;
                if (key === 'chime' && ch.timer) {
                    clearInterval(ch.timer);
                    ch.timer = null;
                } else if (ch.nodes) {
                    try {
                        ch.nodes.src.stop();
                        if (ch.nodes.lfo) ch.nodes.lfo.stop();
                    } catch (e) {}
                    ch.nodes = null;
                }
                rsUpdateMixerUI(key);
                return;
            }

            const ctx = rsGetAudioCtx();
            if (!ctx) return;

            ch.active = true;
            if (key === 'chime') {
                rsRingChimeOnce();
                ch.timer = setInterval(() => rsRingChimeOnce(), 12000);
            } else {
                const src = ctx.createBufferSource();
                src.loop = true;
                const masterGain = ctx.createGain();
                masterGain.gain.setValueAtTime(ch.vol * 0.45, ctx.currentTime);

                if (key === 'rain') {
                    src.buffer = rsCreatePinkBuffer(ctx, 4);
                    const bp = ctx.createBiquadFilter();
                    bp.type = 'bandpass';
                    bp.frequency.value = 1150;
                    bp.Q.value = 0.45;
                    src.connect(bp);
                    bp.connect(masterGain);
                    masterGain.connect(ctx.destination);
                    src.start();
                    ch.nodes = {
                        src,
                        masterGain
                    };
                } else if (key === 'ocean') {
                    src.buffer = rsCreatePinkBuffer(ctx, 5);
                    const lp = ctx.createBiquadFilter();
                    lp.type = 'lowpass';
                    lp.frequency.value = 480;

                    const swellGain = ctx.createGain();
                    swellGain.gain.value = 0.52;

                    const lfo = ctx.createOscillator();
                    lfo.type = 'sine';
                    lfo.frequency.value = 0.11;
                    const lfoGain = ctx.createGain();
                    lfoGain.gain.value = 0.36;
                    lfo.connect(lfoGain);
                    lfoGain.connect(swellGain.gain);

                    src.connect(lp);
                    lp.connect(swellGain);
                    swellGain.connect(masterGain);
                    masterGain.connect(ctx.destination);
                    src.start();
                    lfo.start();
                    ch.nodes = {
                        src,
                        lfo,
                        masterGain
                    };
                } else if (key === 'brown') {
                    if (rsSelectedNoiseColor === 'pink') {
                        src.buffer = rsCreatePinkBuffer(ctx, 4);
                        const lp = ctx.createBiquadFilter();
                        lp.type = 'lowpass';
                        lp.frequency.value = 2600;
                        src.connect(lp);
                        lp.connect(masterGain);
                        masterGain.connect(ctx.destination);
                    } else if (rsSelectedNoiseColor === 'green') {
                        src.buffer = rsCreateWhiteBuffer(ctx, 4);
                        const bp = ctx.createBiquadFilter();
                        bp.type = 'bandpass';
                        bp.frequency.value = 500;
                        bp.Q.value = 1.0;
                        src.connect(bp);
                        bp.connect(masterGain);
                        masterGain.connect(ctx.destination);
                    } else {
                        src.buffer = rsCreateBrownBuffer(ctx, 4);
                        const lp = ctx.createBiquadFilter();
                        lp.type = 'lowpass';
                        lp.frequency.value = 340;
                        src.connect(lp);
                        lp.connect(masterGain);
                        masterGain.connect(ctx.destination);
                    }
                    src.start();
                    ch.nodes = {
                        src,
                        masterGain
                    };
                }
            }
            rsUpdateMixerUI(key);
        };

        window.rsSetAmbientVol = function(key, val) {
            const num = Number(val);
            const lbl = document.getElementById('rs-vol-lbl-' + key);
            if (lbl) lbl.textContent = num + '%';
            rsAmbient[key].vol = num / 100;
            if (rsAmbient[key].active && rsAmbient[key].nodes && rsAmbient[key].nodes.masterGain &&
                rsAudioCtx) {
                rsAmbient[key].nodes.masterGain.gain.setTargetAtTime(
                    rsAmbient[key].vol * 0.45,
                    rsAudioCtx.currentTime,
                    0.05
                );
            }
        };

        window.rsMuteAllSounds = function() {
            ['rain', 'ocean', 'brown', 'chime'].forEach((k) => {
                if (rsAmbient[k].active) rsToggleAmbient(k);
            });
        };

        // ============================================================
        // TAB 5: HANABI SKY (THEMED SOUNDS + SCENERY + PIXEL CROWD)
        // ============================================================
        let rsHanabiRaf = null;
        let rsHanabiAutoTimer = null;
        let rsHanabiSfxOn = true;
        let rsHanabiLaunched = 0;
        let rsHanabiW = 600;
        let rsHanabiH = 330;
        let rsHanabiStars = [];
        let rsHanabiRockets = [];
        let rsHanabiSparks = [];
        let rsHanabiGrass = [];
        let rsHanabiEmployees = [];
        let rsHanabiFrame = 0;

        const rsHanabiPalettes = [
            ['#f472b6', '#fbcfe8', '#c084fc', '#ffffff'],
            ['#38bdf8', '#67e8f9', '#818cf8', '#ffffff'],
            ['#fde047', '#fb923c', '#f472b6', '#ffffff'],
            ['#34d399', '#67e8f9', '#a78bfa', '#ffffff']
        ];

        function rsGetHanabiMode() {
            const sel = document.getElementById('rs-hanabi-style');
            return sel ? sel.value : 'mix';
        }

        function rsApplyHanabiSkyTint() {
            const wrap = document.getElementById('rs-hanabi-wrap');
            if (!wrap) return;
            const skies = {
                mix: 'linear-gradient(180deg, #050816 0%, #111538 52%, #2b164c 84%, #4a1942 100%)',
                hanabi: 'linear-gradient(180deg, #07081c 0%, #16143a 54%, #2f1840 84%, #522036 100%)',
                star: 'linear-gradient(180deg, #030714 0%, #091a38 52%, #112d56 84%, #1b3f6e 100%)',
                sakura: 'linear-gradient(180deg, #0a061c 0%, #1f113d 52%, #3e1952 84%, #632458 100%)'
            };
            wrap.style.background = skies[rsGetHanabiMode()] || skies.mix;
        }

        function rsGetHillY(x) {
            const mode = rsGetHanabiMode();
            const t = x / Math.max(1, rsHanabiW);
            if (mode === 'star') return rsHanabiH - 22 - Math.sin(t * Math.PI) * 4;
            if (mode === 'hanabi') return rsHanabiH - 26;
            if (mode === 'sakura') return rsHanabiH - 26 - Math.sin(t * Math.PI) * 10;
            return rsHanabiH - 28 - Math.sin(t * Math.PI * 1.5 + 0.35) * 12 - Math.cos(t * Math.PI * 3.0) * 4;
        }

        function rsInitHanabiCrowd() {
            rsHanabiGrass = [];
            for (let gx = 4; gx < rsHanabiW - 4; gx += 7) {
                rsHanabiGrass.push({
                    x: gx + (Math.random() * 3 - 1.5),
                    h: 3 + Math.floor(Math.random() * 4),
                    phase: Math.random() * Math.PI * 2,
                    lean: (Math.random() - 0.5) * 1.4
                });
            }

            const specs = [{
                    ratio: 0.14,
                    style: 'woman_pony',
                    accent: '#f472b6'
                },
                {
                    ratio: 0.27,
                    style: 'man_short',
                    accent: '#38bdf8'
                },
                {
                    ratio: 0.42,
                    style: 'woman_hijab',
                    accent: '#c084fc'
                },
                {
                    ratio: 0.57,
                    style: 'man_messy',
                    accent: '#34d399'
                },
                {
                    ratio: 0.72,
                    style: 'woman_long',
                    accent: '#fde047'
                },
                {
                    ratio: 0.86,
                    style: 'man_short',
                    accent: '#fb923c'
                }
            ];

            rsHanabiEmployees = specs.map((sp, idx) => ({
                ratio: sp.ratio,
                style: sp.style,
                accent: sp.accent,
                phase: idx * 1.35 + Math.random() * 0.8,
                swaySpeed: 0.045 + (idx % 3) * 0.012,
                cheer: 0,
                cheerDelay: 0,
                lookDir: 0,
                glowColor: sp.accent,
                glowAlpha: 0
            }));
        }

        function rsResizeHanabiCanvas() {
            const wrap = document.getElementById('rs-hanabi-wrap');
            const canvas = document.getElementById('rs-hanabi-canvas');
            if (!wrap || !canvas) return;
            const rect = wrap.getBoundingClientRect();
            if (rect.width < 10 || rect.height < 10) return;

            rsHanabiW = Math.floor(rect.width);
            rsHanabiH = Math.floor(rect.height);
            canvas.width = rsHanabiW;
            canvas.height = rsHanabiH;

            rsHanabiStars = Array.from({
                length: 58
            }, () => ({
                x: Math.random() * rsHanabiW,
                y: Math.random() * (rsHanabiH * 0.74),
                r: 0.6 + Math.random() * 1.5,
                phase: Math.random() * Math.PI * 2,
                speed: 0.025 + Math.random() * 0.045
            }));

            rsInitHanabiCrowd();
        }

        function rsPlayPewSfx(soundType = 'hanabi') {
            if (!rsHanabiSfxOn) return;
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const now = ctx.currentTime;

                if (soundType === 'star') {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(520 + Math.random() * 90, now);
                    osc.frequency.exponentialRampToValueAtTime(1850 + Math.random() * 200, now + 0.21);
                    gain.gain.setValueAtTime(0.001, now);
                    gain.gain.exponentialRampToValueAtTime(0.048, now + 0.025);
                    gain.gain.exponentialRampToValueAtTime(0.0008, now + 0.23);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 0.24);
                } else if (soundType === 'sakura') {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(300 + Math.random() * 50, now);
                    osc.frequency.exponentialRampToValueAtTime(680 + Math.random() * 80, now + 0.28);
                    gain.gain.setValueAtTime(0.001, now);
                    gain.gain.exponentialRampToValueAtTime(0.036, now + 0.07);
                    gain.gain.exponentialRampToValueAtTime(0.0008, now + 0.30);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 0.31);
                } else if (soundType === 'mix') {
                    [1, 1.5].forEach((mult) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        const base = 360 + Math.random() * 70;
                        osc.frequency.setValueAtTime(base * mult, now);
                        osc.frequency.exponentialRampToValueAtTime(base * 2.8 * mult, now + 0.24);
                        gain.gain.setValueAtTime(0.001, now);
                        gain.gain.exponentialRampToValueAtTime(0.03, now + 0.035);
                        gain.gain.exponentialRampToValueAtTime(0.0008, now + 0.26);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now);
                        osc.stop(now + 0.27);
                    });
                } else {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(280 + Math.random() * 80, now);
                    osc.frequency.exponentialRampToValueAtTime(920 + Math.random() * 160, now + 0.26);
                    gain.gain.setValueAtTime(0.001, now);
                    gain.gain.exponentialRampToValueAtTime(0.042, now + 0.04);
                    gain.gain.exponentialRampToValueAtTime(0.0008, now + 0.28);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 0.29);

                    const hiss = ctx.createBufferSource();
                    hiss.buffer = rsCreateWhiteBuffer(ctx, 0.25);
                    const bp = ctx.createBiquadFilter();
                    bp.type = 'bandpass';
                    bp.frequency.setValueAtTime(900, now);
                    bp.frequency.exponentialRampToValueAtTime(2400, now + 0.24);
                    const hg = ctx.createGain();
                    hg.gain.setValueAtTime(0.035, now);
                    hg.gain.exponentialRampToValueAtTime(0.0008, now + 0.25);
                    hiss.connect(bp);
                    bp.connect(hg);
                    hg.connect(ctx.destination);
                    hiss.start(now);
                    hiss.stop(now + 0.26);
                }
            } catch (e) {}
        }

        function rsPlayBurstSfx(soundType = 'hanabi') {
            if (!rsHanabiSfxOn) return;
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const now = ctx.currentTime;

                if (soundType === 'star') {
                    const src = ctx.createBufferSource();
                    src.buffer = rsCreateWhiteBuffer(ctx, 0.3);
                    const bp = ctx.createBiquadFilter();
                    bp.type = 'bandpass';
                    bp.frequency.setValueAtTime(2800, now);
                    bp.Q.value = 1.2;
                    const g = ctx.createGain();
                    g.gain.setValueAtTime(0.065, now);
                    g.gain.exponentialRampToValueAtTime(0.0008, now + 0.28);
                    src.connect(bp);
                    bp.connect(g);
                    g.connect(ctx.destination);
                    src.start(now);
                    src.stop(now + 0.29);

                    const starNotes = [1046.50, 1318.51, 1567.98, 1975.53, 2093.00];
                    starNotes.forEach((freq, idx) => {
                        const t = now + idx * 0.042;
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = idx % 2 === 0 ? 'sine' : 'triangle';
                        osc.frequency.setValueAtTime(freq, t);
                        gain.gain.setValueAtTime(0.0008, t);
                        gain.gain.exponentialRampToValueAtTime(0.042, t + 0.012);
                        gain.gain.exponentialRampToValueAtTime(0.0005, t + 0.38);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(t);
                        osc.stop(t + 0.40);
                    });
                } else if (soundType === 'sakura') {
                    const src = ctx.createBufferSource();
                    src.buffer = rsCreatePinkBuffer(ctx, 0.5);
                    const lp = ctx.createBiquadFilter();
                    lp.type = 'lowpass';
                    lp.frequency.setValueAtTime(720, now);
                    lp.frequency.exponentialRampToValueAtTime(180, now + 0.44);
                    const g = ctx.createGain();
                    g.gain.setValueAtTime(0.15, now);
                    g.gain.exponentialRampToValueAtTime(0.0008, now + 0.46);
                    src.connect(lp);
                    lp.connect(g);
                    g.connect(ctx.destination);
                    src.start(now);
                    src.stop(now + 0.48);

                    const sakuraChord = [523.25, 622.25, 783.99, 1046.50];
                    sakuraChord.forEach((freq, idx) => {
                        const t = now + idx * 0.055;
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, t);
                        gain.gain.setValueAtTime(0.0008, t);
                        gain.gain.exponentialRampToValueAtTime(0.048, t + 0.025);
                        gain.gain.exponentialRampToValueAtTime(0.0005, t + 0.72);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(t);
                        osc.stop(t + 0.75);
                    });
                } else if (soundType === 'mix') {
                    const thump = ctx.createOscillator();
                    const tg = ctx.createGain();
                    thump.type = 'sine';
                    thump.frequency.setValueAtTime(175, now);
                    thump.frequency.exponentialRampToValueAtTime(52, now + 0.18);
                    tg.gain.setValueAtTime(0.14, now);
                    tg.gain.exponentialRampToValueAtTime(0.0008, now + 0.20);
                    thump.connect(tg);
                    tg.connect(ctx.destination);
                    thump.start(now);
                    thump.stop(now + 0.21);

                    const fizz = ctx.createBufferSource();
                    fizz.buffer = rsCreateWhiteBuffer(ctx, 0.25);
                    const lp = ctx.createBiquadFilter();
                    lp.type = 'lowpass';
                    lp.frequency.setValueAtTime(1600, now);
                    lp.frequency.exponentialRampToValueAtTime(320, now + 0.22);
                    const fg = ctx.createGain();
                    fg.gain.setValueAtTime(0.09, now);
                    fg.gain.exponentialRampToValueAtTime(0.0008, now + 0.24);
                    fizz.connect(lp);
                    lp.connect(fg);
                    fg.connect(ctx.destination);
                    fizz.start(now);
                    fizz.stop(now + 0.25);

                    const rainbowNotes = [523.25, 587.33, 659.25, 783.99, 880.00, 1046.50];
                    rainbowNotes.forEach((freq, idx) => {
                        const t = now + idx * 0.036;
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, t);
                        gain.gain.setValueAtTime(0.0008, t);
                        gain.gain.exponentialRampToValueAtTime(0.044, t + 0.012);
                        gain.gain.exponentialRampToValueAtTime(0.0005, t + 0.30);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(t);
                        osc.stop(t + 0.32);
                    });
                } else {
                    const bass = ctx.createOscillator();
                    const bg = ctx.createGain();
                    bass.type = 'sine';
                    bass.frequency.setValueAtTime(132, now);
                    bass.frequency.exponentialRampToValueAtTime(36, now + 0.34);
                    bg.gain.setValueAtTime(0.20, now);
                    bg.gain.exponentialRampToValueAtTime(0.0008, now + 0.36);
                    bass.connect(bg);
                    bg.connect(ctx.destination);
                    bass.start(now);
                    bass.stop(now + 0.38);

                    const boom = ctx.createBufferSource();
                    boom.buffer = rsCreateWhiteBuffer(ctx, 0.4);
                    const lp = ctx.createBiquadFilter();
                    lp.type = 'lowpass';
                    lp.frequency.setValueAtTime(1050, now);
                    lp.frequency.exponentialRampToValueAtTime(150, now + 0.36);
                    const boomGain = ctx.createGain();
                    boomGain.gain.setValueAtTime(0.16, now);
                    boomGain.gain.exponentialRampToValueAtTime(0.0008, now + 0.38);
                    boom.connect(lp);
                    lp.connect(boomGain);
                    boomGain.connect(ctx.destination);
                    boom.start(now);
                    boom.stop(now + 0.39);

                    const crackleBuf = rsCreateWhiteBuffer(ctx, 0.05);
                    for (let c = 0; c < 5; c++) {
                        const ct = now + 0.09 + c * 0.048 + Math.random() * 0.03;
                        const cr = ctx.createBufferSource();
                        cr.buffer = crackleBuf;
                        const hp = ctx.createBiquadFilter();
                        hp.type = 'bandpass';
                        hp.frequency.setValueAtTime(2200 + Math.random() * 1400, ct);
                        hp.Q.value = 1.8;
                        const cg = ctx.createGain();
                        cg.gain.setValueAtTime(0.055, ct);
                        cg.gain.exponentialRampToValueAtTime(0.0008, ct + 0.042);
                        cr.connect(hp);
                        hp.connect(cg);
                        cg.connect(ctx.destination);
                        cr.start(ct);
                        cr.stop(ct + 0.045);
                    }
                }
            } catch (e) {}
        }

        function rsTriggerCrowdCheer(burstX, burstColor) {
            rsHanabiEmployees.forEach((emp) => {
                const ex = emp.ratio * rsHanabiW;
                emp.lookDir = burstX < ex - 25 ? -1 : (burstX > ex + 25 ? 1 : 0);
                emp.cheerDelay = Math.floor(Math.random() * 10);
                emp.cheer = 62 + Math.floor(Math.random() * 34);
                emp.glowColor = burstColor;
                emp.glowAlpha = 0.95;
            });
        }

        function rsLaunchRocketAt(targetX, targetY, forceStyle = null) {
            const chosenMode = forceStyle || rsGetHanabiMode();

            let visualStyle = chosenMode;
            let palette;

            if (chosenMode === 'mix') {
                const pool = ['hanabi', 'star', 'sakura'];
                visualStyle = pool[Math.floor(Math.random() * pool.length)];
                palette = ['#f472b6', '#fb923c', '#fde047', '#34d399', '#38bdf8', '#c084fc', '#ffffff'];
            } else if (chosenMode === 'sakura') {
                palette = ['#f472b6', '#fbcfe8', '#f9a8d4', '#ffffff'];
            } else if (chosenMode === 'star') {
                palette = ['#38bdf8', '#fde047', '#c084fc', '#ffffff'];
            } else {
                palette = rsHanabiPalettes[Math.floor(Math.random() * rsHanabiPalettes.length)];
            }

            const startX = targetX + (Math.random() - 0.5) * 60;
            const startY = rsHanabiH + 6;
            const frames = 22 + Math.floor(Math.random() * 10);

            rsHanabiRockets.push({
                x: startX,
                y: startY,
                tx: targetX,
                ty: Math.max(36, Math.min(rsHanabiH * 0.65, targetY)),
                vx: (targetX - startX) / frames,
                vy: (Math.max(36, Math.min(rsHanabiH * 0.65, targetY)) - startY) / frames,
                ticks: 0,
                maxTicks: frames,
                color: palette[0],
                palette,
                style: visualStyle,
                soundStyle: chosenMode
            });

            rsHanabiEmployees.forEach((emp) => {
                const ex = emp.ratio * rsHanabiW;
                emp.lookDir = targetX < ex - 20 ? -1 : (targetX > ex + 20 ? 1 : 0);
            });

            rsHanabiLaunched++;
            const countEl = document.getElementById('rs-hanabi-count');
            if (countEl) countEl.textContent = `🎆 ${rsHanabiLaunched} Launched`;
            if (rsHanabiLaunched % 8 === 0) rsAddBreak();

            rsPlayPewSfx(chosenMode);
        }

        function rsExplodeRocket(r) {
            rsPlayBurstSfx(r.soundStyle || r.style);
            rsTriggerCrowdCheer(r.x, r.palette[0]);
            const count = r.style === 'star' ? 50 : r.style === 'sakura' ? 42 : 56;

            for (let i = 0; i < count; i++) {
                const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.12;
                let speed = 1.6 + Math.random() * 2.8;

                if (r.style === 'star') {
                    const points = 5;
                    const wave = Math.abs(Math.cos((angle * points) / 2));
                    speed = 1.4 + wave * 3.1;
                } else if (r.style === 'sakura') {
                    speed = i % 2 === 0 ? 3.1 : 1.55;
                }

                rsHanabiSparks.push({
                    x: r.x,
                    y: r.y,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,
                    alpha: 1,
                    decay: 0.013 + Math.random() * 0.012,
                    size: r.style === 'star' ? 2.4 : 1.8 + Math.random() * 1.6,
                    color: r.palette[i % r.palette.length],
                    isStar: r.style === 'star' && i % 3 === 0
                });
            }
        }

        function rsDrawPixelEmployee(ctx, emp, frame) {
            const p = 2;
            const baseX = Math.round(emp.ratio * rsHanabiW);
            const groundY = Math.round(rsGetHillY(baseX)) + 2;

            if (emp.cheerDelay > 0) emp.cheerDelay--;
            else if (emp.cheer > 0) emp.cheer--;
            if (emp.glowAlpha > 0) emp.glowAlpha = Math.max(0, emp.glowAlpha - 0.014);

            const isCheering = emp.cheer > 0 && emp.cheerDelay === 0;
            const watchingRocket = rsHanabiRockets.length > 0;

            const swayX = Math.round(Math.sin(frame * emp.swaySpeed + emp.phase) * (isCheering ? 1.2 : 0.6));
            const idleBob = Math.sin(frame * emp.swaySpeed * 2 + emp.phase) > 0.65 ? 1 : 0;
            const hopY = isCheering ? Math.round(Math.abs(Math.sin(frame * 0.26 + emp.phase)) * 5) : idleBob;

            const ox = Math.round(baseX - 4 * p + swayX);
            const oy = Math.round(groundY - 13 * p - hopY);

            const px = (col, row, w = 1, h = 1, color = '#060816') => {
                ctx.fillStyle = color;
                ctx.fillRect(ox + col * p, oy + row * p, w * p, h * p);
            };

            const body = '#060816';
            const rim = 'rgba(196, 181, 253, 0.35)';

            const headShift = emp.lookDir;
            px(3 + headShift, 2, 3, 3, body);
            px(3 + headShift, 2, 3, 1, rim);

            if (emp.style === 'woman_pony') {
                const ponyBounce = isCheering && Math.sin(frame * 0.35 + emp.phase) > 0 ? -1 : 0;
                px(2 + headShift, 2, 1, 2, body);
                px(1 + headShift, 3 + ponyBounce, 1, 2, body);
                px(1 + headShift, 3 + ponyBounce, 1, 1, rim);
            } else if (emp.style === 'woman_long') {
                px(2 + headShift, 2, 1, 4, body);
                px(6 + headShift, 2, 1, 4, body);
                px(2 + headShift, 2, 5, 1, rim);
            } else if (emp.style === 'woman_hijab') {
                px(2 + headShift, 2, 5, 3, body);
                px(2, 5, 5, 2, body);
                px(3 + headShift, 1, 3, 1, body);
                px(3 + headShift, 1, 3, 1, rim);
            } else if (emp.style === 'man_messy') {
                px(3 + headShift, 1, 1, 1, body);
                px(5 + headShift, 1, 1, 1, body);
                px(3 + headShift, 1, 3, 1, rim);
            } else {
                px(3 + headShift, 1, 3, 1, body);
                px(3 + headShift, 1, 3, 1, rim);
            }

            const isWoman = emp.style.startsWith('woman');
            px(3, 5, 3, 4, body);

            if (isWoman) {
                px(2, 8, 5, 2, body);
                px(2, 10, 5, 1, body);
                const step = isCheering && hopY > 2 ? 1 : 0;
                px(3, 11 - step, 1, 2, body);
                px(5, 11, 1, 2, body);
            } else {
                px(2, 5, 5, 2, body);
                const leftStep = isCheering && Math.sin(frame * 0.26 + emp.phase) > 0.3 ? 1 : 0;
                const rightStep = isCheering && Math.sin(frame * 0.26 + emp.phase) < -0.3 ? 1 : 0;
                px(3, 9, 1, 4 - leftStep, body);
                px(5, 9, 1, 4 - rightStep, body);
            }

            if (isCheering) {
                const wave = Math.sin(frame * 0.4 + emp.phase) > 0 ? 1 : 0;
                px(2, 5, 1, 1, body);
                px(1, 3 + wave, 1, 2, body);
                px(wave ? 0 : 1, 1 + wave, 1, 2, body);
                px(6, 5, 1, 1, body);
                px(7, 3 + (1 - wave), 1, 2, body);
                px(wave ? 7 : 8, 1 + (1 - wave), 1, 2, body);

                ctx.fillStyle = emp.glowColor;
                ctx.globalAlpha = 0.85;
                ctx.fillRect(ox + (wave ? 0 : 1) * p, oy + (wave) * p, p, p);
                ctx.fillRect(ox + (wave ? 7 : 8) * p, oy + (1 - wave) * p, p, p);
                ctx.globalAlpha = 1;
            } else if (watchingRocket && (emp.phase % 2 > 0.8)) {
                px(2, 6, 1, 3, body);
                px(6, 5, 1, 1, body);
                px(7, 3, 1, 2, body);
            } else {
                const armSway = Math.sin(frame * emp.swaySpeed + emp.phase) > 0 ? 1 : 0;
                px(2, 6 + armSway, 1, 3, body);
                px(6, 6 + (1 - armSway), 1, 3, body);
            }

            if (emp.glowAlpha > 0.05) {
                ctx.globalAlpha = emp.glowAlpha * 0.65;
                ctx.fillStyle = emp.glowColor;
                ctx.fillRect(ox + (3 + headShift) * p, oy + (emp.style === 'woman_pony' || emp.style ===
                    'woman_long' ? 2 : 1) * p, 3 * p, p);
                ctx.fillRect(ox + 2 * p, oy + 5 * p, p, p);
                ctx.fillRect(ox + 6 * p, oy + 5 * p, p, p);
                ctx.globalAlpha = 1;
            }
        }

        function rsDrawWindmill(ctx, x, groundY, h, speed) {
            const topY = groundY - h;
            ctx.fillStyle = '#0b0f26';
            ctx.beginPath();
            ctx.moveTo(x - h * 0.16, groundY + 4);
            ctx.lineTo(x - h * 0.07, topY);
            ctx.lineTo(x + h * 0.07, topY);
            ctx.lineTo(x + h * 0.16, groundY + 4);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = 'rgba(253, 224, 71, 0.55)';
            ctx.fillRect(Math.round(x - 1), Math.round(groundY - h * 0.35), 2, 3);

            ctx.save();
            ctx.translate(x, topY + 2);
            ctx.rotate(rsHanabiFrame * speed);
            ctx.fillStyle = '#0d122d';
            ctx.strokeStyle = '#182047';
            ctx.lineWidth = 1.2;
            const bladeLen = h * 0.56;
            for (let b = 0; b < 4; b++) {
                ctx.rotate(Math.PI / 2);
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.lineTo(0, -bladeLen);
                ctx.stroke();
                ctx.fillRect(1, -bladeLen, 4, bladeLen * 0.72);
            }
            ctx.fillStyle = '#1e2952';
            ctx.beginPath();
            ctx.arc(0, 0, 2.2, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }

        function rsDrawFestivalScene(ctx) {
            const groundY = rsHanabiH - 26;
            const sil = '#0c0e24';
            const tx = rsHanabiW * 0.20;
            ctx.fillStyle = sil;
            ctx.fillRect(tx - 15, groundY - 38, 4, 40);
            ctx.fillRect(tx + 11, groundY - 38, 4, 40);
            ctx.fillRect(tx - 21, groundY - 32, 42, 3);
            ctx.beginPath();
            ctx.moveTo(tx - 25, groundY - 40);
            ctx.quadraticCurveTo(tx, groundY - 36, tx + 25, groundY - 40);
            ctx.lineTo(tx + 23, groundY - 35);
            ctx.lineTo(tx - 23, groundY - 35);
            ctx.closePath();
            ctx.fill();

            [0.79, 0.91].forEach((ratio) => {
                const sx = rsHanabiW * ratio;
                ctx.fillStyle = sil;
                ctx.beginPath();
                ctx.moveTo(sx - 20, groundY - 19);
                ctx.lineTo(sx - 15, groundY - 27);
                ctx.lineTo(sx + 15, groundY - 27);
                ctx.lineTo(sx + 20, groundY - 19);
                ctx.closePath();
                ctx.fill();
                ctx.fillRect(sx - 16, groundY - 19, 3, 21);
                ctx.fillRect(sx + 13, groundY - 19, 3, 21);
                ctx.fillRect(sx - 16, groundY - 8, 32, 10);
                ctx.fillStyle = 'rgba(251, 191, 36, 0.24)';
                ctx.fillRect(sx - 13, groundY - 18, 26, 9);
            });

            const lanternStrings = [{
                    x1: 6,
                    x2: tx - 22,
                    y: groundY - 35
                },
                {
                    x1: rsHanabiW * 0.72,
                    x2: rsHanabiW - 6,
                    y: groundY - 33
                }
            ];
            lanternStrings.forEach((seg) => {
                ctx.strokeStyle = 'rgba(148, 163, 184, 0.22)';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(seg.x1, seg.y);
                ctx.quadraticCurveTo((seg.x1 + seg.x2) / 2, seg.y + 10, seg.x2, seg.y + 2);
                ctx.stroke();

                const steps = 5;
                for (let i = 1; i < steps; i++) {
                    const u = i / steps;
                    const lx = seg.x1 + (seg.x2 - seg.x1) * u;
                    const sag = Math.sin(u * Math.PI) * 6;
                    const sway = Math.sin(rsHanabiFrame * 0.04 + i) * 1.1;
                    ctx.fillStyle = i % 2 === 0 ? 'rgba(253, 224, 71, 0.75)' : 'rgba(251, 113, 133, 0.78)';
                    ctx.beginPath();
                    ctx.ellipse(lx + sway, seg.y + sag + 3, 2.3, 3.2, 0, 0, Math.PI * 2);
                    ctx.fill();
                }
            });
        }

        function rsDrawBeachScene(ctx) {
            const horizonY = rsHanabiH - 46;
            const shoreBase = rsHanabiH - 22;

            ctx.fillStyle = 'rgba(7, 20, 46, 0.90)';
            ctx.fillRect(0, horizonY, rsHanabiW, shoreBase - horizonY + 4);

            const sparkTint = rsHanabiSparks.length > 0 ? rsHanabiSparks[0].color : '#7dd3fc';
            for (let i = 0; i < 14; i++) {
                const rx = ((i * 79 + rsHanabiFrame * 0.25) % (rsHanabiW + 40)) - 20;
                const ry = horizonY + 4 + (i % 5) * 4;
                const rw = 14 + (i % 3) * 10;
                ctx.fillStyle = i % 3 === 0 ? sparkTint : '#93c5fd';
                ctx.globalAlpha = 0.14 + 0.08 * Math.sin(rsHanabiFrame * 0.05 + i);
                ctx.fillRect(rx, ry, rw, 1.5);
            }
            ctx.globalAlpha = 1;

            const drawPalm = (px, dir, h) => {
                const baseY = rsGetHillY(px) + 2;
                const sway = Math.sin(rsHanabiFrame * 0.03 + px) * 2.2;
                const topX = px + dir * 14 + sway;
                const topY = baseY - h;

                ctx.strokeStyle = '#090e22';
                ctx.lineWidth = 4;
                ctx.beginPath();
                ctx.moveTo(px, baseY);
                ctx.quadraticCurveTo(px + dir * 4, baseY - h * 0.55, topX, topY);
                ctx.stroke();

                const angles = [-2.5, -1.8, -1.0, -0.35, 0.35];
                ctx.lineWidth = 2.4;
                angles.forEach((ang, idx) => {
                    const a = ang + (dir < 0 ? Math.PI : 0) * 0.05;
                    const len = 18 + (idx % 2) * 5;
                    const ex = topX + Math.cos(a) * len;
                    const ey = topY + Math.sin(a) * len + 7;
                    ctx.beginPath();
                    ctx.moveTo(topX, topY);
                    ctx.quadraticCurveTo(topX + Math.cos(a) * (len * 0.55), topY + Math.sin(a) * (len *
                        0.45) - 4, ex, ey);
                    ctx.stroke();
                });
            };

            drawPalm(rsHanabiW * 0.06, 1, 56);
            drawPalm(rsHanabiW * 0.94, -1, 48);
        }

        function rsDrawSakuraScene(ctx) {
            const centerX = rsHanabiW * 0.50;
            const castleGroundY = rsGetHillY(centerX) + 2;
            const sil = '#0c0820';

            ctx.fillStyle = sil;
            ctx.beginPath();
            ctx.moveTo(centerX - 24, castleGroundY + 2);
            ctx.lineTo(centerX - 18, castleGroundY - 12);
            ctx.lineTo(centerX + 18, castleGroundY - 12);
            ctx.lineTo(centerX + 24, castleGroundY + 2);
            ctx.closePath();
            ctx.fill();

            const tiers = [{
                    y: castleGroundY - 12,
                    bodyW: 28,
                    roofW: 40,
                    h: 11
                },
                {
                    y: castleGroundY - 23,
                    bodyW: 20,
                    roofW: 30,
                    h: 10
                },
                {
                    y: castleGroundY - 33,
                    bodyW: 13,
                    roofW: 21,
                    h: 9
                }
            ];
            tiers.forEach((tr) => {
                ctx.fillStyle = sil;
                ctx.fillRect(centerX - tr.bodyW / 2, tr.y - tr.h, tr.bodyW, tr.h);
                ctx.beginPath();
                ctx.moveTo(centerX - tr.roofW / 2, tr.y - tr.h + 1);
                ctx.quadraticCurveTo(centerX, tr.y - tr.h - 4, centerX + tr.roofW / 2, tr.y - tr.h + 1);
                ctx.lineTo(centerX + tr.bodyW / 2, tr.y - tr.h + 4);
                ctx.lineTo(centerX - tr.bodyW / 2, tr.y - tr.h + 4);
                ctx.closePath();
                ctx.fill();
            });
            ctx.fillRect(centerX - 1, castleGroundY - 47, 2, 5);

            ctx.fillStyle = 'rgba(253, 230, 138, 0.45)';
            ctx.fillRect(centerX - 3, castleGroundY - 29, 2, 2);
            ctx.fillRect(centerX + 2, castleGroundY - 29, 2, 2);
            ctx.fillRect(centerX - 1, castleGroundY - 38, 2, 2);

            const drawSakuraTree = (tx, dir) => {
                const baseY = rsGetHillY(tx) + 2;
                ctx.strokeStyle = sil;
                ctx.lineWidth = 4.5;
                ctx.beginPath();
                ctx.moveTo(tx, baseY);
                ctx.quadraticCurveTo(tx + dir * 4, baseY - 24, tx + dir * 12, baseY - 40);
                ctx.stroke();

                const blobs = [{
                        dx: dir * 6,
                        dy: -42,
                        r: 16
                    },
                    {
                        dx: dir * 20,
                        dy: -38,
                        r: 13
                    },
                    {
                        dx: dir * -4,
                        dy: -35,
                        r: 12
                    },
                    {
                        dx: dir * 12,
                        dy: -49,
                        r: 11
                    }
                ];
                blobs.forEach((b) => {
                    ctx.fillStyle = sil;
                    ctx.beginPath();
                    ctx.arc(tx + b.dx, baseY + b.dy, b.r, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(244, 114, 182, 0.28)';
                    ctx.lineWidth = 1.5;
                    ctx.beginPath();
                    ctx.arc(tx + b.dx, baseY + b.dy, b.r, Math.PI * 1.1, Math.PI * 1.9);
                    ctx.stroke();
                });
            };

            drawSakuraTree(rsHanabiW * 0.05, 1);
            drawSakuraTree(rsHanabiW * 0.95, -1);

            for (let i = 0; i < 10; i++) {
                const px = ((i * 97 + rsHanabiFrame * (0.45 + (i % 3) * 0.15)) % (rsHanabiW + 20)) - 10;
                const py = rsHanabiH * 0.35 + ((i * 53 + rsHanabiFrame * 0.35) % (rsHanabiH * 0.6));
                const flutter = Math.sin(rsHanabiFrame * 0.06 + i) * 3;
                ctx.fillStyle = i % 2 === 0 ? 'rgba(251, 207, 232, 0.55)' : 'rgba(244, 114, 182, 0.45)';
                ctx.beginPath();
                ctx.ellipse(px, py + flutter, 2.2, 1.2, rsHanabiFrame * 0.03 + i, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function rsDrawSkyline(ctx) {
            const mode = rsGetHanabiMode();

            if (mode === 'mix') {
                rsDrawWindmill(ctx, rsHanabiW * 0.21, rsGetHillY(rsHanabiW * 0.21), 46, 0.014);
                rsDrawWindmill(ctx, rsHanabiW * 0.80, rsGetHillY(rsHanabiW * 0.80), 36, 0.018);
            } else if (mode === 'hanabi') {
                rsDrawFestivalScene(ctx);
            } else if (mode === 'star') {
                rsDrawBeachScene(ctx);
            } else if (mode === 'sakura') {
                rsDrawSakuraScene(ctx);
            }

            ctx.fillStyle = '#060816';
            ctx.beginPath();
            ctx.moveTo(0, rsHanabiH);
            for (let x = 0; x <= rsHanabiW; x += 6) {
                ctx.lineTo(x, Math.round(rsGetHillY(x)));
            }
            ctx.lineTo(rsHanabiW, rsHanabiH);
            ctx.closePath();
            ctx.fill();

            if (mode === 'mix' || mode === 'sakura') {
                for (let i = 0; i < rsHanabiGrass.length; i++) {
                    const g = rsHanabiGrass[i];
                    const gy = Math.round(rsGetHillY(g.x));
                    const breeze = Math.round(Math.sin(rsHanabiFrame * 0.05 + g.phase) * 1.2);
                    ctx.fillStyle = '#060816';
                    ctx.fillRect(Math.round(g.x), gy - g.h, 2, g.h + 2);
                    ctx.fillRect(Math.round(g.x + breeze), gy - g.h - 2, 2, 2);
                }
            }

            for (let i = 0; i < rsHanabiEmployees.length; i++) {
                rsDrawPixelEmployee(ctx, rsHanabiEmployees[i], rsHanabiFrame);
            }
        }

        function rsDrawMiniStar(ctx, x, y, r) {
            ctx.beginPath();
            for (let i = 0; i < 4; i++) {
                const a = (i * Math.PI) / 2;
                ctx.moveTo(x - Math.cos(a) * r * 1.9, y - Math.sin(a) * r * 1.9);
                ctx.lineTo(x + Math.cos(a) * r * 1.9, y + Math.sin(a) * r * 1.9);
            }
            ctx.stroke();
        }

        function rsAnimateHanabi() {
            const canvas = document.getElementById('rs-hanabi-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            rsHanabiFrame++;

            ctx.globalCompositeOperation = 'destination-out';
            ctx.fillStyle = 'rgba(0, 0, 0, 0.24)';
            ctx.fillRect(0, 0, rsHanabiW, rsHanabiH);
            ctx.globalCompositeOperation = 'source-over';

            for (let i = 0; i < rsHanabiStars.length; i++) {
                const st = rsHanabiStars[i];
                ctx.globalAlpha = 0.25 + 0.65 * Math.abs(Math.sin(rsHanabiFrame * st.speed + st.phase));
                ctx.fillStyle = '#e0e7ff';
                ctx.beginPath();
                ctx.arc(st.x, st.y, st.r, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.globalAlpha = 1;

            for (let i = rsHanabiRockets.length - 1; i >= 0; i--) {
                const r = rsHanabiRockets[i];
                r.x += r.vx;
                r.y += r.vy;
                r.ticks++;

                ctx.shadowColor = r.color;
                ctx.shadowBlur = 10;
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.arc(r.x, r.y, 2.5, 0, Math.PI * 2);
                ctx.fill();

                if (r.ticks >= r.maxTicks) {
                    rsExplodeRocket(r);
                    rsHanabiRockets.splice(i, 1);
                }
            }

            for (let i = rsHanabiSparks.length - 1; i >= 0; i--) {
                const p = rsHanabiSparks[i];
                p.vx *= 0.975;
                p.vy = p.vy * 0.975 + 0.032;
                p.x += p.vx;
                p.y += p.vy;
                p.alpha -= p.decay;

                if (p.alpha <= 0) {
                    rsHanabiSparks.splice(i, 1);
                    continue;
                }

                ctx.globalAlpha = p.alpha;
                ctx.shadowColor = p.color;
                ctx.shadowBlur = 9;
                ctx.fillStyle = p.color;
                ctx.strokeStyle = p.color;
                ctx.lineWidth = 1.2;

                if (p.isStar) {
                    rsDrawMiniStar(ctx, p.x, p.y, p.size);
                } else {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
            ctx.shadowBlur = 0;
            ctx.globalAlpha = 1;

            rsDrawSkyline(ctx);
            rsHanabiRaf = requestAnimationFrame(rsAnimateHanabi);
        }

        function rsStartHanabiLoop() {
            rsResizeHanabiCanvas();
            rsApplyHanabiSkyTint();
            if (!rsHanabiRaf) {
                rsAnimateHanabi();
                if (rsHanabiLaunched === 0) {
                    setTimeout(() => rsLaunchRocketAt(rsHanabiW * 0.5, rsHanabiH * 0.30, rsGetHanabiMode()), 220);
                }
            }
        }

        function rsStopHanabiLoop() {
            if (rsHanabiRaf) {
                cancelAnimationFrame(rsHanabiRaf);
                rsHanabiRaf = null;
            }
            if (rsHanabiAutoTimer) {
                clearInterval(rsHanabiAutoTimer);
                rsHanabiAutoTimer = null;
                const btn = document.getElementById('rs-hanabi-auto-btn');
                if (btn) {
                    btn.textContent = '✨ Auto Show: Off';
                    btn.className =
                        'px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 transition';
                }
            }
        }

        window.rsToggleHanabiAuto = function() {
            const btn = document.getElementById('rs-hanabi-auto-btn');
            if (rsHanabiAutoTimer) {
                clearInterval(rsHanabiAutoTimer);
                rsHanabiAutoTimer = null;
                if (btn) {
                    btn.textContent = '✨ Auto Show: Off';
                    btn.className =
                        'px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 transition';
                }
                return;
            }
            rsStartHanabiLoop();
            rsLaunchRocketAt(rsHanabiW * (0.2 + Math.random() * 0.6), rsHanabiH * (0.18 + Math.random() *
            0.32));
            rsHanabiAutoTimer = setInterval(() => {
                rsLaunchRocketAt(
                    rsHanabiW * (0.15 + Math.random() * 0.7),
                    rsHanabiH * (0.15 + Math.random() * 0.35)
                );
            }, 950);
            if (btn) {
                btn.textContent = '✨ Auto Show: On';
                btn.className =
                    'px-3 py-1.5 rounded-xl text-xs font-extrabold bg-indigo-600 text-white shadow-sm transition';
            }
        };

        window.rsToggleHanabiSfx = function() {
            rsHanabiSfxOn = !rsHanabiSfxOn;
            const btn = document.getElementById('rs-hanabi-sfx-btn');
            if (btn) btn.textContent = rsHanabiSfxOn ? '🔊 SFX On' : '🔇 SFX Off';
        };

        window.rsLaunchGrandFinale = function() {
            rsStartHanabiLoop();
            const styles = ['hanabi', 'sakura', 'star', 'mix', 'hanabi', 'sakura', 'mix'];
            styles.forEach((st, idx) => {
                setTimeout(() => {
                    const x = rsHanabiW * (0.14 + (idx / (styles.length - 1)) * 0.72);
                    const y = rsHanabiH * (0.16 + (idx % 2 === 0 ? 0.08 : 0.22));
                    rsLaunchRocketAt(x, y, st);
                }, idx * 170);
            });
            rsAddBreak();
        };

        const hanabiCanvas = document.getElementById('rs-hanabi-canvas');
        if (hanabiCanvas) {
            hanabiCanvas.addEventListener('pointerdown', (e) => {
                const rect = hanabiCanvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                rsLaunchRocketAt(x, y);
            });
        }

        const hanabiStyleSelect = document.getElementById('rs-hanabi-style');
        if (hanabiStyleSelect) {
            hanabiStyleSelect.addEventListener('change', () => {
                rsApplyHanabiSkyTint();
                const c = document.getElementById('rs-hanabi-canvas');
                if (c) c.getContext('2d').clearRect(0, 0, rsHanabiW, rsHanabiH);
            });
            rsApplyHanabiSkyTint();
        }

        window.addEventListener('resize', () => {
            if (rsHanabiRaf) rsResizeHanabiCanvas();
        });

        // Boot all studio modules
        rsRenderBreakCount();
        rsStartHangman();
        rsInitHarmony();
        rsStartMemory();
        rsChangeNoiseColor('green');
    })();
</script>
