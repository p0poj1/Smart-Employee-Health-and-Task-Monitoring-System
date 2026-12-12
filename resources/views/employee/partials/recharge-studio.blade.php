<!-- Aura Recharge Studio — Anime Twilight & Neon-Pastel Edition (100% Offline) -->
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

    @keyframes rsPopBurst {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        45% {
            transform: scale(1.22);
            opacity: 0.65;
        }

        100% {
            transform: scale(0.84);
            opacity: 1;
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

    @keyframes rsTwinkle {

        0%,
        100% {
            opacity: 0.35;
            transform: scale(0.9);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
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

    .rs-orb {
        box-shadow: inset -4px -6px 12px rgba(15, 23, 42, 0.16),
            inset 4px 4px 10px rgba(255, 255, 255, 0.78),
            0 6px 14px rgba(99, 102, 241, 0.18);
    }

    .rs-orb:hover {
        box-shadow: inset -4px -6px 12px rgba(15, 23, 42, 0.16),
            inset 4px 4px 10px rgba(255, 255, 255, 0.9),
            0 0 18px rgba(168, 85, 247, 0.45);
    }

    .rs-bubble-popped {
        animation: rsPopBurst 0.3s ease-out forwards;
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

    .rs-star-twinkle {
        animation: rsTwinkle 2.8s ease-in-out infinite;
    }
</style>

<div id="aura-recharge-studio"
    class="rounded-3xl shadow-xl border border-indigo-200/80 overflow-hidden bg-white scroll-mt-8">

    <!-- Animated Neon Top Accent Line -->
    <div class="h-1.5 w-full rs-anime-accent"></div>

    <!-- Anime Twilight Aurora Header -->
    <div class="rs-aurora-bg p-6 sm:px-8 text-white relative overflow-hidden">
        <!-- Decorative Ambient Glows -->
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
                        Step out of work mode for 2 minutes — cozy games, lo-fi soundscapes, and interactive anime
                        hanabi fireworks.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- Active Ambient Audio Pill -->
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
            <button type="button" data-rs-tab="bubbles" onclick="switchRechargeTab('bubbles')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🫧 Neon Stress Pop
            </button>
            <button type="button" data-rs-tab="memory" onclick="switchRechargeTab('memory')"
                class="rs-tab-btn px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition bg-white/10 text-indigo-100 border border-white/15 hover:bg-white/20">
                🌸 Starlight Memory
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
        <!-- TAB 1: COZY HANGMAN (Anime Lo-Fi Café + Starter Clue)   -->
        <!-- ======================================================= -->
        <div id="rs-panel-hangman" class="rs-panel space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mr-1">Theme:</span>
                    <button type="button" onclick="rsSetHangmanPack('food')" data-hm-pack="food"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-pink-500 to-amber-500 text-white shadow-sm transition">
                        🍜 Malaysian Food
                    </button>
                    <button type="button" onclick="rsSetHangmanPack('tech')" data-hm-pack="tech"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-700 transition">
                        💻 Tech Life
                    </button>
                    <button type="button" onclick="rsSetHangmanPack('care')" data-hm-pack="care"
                        class="rs-hm-pack px-3.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition">
                        🌸 Self-Care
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
                <!-- Left: Glowing Anime Coffee Cup Meter -->
                <div
                    class="relative overflow-hidden rounded-2xl p-6 text-center space-y-3 bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white border border-purple-500/30 shadow-lg">
                    <div
                        class="pointer-events-none absolute -top-8 -right-8 w-28 h-28 rounded-full bg-pink-500/25 blur-2xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-8 -left-8 w-28 h-28 rounded-full bg-amber-400/20 blur-2xl">
                    </div>

                    <!-- Animated Steam Curls -->
                    <div id="rs-hm-steam-wrap"
                        class="relative z-10 h-6 flex items-end justify-center gap-2.5 text-amber-200/90 text-sm font-bold select-none">
                        <span class="rs-steam-1 inline-block">〜</span>
                        <span class="rs-steam-2 inline-block">〜</span>
                        <span class="rs-steam-3 inline-block">〜</span>
                    </div>

                    <div id="rs-hm-cup-icon" class="relative z-10 text-5xl leading-none select-none rs-float">
                        ☕
                    </div>

                    <div class="relative z-10 space-y-1.5 pt-2">
                        <div class="flex justify-between text-[11px] font-bold text-indigo-200">
                            <span>Café Warmth</span>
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
                        Guess the cozy word before your cup goes iced!
                    </p>
                </div>

                <!-- Right: Starter Clue + Word Tiles + Neon-Pastel Keyboard -->
                <div class="lg:col-span-2 space-y-4">
                    <!-- First-Letter Starter Clue Badge -->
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

                    <!-- Word Tiles -->
                    <div id="rs-hm-word"
                        class="flex flex-wrap items-center justify-center gap-2 py-4 px-3 rounded-2xl bg-white/80 border border-indigo-100 shadow-inner min-h-[76px] select-none">
                    </div>

                    <!-- A-Z Keyboard -->
                    <div id="rs-hm-keyboard" class="flex flex-wrap justify-center gap-1.5 max-w-xl mx-auto">
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 2: NEON STRESS POP (Multi-Key Pentatonic Orbs)      -->
        <!-- ======================================================= -->
        <div id="rs-panel-bubbles" class="rs-panel hidden space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Neon Sakura Stress Pop</h4>
                    <p class="text-xs text-slate-500">Every orb is tuned to a unique pentatonic note — tap around to
                        play a melody while popping!</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <select id="rs-pop-scale" onchange="rsSetPopScale(this.value)"
                        class="text-xs font-bold rounded-xl border border-indigo-200 bg-white text-indigo-700 px-3 py-1.5 focus:border-fuchsia-400 focus:ring-2 focus:ring-fuchsia-300/30 transition">
                        <option value="cmaj">🌸 C Major Pentatonic</option>
                        <option value="hirajoshi">🎐 Anime Hirajoshi (Koto)</option>
                        <option value="gkalimba">✨ G Dreamy Kalimba</option>
                    </select>
                    <span id="rs-bubble-count"
                        class="px-3 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-fuchsia-50 to-indigo-50 text-fuchsia-700 border border-fuchsia-200">
                        0 / 25 Popped
                    </span>
                    <button type="button" id="rs-bubble-sound-btn" onclick="rsTogglePopSound()"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-indigo-50 text-slate-700 border border-slate-200 transition">
                        🔊 Sound On
                    </button>
                    <button type="button" onclick="rsResetBubbles()"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-900 hover:bg-fuchsia-600 text-white shadow-sm transition">
                        ↻ Fresh Sheet
                    </button>
                </div>
            </div>

            <div id="rs-bubble-status"
                class="hidden px-4 py-3 rounded-2xl bg-gradient-to-r from-emerald-50 via-cyan-50 to-indigo-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold text-center">
                ✨ Sheet cleared! Instant musical reset — switch scales or grab a Fresh Sheet anytime.
            </div>

            <div
                class="relative overflow-hidden rounded-2xl p-6 sm:p-7 bg-gradient-to-br from-slate-900 via-indigo-950 to-fuchsia-950 border border-indigo-500/30 shadow-inner">
                <div
                    class="pointer-events-none absolute top-0 left-1/4 w-44 h-44 bg-cyan-400/15 rounded-full blur-3xl">
                </div>
                <div
                    class="pointer-events-none absolute bottom-0 right-1/4 w-44 h-44 bg-pink-500/20 rounded-full blur-3xl">
                </div>

                <div id="rs-bubble-grid" class="relative z-10 grid grid-cols-5 gap-3 sm:gap-4 max-w-md mx-auto">
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 3: STARLIGHT MEMORY MATCH (Holographic 3D Cards)    -->
        <!-- ======================================================= -->
        <div id="rs-panel-memory" class="rs-panel hidden space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Starlight Memory Match</h4>
                    <p class="text-xs text-slate-500">Flip holographic cards and match all 6 cozy icons — zero timer,
                        pure chill.</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <span id="rs-mem-stats"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 border border-indigo-200">
                        Pairs: 0 / 6 &bull; Moves: 0
                    </span>
                    <button type="button" onclick="rsStartMemory()"
                        class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-900 hover:bg-indigo-600 text-white shadow-sm transition">
                        ↻ Shuffle
                    </button>
                </div>
            </div>

            <div id="rs-mem-status"
                class="hidden px-4 py-3 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold text-center">
            </div>

            <div
                class="rounded-2xl p-5 sm:p-7 bg-gradient-to-br from-indigo-50/90 via-white to-fuchsia-50/80 border border-indigo-100 shadow-inner">
                <div id="rs-mem-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-3 sm:gap-4 max-w-lg mx-auto">
                </div>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- TAB 4: LO-FI CALM MIXER (Brown / Pink / Green Selector) -->
        <!-- ======================================================= -->
        <div id="rs-panel-mixer" class="rs-panel hidden space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-800">Lo-Fi Ambient Soundscape Mixer</h4>
                    <p class="text-xs text-slate-500">
                        Mix soothing synthesized audio offline — keeps playing softly while you browse the dashboard!
                    </p>
                </div>
                <button type="button" onclick="rsMuteAllSounds()"
                    class="px-4 py-1.5 rounded-xl text-xs font-bold bg-white hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-700 border border-slate-200 transition">
                    🔇 Mute All
                </button>
            </div>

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

                <!-- Warm Lo-Fi Noise Hum (Brown / Pink / Green Dropdown) -->
                <div id="rs-card-brown"
                    class="p-5 rounded-2xl bg-white border border-slate-200 space-y-3.5 transition duration-300 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span id="rs-noise-icon"
                                class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-400 to-rose-500 text-white flex items-center justify-center text-xl shadow-md shadow-amber-400/25 shrink-0">🎧</span>
                            <div class="min-w-0">
                                <h5 class="text-sm font-extrabold text-slate-800">Lo-Fi Focus Noise</h5>
                                <p id="rs-noise-desc" class="text-[11px] text-slate-500 truncate">Deep cozy brown
                                    rumble for focus</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <div id="rs-eq-brown" class="flex items-end gap-0.5 h-5 opacity-25">
                                <span class="rs-eq-bar rs-eq-b1 bg-amber-500"></span>
                                <span class="rs-eq-bar rs-eq-b2 bg-rose-400"></span>
                                <span class="rs-eq-bar rs-eq-b3 bg-amber-500"></span>
                                <span class="rs-eq-bar rs-eq-b4 bg-orange-400"></span>
                            </div>
                            <button type="button" id="rs-btn-brown" onclick="rsToggleAmbient('brown')"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-amber-500 hover:text-white transition">
                                Play
                            </button>
                        </div>
                    </div>

                    <!-- Noise Color Selector (Brown / Pink / Green) -->
                    <div class="flex items-center gap-2.5">
                        <label for="rs-noise-color"
                            class="text-[11px] font-bold text-slate-400 shrink-0">Color</label>
                        <select id="rs-noise-color" onchange="rsChangeNoiseColor(this.value)"
                            class="flex-1 text-xs font-bold rounded-xl border border-slate-200 bg-slate-50 text-slate-700 px-3 py-1.5 focus:border-amber-400 focus:ring-2 focus:ring-amber-300/30 transition">
                            <option value="brown">🤎 Brown Noise (Deep Cozy Rumble)</option>
                            <option value="pink">💗 Pink Noise (Balanced Waterfall)</option>
                            <option value="green">🌿 Green Noise (500Hz Nature Breeze)</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-[11px] font-bold text-slate-400">Vol</span>
                        <input type="range" id="rs-vol-brown" min="0" max="100" value="40"
                            oninput="rsSetAmbientVol('brown', this.value)"
                            class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-amber-500">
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

            <!-- Interactive Night Sky Canvas -->
            <div id="rs-hanabi-wrap"
                class="relative rounded-2xl overflow-hidden border border-fuchsia-400/35 shadow-xl h-[310px] sm:h-[340px] cursor-crosshair select-none"
                style="background: linear-gradient(180deg, #050816 0%, #111538 52%, #2b164c 84%, #4a1942 100%);">
                <canvas id="rs-hanabi-canvas" class="w-full h-full block"></canvas>

                <!-- Subtle Overlay Counter & Prompt -->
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

            if (tabName === 'hanabi') {
                rsStartHanabiLoop();
            } else {
                rsStopHanabiLoop();
            }
        };

        // ============================================================
        // TAB 1: COZY HANGMAN (ANIME LO-FI CAFÉ + FIRST-LETTER CLUE)
        // ============================================================
        const hmPacks = {
            food: [{
                    word: 'NASI LEMAK',
                    hint: 'Coconut rice, spicy sambal, crispy ikan bilis & egg!'
                },
                {
                    word: 'TEH TARIK',
                    hint: 'Frothy pulled milk tea at every late-night mamak.'
                },
                {
                    word: 'ROTI CANAI',
                    hint: 'Crispy flaky flatbread dipped in dhal or curry.'
                },
                {
                    word: 'CHAR KUEY TEOW',
                    hint: 'Smoky wok-fried flat rice noodles.'
                },
                {
                    word: 'CURRY PUFF',
                    hint: 'Golden spiral pastry filled with spiced potatoes.'
                },
                {
                    word: 'CENDOL',
                    hint: 'Shaved ice, pandan jelly, coconut milk & gula melaka.'
                },
                {
                    word: 'SATAY',
                    hint: 'Charcoal-grilled skewers served with peanut sauce.'
                }
            ],
            tech: [{
                    word: 'LARAVEL',
                    hint: 'The PHP framework powering this very dashboard!'
                },
                {
                    word: 'DATABASE',
                    hint: 'Structured home for all your telemetry and tables.'
                },
                {
                    word: 'DEBUGGING',
                    hint: 'Hunting down that one sneaky missing semicolon.'
                },
                {
                    word: 'WEBHOOK',
                    hint: 'How your Xiaomi Band pushes live JSON automatically.'
                },
                {
                    word: 'ALGORITHM',
                    hint: 'Step-by-step logic that powers smart systems.'
                },
                {
                    word: 'FRONTEND',
                    hint: 'The visual interface users see and click.'
                },
                {
                    word: 'FIREWALL',
                    hint: 'Digital shield protecting your server.'
                }
            ],
            care: [{
                    word: 'HYDRATE',
                    hint: 'Take a sip of cool water right now.'
                },
                {
                    word: 'STRETCH',
                    hint: 'Roll your shoulders back and loosen your neck.'
                },
                {
                    word: 'BREATHE',
                    hint: 'Slow 4-second inhale, gentle 6-second exhale.'
                },
                {
                    word: 'SUNLIGHT',
                    hint: 'Natural afternoon energy without extra caffeine.'
                },
                {
                    word: 'UNPLUG',
                    hint: 'Step away from glowing screens before bed.'
                },
                {
                    word: 'MINDFUL',
                    hint: 'Staying calm and grounded in the present moment.'
                },
                {
                    word: 'RESTFUL',
                    hint: 'Deep, uninterrupted sleep recovery.'
                }
            ]
        };

        const hmPackStyles = {
            food: 'from-pink-500 to-amber-500',
            tech: 'from-indigo-500 to-cyan-500',
            care: 'from-emerald-500 to-teal-500'
        };

        let hmCurrentPack = 'food';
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
            const list = hmPacks[hmCurrentPack] || hmPacks.food;
            let pick;
            do {
                pick = list[Math.floor(Math.random() * list.length)];
            } while (list.length > 1 && pick.word === hmTarget.word);

            hmTarget = pick;
            hmGuessed = new Set();
            hmWrong = 0;
            hmFinished = false;

            // Automatically reveal the first letter as a starter clue
            hmStarterLetter = hmTarget.word.trim().charAt(0);
            if (hmStarterLetter) {
                hmGuessed.add(hmStarterLetter);
            }

            const wordParts = hmTarget.word.trim().split(/\s+/);
            const letterCount = hmTarget.word.replace(/\s+/g, '').length;
            const clueEl = document.getElementById('rs-hm-starter-clue');
            const metaEl = document.getElementById('rs-hm-word-meta');
            if (clueEl) {
                clueEl.textContent = `✨ Starter Clue: Starts with "${hmStarterLetter}"`;
            }
            if (metaEl) {
                metaEl.textContent =
                    `${wordParts.length} ${wordParts.length === 1 ? 'Word' : 'Words'} • ${letterCount} Letters`;
            }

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
                    remaining >= 1 ? `${remaining} / 6 Cooling` :
                    '0 / 6 Iced!';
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
                    let cls =
                        'bg-white hover:bg-gradient-to-br hover:from-indigo-500 hover:to-fuchsia-500 hover:text-white hover:border-transparent text-slate-700 border-slate-200 shadow-sm hover:-translate-y-0.5';
                    if (hit) cls =
                        'bg-gradient-to-br from-emerald-400 to-teal-500 text-white border-emerald-400 shadow-sm';
                    else if (used) cls = 'bg-slate-100 text-slate-300 border-slate-100';

                    return `<button type="button" ${used || hmFinished ? 'disabled' : ''} onclick="rsGuessLetter('${l}')"
                        class="w-8 h-9 sm:w-9 sm:h-9 rounded-xl border text-xs font-extrabold transition ${cls}">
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
                        `<span>✨ Warm &amp; cozy! You nailed <strong>${hmTarget.word}</strong>!</span>
                        <button type="button" onclick="rsStartHangman()" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-xs font-extrabold hover:opacity-95 shadow-sm">Play Again</button>`;
                } else {
                    statusBox.className =
                        'px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold flex flex-wrap items-center justify-between gap-2 bg-gradient-to-r from-amber-50 to-pink-50 border border-amber-200 text-amber-900';
                    statusBox.innerHTML =
                        `<span>🧊 Cup went iced — the word was <strong>${hmTarget.word}</strong>. Brew another round?</span>
                        <button type="button" onclick="rsStartHangman()" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-pink-500 to-amber-500 text-white text-xs font-extrabold hover:opacity-95 shadow-sm">Fresh Cup</button>`;
                }
            }

            rsRenderHangman(letter);
        };

        // ============================================================
        // TAB 2: NEON SAKURA STRESS POP (TUNED PENTATONIC KEYS)
        // ============================================================
        let rsPopSoundOn = true;
        let rsPoppedSet = new Set();
        let rsCurrentPopScale = 'cmaj';

        const rsPopScales = {
            // 2-octave C Major Pentatonic (C4 -> C6)
            cmaj: {
                notes: [{
                        name: 'C4',
                        freq: 261.63
                    }, {
                        name: 'D4',
                        freq: 293.66
                    }, {
                        name: 'E4',
                        freq: 329.63
                    },
                    {
                        name: 'G4',
                        freq: 392.00
                    }, {
                        name: 'A4',
                        freq: 440.00
                    },
                    {
                        name: 'C5',
                        freq: 523.25
                    }, {
                        name: 'D5',
                        freq: 587.33
                    }, {
                        name: 'E5',
                        freq: 659.25
                    },
                    {
                        name: 'G5',
                        freq: 783.99
                    }, {
                        name: 'A5',
                        freq: 880.00
                    },
                    {
                        name: 'C6',
                        freq: 1046.50
                    }
                ],
                wave: 'triangle'
            },
            // Japanese Hirajoshi Pentatonic (C, D, Eb, G, Ab)
            hirajoshi: {
                notes: [{
                        name: 'C4',
                        freq: 261.63
                    }, {
                        name: 'D4',
                        freq: 293.66
                    }, {
                        name: 'Eb4',
                        freq: 311.13
                    },
                    {
                        name: 'G4',
                        freq: 392.00
                    }, {
                        name: 'Ab4',
                        freq: 415.30
                    },
                    {
                        name: 'C5',
                        freq: 523.25
                    }, {
                        name: 'D5',
                        freq: 587.33
                    }, {
                        name: 'Eb5',
                        freq: 622.25
                    },
                    {
                        name: 'G5',
                        freq: 783.99
                    }, {
                        name: 'Ab5',
                        freq: 830.61
                    },
                    {
                        name: 'C6',
                        freq: 1046.50
                    }
                ],
                wave: 'sine'
            },
            // G Major Pentatonic Kalimba (G3 -> G5)
            gkalimba: {
                notes: [{
                        name: 'G3',
                        freq: 196.00
                    }, {
                        name: 'A3',
                        freq: 220.00
                    }, {
                        name: 'B3',
                        freq: 246.94
                    },
                    {
                        name: 'D4',
                        freq: 293.66
                    }, {
                        name: 'E4',
                        freq: 329.63
                    },
                    {
                        name: 'G4',
                        freq: 392.00
                    }, {
                        name: 'A4',
                        freq: 440.00
                    }, {
                        name: 'B4',
                        freq: 493.88
                    },
                    {
                        name: 'D5',
                        freq: 587.33
                    }, {
                        name: 'E5',
                        freq: 659.25
                    },
                    {
                        name: 'G5',
                        freq: 783.99
                    }
                ],
                wave: 'sine'
            }
        };

        const rsBubblePastels = [
            'from-pink-300 via-fuchsia-400 to-purple-500 border-pink-200/80',
            'from-sky-300 via-cyan-400 to-indigo-500 border-cyan-200/80',
            'from-violet-300 via-purple-400 to-fuchsia-500 border-violet-200/80',
            'from-emerald-300 via-teal-400 to-cyan-500 border-emerald-200/80',
            'from-amber-200 via-rose-300 to-pink-500 border-amber-200/80'
        ];

        function rsGetBubbleNote(index) {
            const scale = rsPopScales[rsCurrentPopScale] || rsPopScales.cmaj;
            // Map rows bottom-to-top and columns left-to-right so every orb has a distinct key
            const rowFromBottom = 4 - Math.floor(index / 5);
            const col = index % 5;
            const noteIdx = Math.min(scale.notes.length - 1, rowFromBottom + col * 2 > scale.notes.length - 1 ?
                (rowFromBottom * 2 + col) % scale.notes.length :
                (rowFromBottom + col) % scale.notes.length);
            return scale.notes[noteIdx];
        }

        function rsPlayPopNote(index) {
            if (!rsPopSoundOn) return;
            try {
                const ctx = rsGetAudioCtx();
                if (!ctx) return;
                const now = ctx.currentTime;
                const scale = rsPopScales[rsCurrentPopScale] || rsPopScales.cmaj;
                const note = rsGetBubbleNote(index);

                // 1. Crisp musical pentatonic bell/kalimba tone
                const toneOsc = ctx.createOscillator();
                const toneGain = ctx.createGain();
                toneOsc.type = scale.wave;
                toneOsc.frequency.setValueAtTime(note.freq, now);
                toneGain.gain.setValueAtTime(0.001, now);
                toneGain.gain.exponentialRampToValueAtTime(0.15, now + 0.012);
                toneGain.gain.exponentialRampToValueAtTime(0.0008, now + 0.42);
                toneOsc.connect(toneGain);
                toneGain.connect(ctx.destination);
                toneOsc.start(now);
                toneOsc.stop(now + 0.45);

                // 2. Soft harmonic overtone shimmer (octave up)
                const overOsc = ctx.createOscillator();
                const overGain = ctx.createGain();
                overOsc.type = 'sine';
                overOsc.frequency.setValueAtTime(note.freq * 2, now);
                overGain.gain.setValueAtTime(0.001, now);
                overGain.gain.exponentialRampToValueAtTime(0.045, now + 0.01);
                overGain.gain.exponentialRampToValueAtTime(0.0005, now + 0.22);
                overOsc.connect(overGain);
                overGain.connect(ctx.destination);
                overOsc.start(now);
                overOsc.stop(now + 0.24);

                // 3. Subtle tactile bubble "pop" click at attack
                const popOsc = ctx.createOscillator();
                const popGain = ctx.createGain();
                popOsc.type = 'sine';
                popOsc.frequency.setValueAtTime(note.freq * 1.4, now);
                popOsc.frequency.exponentialRampToValueAtTime(note.freq * 0.5, now + 0.045);
                popGain.gain.setValueAtTime(0.09, now);
                popGain.gain.exponentialRampToValueAtTime(0.001, now + 0.05);
                popOsc.connect(popGain);
                popGain.connect(ctx.destination);
                popOsc.start(now);
                popOsc.stop(now + 0.055);
            } catch (e) {}
        }

        window.rsSetPopScale = function(scaleKey) {
            rsCurrentPopScale = scaleKey;
            rsResetBubbles();
        };

        window.rsTogglePopSound = function() {
            rsPopSoundOn = !rsPopSoundOn;
            const btn = document.getElementById('rs-bubble-sound-btn');
            if (btn) btn.textContent = rsPopSoundOn ? '🔊 Sound On' : '🔇 Sound Off';
        };

        window.rsResetBubbles = function() {
            rsPoppedSet = new Set();
            const grid = document.getElementById('rs-bubble-grid');
            const status = document.getElementById('rs-bubble-status');
            const countEl = document.getElementById('rs-bubble-count');
            if (status) status.classList.add('hidden');
            if (countEl) countEl.textContent = '0 / 25 Popped';
            if (!grid) return;

            let html = '';
            for (let i = 0; i < 25; i++) {
                const colorCls = rsBubblePastels[(i + Math.floor(i / 5)) % rsBubblePastels.length];
                const note = rsGetBubbleNote(i);
                html += `<button type="button" id="rs-bub-${i}" onclick="rsPopBubble(${i})" title="Note: ${note.name}"
                    class="rs-orb aspect-square rounded-full bg-gradient-to-br ${colorCls} border-2 hover:scale-105 active:scale-90 transition duration-150 flex items-center justify-center relative cursor-pointer">
                    <span class="w-3.5 h-2 rounded-full bg-white/75 -rotate-45 absolute top-2.5 left-2.5 pointer-events-none"></span>
                    <span class="text-[10px] font-extrabold text-white/85 drop-shadow pointer-events-none">${note.name}</span>
                </button>`;
            }
            grid.innerHTML = html;
        };

        window.rsPopBubble = function(index) {
            if (rsPoppedSet.has(index)) return;
            rsPoppedSet.add(index);
            rsPlayPopNote(index);

            const note = rsGetBubbleNote(index);
            const el = document.getElementById('rs-bub-' + index);
            if (el) {
                el.className =
                    'aspect-square rounded-full bg-white/5 border border-dashed border-fuchsia-300/35 flex flex-col items-center justify-center text-fuchsia-300/80 text-xs font-bold rs-bubble-popped cursor-default';
                el.innerHTML = `<span>✦</span><span class="text-[9px] text-indigo-300/70">${note.name}</span>`;
                el.disabled = true;
            }

            const countEl = document.getElementById('rs-bubble-count');
            if (countEl) countEl.textContent = `${rsPoppedSet.size} / 25 Popped`;

            if (rsPoppedSet.size === 25) {
                rsAddBreak();
                rsPlayVictoryChord();
                const status = document.getElementById('rs-bubble-status');
                if (status) status.classList.remove('hidden');
            }
        };

        // ============================================================
        // TAB 3: STARLIGHT MEMORY MATCH (UNCHANGED)
        // ============================================================
        const rsMemIcons = ['🌸', '🌙', '☕', '🎧', '💧', '✨'];
        let rsMemCards = [];
        let rsMemOpen = [];
        let rsMemMatched = 0;
        let rsMemMoves = 0;
        let rsMemLocked = false;

        window.rsStartMemory = function() {
            rsMemCards = [...rsMemIcons, ...rsMemIcons].sort(() => Math.random() - 0.5);
            rsMemOpen = [];
            rsMemMatched = 0;
            rsMemMoves = 0;
            rsMemLocked = false;

            const stats = document.getElementById('rs-mem-stats');
            const status = document.getElementById('rs-mem-status');
            if (stats) stats.textContent = 'Pairs: 0 / 6 • Moves: 0';
            if (status) status.classList.add('hidden');

            const grid = document.getElementById('rs-mem-grid');
            if (!grid) return;

            grid.innerHTML = rsMemCards.map((icon, idx) => `
                <button type="button" id="rs-mem-${idx}" onclick="rsFlipCard(${idx})"
                    class="rs-card-perspective h-24 sm:h-28 w-full focus:outline-none group">
                    <div class="rs-card-inner">
                        <div class="rs-card-face rs-holo-card rounded-2xl border-2 border-fuchsia-300/50 flex flex-col items-center justify-center text-white shadow-md group-hover:-translate-y-0.5 transition">
                            <span class="text-xl drop-shadow">✦</span>
                            <span class="text-[9px] font-extrabold tracking-widest uppercase text-fuchsia-200/90 mt-1">Aura</span>
                        </div>
                        <div id="rs-mem-face-${idx}" class="rs-card-face rs-card-back rounded-2xl bg-gradient-to-br from-white to-indigo-50 border-2 border-indigo-200 flex items-center justify-center text-3xl sm:text-4xl shadow-md">
                            ${icon}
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
                if (rsMemCards[first] === rsMemCards[second]) {
                    rsMemMatched++;
                    [first, second].forEach((mIdx) => {
                        const face = document.getElementById('rs-mem-face-' + mIdx);
                        if (face) {
                            face.className =
                                'rs-card-face rs-card-back rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-cyan-50 border-2 border-emerald-400 flex items-center justify-center text-3xl sm:text-4xl shadow-lg shadow-emerald-400/20';
                        }
                    });
                    rsMemOpen = [];
                    rsPlaySoftNote(659.25, 0.22, 0.065);
                    if (rsMemMatched === 6) {
                        rsAddBreak();
                        setTimeout(rsPlayVictoryChord, 120);
                        const status = document.getElementById('rs-mem-status');
                        if (status) {
                            status.textContent =
                                `🌸 All 6 starlight pairs matched in ${rsMemMoves} moves! Mind refreshed.`;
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
        // TAB 4: LO-FI CALM MIXER (WITH BROWN / PINK / GREEN NOISE)
        // ============================================================
        let rsSelectedNoiseColor = 'brown';

        const rsNoiseProfiles = {
            brown: {
                desc: 'Deep cozy brown rumble for focus',
                iconBg: 'from-amber-400 to-rose-500 shadow-amber-400/25',
                border: 'border-amber-400 bg-gradient-to-br from-amber-50/90 to-white shadow-md shadow-amber-400/15'
            },
            pink: {
                desc: 'Balanced soft waterfall pink noise',
                iconBg: 'from-pink-400 to-fuchsia-500 shadow-pink-400/25',
                border: 'border-pink-400 bg-gradient-to-br from-pink-50/90 to-white shadow-md shadow-pink-400/15'
            },
            green: {
                desc: '500Hz nature breeze — blocks office chatter',
                iconBg: 'from-emerald-400 to-teal-500 shadow-emerald-400/25',
                border: 'border-emerald-400 bg-gradient-to-br from-emerald-50/90 to-white shadow-md shadow-emerald-400/15'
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
            brown: rsNoiseProfiles.brown.border,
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

        window.rsChangeNoiseColor = function(color) {
            rsSelectedNoiseColor = color;
            const profile = rsNoiseProfiles[color] || rsNoiseProfiles.brown;
            rsActiveCardBorders.brown = profile.border;

            const descEl = document.getElementById('rs-noise-desc');
            const iconEl = document.getElementById('rs-noise-icon');
            if (descEl) descEl.textContent = profile.desc;
            if (iconEl) {
                iconEl.className =
                    `w-11 h-11 rounded-2xl bg-gradient-to-br ${profile.iconBg} text-white flex items-center justify-center text-xl shadow-md shrink-0`;
            }

            // Seamlessly swap live audio if currently playing
            if (rsAmbient.brown.active) {
                rsToggleAmbient('brown');
                rsToggleAmbient('brown');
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
                        // Pink Noise (-3dB/octave balanced waterfall)
                        src.buffer = rsCreatePinkBuffer(ctx, 4);
                        const lp = ctx.createBiquadFilter();
                        lp.type = 'lowpass';
                        lp.frequency.value = 2600;
                        src.connect(lp);
                        lp.connect(masterGain);
                        masterGain.connect(ctx.destination);
                    } else if (rsSelectedNoiseColor === 'green') {
                        // Green Noise (Bandpass centered around 500 Hz, Q = 1.0)
                        src.buffer = rsCreateWhiteBuffer(ctx, 4);
                        const bp = ctx.createBiquadFilter();
                        bp.type = 'bandpass';
                        bp.frequency.value = 500;
                        bp.Q.value = 1.0;
                        src.connect(bp);
                        bp.connect(masterGain);
                        masterGain.connect(ctx.destination);
                    } else {
                        // Brown Noise (Deep cozy low-pass rumble)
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
            ['#f472b6', '#fbcfe8', '#c084fc', '#ffffff'], // Sakura Neon
            ['#38bdf8', '#67e8f9', '#818cf8', '#ffffff'], // Cyber Cyan
            ['#fde047', '#fb923c', '#f472b6', '#ffffff'], // Festival Gold
            ['#34d399', '#67e8f9', '#a78bfa', '#ffffff']  // Aurora Mint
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

        // Ground height adapts subtly to each theme so pixel employees stay planted cleanly
        function rsGetHillY(x) {
            const mode = rsGetHanabiMode();
            const t = x / Math.max(1, rsHanabiW);
            if (mode === 'star') {
                return rsHanabiH - 22 - Math.sin(t * Math.PI) * 4;
            }
            if (mode === 'hanabi') {
                return rsHanabiH - 26;
            }
            if (mode === 'sakura') {
                return rsHanabiH - 26 - Math.sin(t * Math.PI) * 10;
            }
            return rsHanabiH - 28 - Math.sin(t * Math.PI * 1.5 + 0.35) * 12 - Math.cos(t * Math.PI * 3.0) * 4;
        }

        function rsInitHanabiCrowd() {
            // Pixel grass tufts scattered along the ridge
            rsHanabiGrass = [];
            for (let gx = 4; gx < rsHanabiW - 4; gx += 7) {
                rsHanabiGrass.push({
                    x: gx + (Math.random() * 3 - 1.5),
                    h: 3 + Math.floor(Math.random() * 4),
                    phase: Math.random() * Math.PI * 2,
                    lean: (Math.random() - 0.5) * 1.4
                });
            }

            // 6 pixel-art employees (men & women) watching from the foreground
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
                    // Starbursts: Crisp anime crystal sparkle zip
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
                    // Sakura Rings: Soft airy spring-breeze flute sweep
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
                    // Rainbow Mix: Playful dual-tone fifth-interval prism swoop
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
                    // Classic Hanabi: Traditional whistling rocket + hiss tail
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
                    // 1. Airy comet shimmer puff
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

                    // 2. High crystalline anime starlight twinkle cascade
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
                    // 1. Soft velvety petal bloom whoosh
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

                    // 2. Serene Japanese Hirajoshi wind-chime chord bloom
                    const sakuraChord = [523.25, 622.25, 783.99, 1046.50]; // C5, Eb5, G5, C6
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
                    // 1. Crisp festive pop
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

                    // 2. Vibrant ascending rainbow pentatonic prism glissando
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
                    // Classic Hanabi: Deep festival taiko bass thump + warm boom + crackle tail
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

                    // Sizzling crackle embers popping after the main boom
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
                // Slight staggered delay so everyone reacts naturally instead of identically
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

            // Crowd subtly turns toward the rising rocket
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

        // Draw crisp pixel-art employee (men & women) with body bob, sway & hands-in-air cheering
        function rsDrawPixelEmployee(ctx, emp, frame) {
            const p = 2; // 2x2 pixel block size for crisp retro anime look
            const baseX = Math.round(emp.ratio * rsHanabiW);
            const groundY = Math.round(rsGetHillY(baseX)) + 2;

            // Update cheer & firework rim-light timers
            if (emp.cheerDelay > 0) {
                emp.cheerDelay--;
            } else if (emp.cheer > 0) {
                emp.cheer--;
            }
            if (emp.glowAlpha > 0) {
                emp.glowAlpha = Math.max(0, emp.glowAlpha - 0.014);
            }

            const isCheering = emp.cheer > 0 && emp.cheerDelay === 0;
            const watchingRocket = rsHanabiRockets.length > 0;

            // Organic body movement: gentle idle breathing/sway, excited hops when cheering
            const swayX = Math.round(Math.sin(frame * emp.swaySpeed + emp.phase) * (isCheering ? 1.2 : 0.6));
            const idleBob = Math.sin(frame * emp.swaySpeed * 2 + emp.phase) > 0.65 ? 1 : 0;
            const hopY = isCheering ?
                Math.round(Math.abs(Math.sin(frame * 0.26 + emp.phase)) * 5) :
                idleBob;

            // Anchor top-left of the 9x13 pixel sprite (feet planted at groundY - hopY)
            const ox = Math.round(baseX - 4 * p + swayX);
            const oy = Math.round(groundY - 13 * p - hopY);

            const px = (col, row, w = 1, h = 1, color = '#060816') => {
                ctx.fillStyle = color;
                ctx.fillRect(ox + col * p, oy + row * p, w * p, h * p);
            };

            const body = '#060816';
            const rim = 'rgba(196, 181, 253, 0.35)'; // soft moonlight edge

            // ---- 1. HEAD & HAIR SILHOUETTES ----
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

            // ---- 2. TORSO & OFFICE OUTFIT ----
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

            // ---- 3. ARMS & HANDS-IN-THE-AIR CHEERING ----
            if (isCheering) {
                const wave = Math.sin(frame * 0.4 + emp.phase) > 0 ? 1 : 0;

                // Left arm up
                px(2, 5, 1, 1, body);
                px(1, 3 + wave, 1, 2, body);
                px(wave ? 0 : 1, 1 + wave, 1, 2, body);

                // Right arm up
                px(6, 5, 1, 1, body);
                px(7, 3 + (1 - wave), 1, 2, body);
                px(wave ? 7 : 8, 1 + (1 - wave), 1, 2, body);

                // Tiny glowing anime festival spark / glowstick tip in raised hand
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

            // ---- 4. FIREWORK NEON RIM-LIGHT REFLECTION ----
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

            // Tapered tower silhouette
            ctx.beginPath();
            ctx.moveTo(x - h * 0.16, groundY + 4);
            ctx.lineTo(x - h * 0.07, topY);
            ctx.lineTo(x + h * 0.07, topY);
            ctx.lineTo(x + h * 0.16, groundY + 4);
            ctx.closePath();
            ctx.fill();

            // Tiny warm cabin window dot
            ctx.fillStyle = 'rgba(253, 224, 71, 0.55)';
            ctx.fillRect(Math.round(x - 1), Math.round(groundY - h * 0.35), 2, 3);

            // Slowly rotating 4-blade sails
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

            // 1. Minimalist Torii Gate silhouette (left-center)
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

            // 2. Two simple Matsuri Yatai (festival stalls) on right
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

            // 3. Delicate swaying festival paper lanterns (left & right corners)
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

            // 1. Calm dark ocean strip
            ctx.fillStyle = 'rgba(7, 20, 46, 0.90)';
            ctx.fillRect(0, horizonY, rsHanabiW, shoreBase - horizonY + 4);

            // Subtle moonlight & firework shimmer ripples on the water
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

            // 2. Two clean swaying palm tree silhouettes framing left & right edges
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
                    ctx.quadraticCurveTo(topX + Math.cos(a) * (len * 0.55), topY + Math.sin(a) * (len * 0.45) - 4,
                        ex, ey);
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

            // 1. Minimalist 3-tier Japanese Castle silhouette in the center distance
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

            // Tiny warm lantern windows on castle
            ctx.fillStyle = 'rgba(253, 230, 138, 0.45)';
            ctx.fillRect(centerX - 3, castleGroundY - 29, 2, 2);
            ctx.fillRect(centerX + 2, castleGroundY - 29, 2, 2);
            ctx.fillRect(centerX - 1, castleGroundY - 38, 2, 2);

            // 2. Two framing Sakura Tree silhouettes (far left & far right)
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

            // 3. Subtle slow-drifting sakura petals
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

            // 1. Background theme silhouette (behind ground & employees)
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

            // 2. Foreground ground / shore silhouette
            ctx.fillStyle = '#060816';
            ctx.beginPath();
            ctx.moveTo(0, rsHanabiH);
            for (let x = 0; x <= rsHanabiW; x += 6) {
                ctx.lineTo(x, Math.round(rsGetHillY(x)));
            }
            ctx.lineTo(rsHanabiW, rsHanabiH);
            ctx.closePath();
            ctx.fill();

            // 3. Swaying pixel grass blades (on grass plains & sakura park hill)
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

            // 4. Pixel employees watching & cheering in the foreground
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

            // Transparent trail fade so each theme's twilight sky gradient shines through
            ctx.globalCompositeOperation = 'destination-out';
            ctx.fillStyle = 'rgba(0, 0, 0, 0.24)';
            ctx.fillRect(0, 0, rsHanabiW, rsHanabiH);
            ctx.globalCompositeOperation = 'source-over';

            // Twinkling stars
            for (let i = 0; i < rsHanabiStars.length; i++) {
                const st = rsHanabiStars[i];
                ctx.globalAlpha = 0.25 + 0.65 * Math.abs(Math.sin(rsHanabiFrame * st.speed + st.phase));
                ctx.fillStyle = '#e0e7ff';
                ctx.beginPath();
                ctx.arc(st.x, st.y, st.r, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.globalAlpha = 1;

            // Update & draw ascending rockets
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

            // Update & draw exploding sparks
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
            rsLaunchRocketAt(rsHanabiW * (0.2 + Math.random() * 0.6), rsHanabiH * (0.18 + Math.random() * 0.32));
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

        // Bind pointer click/tap & theme dropdown on Hanabi canvas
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
        rsResetBubbles();
        rsStartMemory();
    })();
</script>