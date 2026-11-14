<?php
// The start screen. A whole page of its own without the header, because
// the header needs the database. $steps comes from showStartScreen().

// One step that is not ok turns the screen into an error.
$hasFailed = false;

foreach ($steps as $step) {
    if (!$step["ok"]) {
        $hasFailed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpillKrasj | System Oppsett</title>

    <link rel="icon" href="frontend/mascot.svg" type="image/svg+xml">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="frontend/css/start-screen.css">
    <script src="frontend/js/start-screen.js" defer></script>
</head>
<body class="w-screen h-screen flex flex-col items-center justify-center relative text-white"
      data-next="home.php" data-failed="<?= $hasFailed ? "1" : "0" ?>">

    <div class="absolute inset-0 scanlines pointer-events-none opacity-40 z-50"></div>

    <div id="bg-glow" class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-gradient-to-r from-orange-600/10 via-amber-500/15 to-yellow-500/10 rounded-full blur-[120px] pointer-events-none transition-all duration-500"></div>

    <div class="z-10 w-full max-w-xl px-6 flex flex-col items-center">

        <div class="mb-6 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-orange-400 to-amber-500 text-glow">
                SPILLKRASJ
            </h1>
            <p id="status-text" class="text-xs md:text-sm text-slate-400 mt-2 font-mono-custom">Initialiserer sikkerhetstokens &amp; databasetabeller...</p>
        </div>

        <div class="w-full relative pt-10 pb-4">

            <?php // The mascot rides on the end of the bar, start-screen.js moves it. ?>
            <div id="mascot-rider" class="absolute -top-3 z-30 transition-none" style="left: 0%;">
                <div class="relative -translate-x-1/2 flex flex-col items-center mascot-float">
                    <div id="speech-bubble" class="absolute -top-7 whitespace-nowrap bg-slate-900/90 border border-orange-500/40 px-2 py-0.5 rounded text-[10px] font-mono-custom text-orange-300 shadow-lg transition-colors duration-300">
                        <span id="mascot-state">Kjører...</span>
                    </div>

                    <svg id="mascot-svg" class="w-14 h-14 drop-shadow-[0_4px_12px_rgba(255,140,0,0.6)] transition-all duration-300" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path id="mascot-rays" d="M50 5 L58 30 L85 20 L70 45 L95 60 L68 70 L75 95 L50 80 L25 95 L32 70 L5 60 L30 45 L15 20 L42 30 Z" fill="url(#orangeGrad)" stroke="#e65c00" stroke-width="2" class="transition-colors duration-300"/>
                        <circle cx="50" cy="50" r="30" fill="url(#sphereGrad)" stroke="#ffb703" stroke-width="3" id="mascot-head" class="transition-colors duration-300" />
                        <path id="mascot-mouth" d="M 38 60 Q 50 52 62 60" stroke="#451a03" stroke-width="4" stroke-linecap="round" fill="none" />
                        <g id="mascot-eyes" class="mascot-eyes">
                            <ellipse cx="38" cy="42" rx="4" ry="6" fill="#ffffff" id="left-eye" />
                            <circle cx="38" cy="42" r="2" fill="#ffb703" id="left-pupil" />
                            <path id="left-laser" d="M 34 42 L 5 35" stroke="#ffb703" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
                            <ellipse cx="62" cy="42" rx="4" ry="6" fill="#ffffff" id="right-eye" />
                            <circle cx="62" cy="42" r="2" fill="#ffb703" id="right-pupil" />
                            <path id="right-laser" d="M 66 42 L 95 35" stroke="#ffb703" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
                        </g>
                        <defs>
                            <linearGradient id="orangeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#ffb703" id="grad-stop-1" />
                                <stop offset="50%" stop-color="#ff8c00" id="grad-stop-2" />
                                <stop offset="100%" stop-color="#e65c00" id="grad-stop-3" />
                            </linearGradient>
                            <radialGradient id="sphereGrad" cx="35%" cy="35%" r="65%">
                                <stop offset="0%" stop-color="#ffea79" id="sphere-stop-1" />
                                <stop offset="50%" stop-color="#ff8c00" id="sphere-stop-2" />
                                <stop offset="100%" stop-color="#b45309" id="sphere-stop-3" />
                            </radialGradient>
                        </defs>
                    </svg>
                    <div class="w-8 h-2 bg-black/60 rounded-full blur-[2px] mt-[-4px]"></div>
                </div>
            </div>

            <div id="progress-track" class="w-full h-5 bg-slate-950/90 rounded-full overflow-hidden p-1 border border-orange-500/30 cyber-glow relative transition-all duration-300">
                <div id="progress-bar-fill" class="h-full rounded-full barbershop-stripe transition-none relative" style="width: 0%;">
                    <div id="progress-glow-dot" class="absolute right-0 top-0 bottom-0 w-3 bg-white rounded-full blur-[2px] shadow-[0_0_10px_#fff]"></div>
                </div>
            </div>

            <div class="flex justify-between items-center mt-3 text-xs font-mono-custom text-slate-400">
                <div class="flex items-center gap-2">
                    <span id="metric-dot" class="inline-block w-2 h-2 rounded-full bg-orange-500 animate-pulse transition-colors duration-300"></span>
                    <span id="loading-step-label">Laster inn moduler...</span>
                </div>
                <div id="percentage-text" class="text-amber-400 font-bold text-sm tracking-wider transition-colors duration-300">
                    <span id="percentage-counter">0</span>%
                </div>
            </div>
        </div>

        <div class="mt-4 w-full bg-slate-950/80 border border-slate-800 rounded-xl p-4 text-xs font-mono-custom text-slate-300 backdrop-blur-md shadow-2xl">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-800">
                <span class="text-orange-400 font-bold uppercase tracking-wider">Statuslogg</span>
            </div>

            <?php // The real steps from PHP. start-screen.js shows them one by one. ?>
            <div id="terminal-log" class="space-y-1 text-[11px] text-slate-300 h-20 overflow-y-auto mb-3 bg-black/40 p-2 rounded border border-slate-900">
                <?php foreach ($steps as $step): ?>
                    <div data-ok="<?= $step["ok"] ? "1" : "0" ?>" data-text="<?= escapeHtml($step["text"]) ?>" hidden>[<?= $step["ok"] ? date("H:i:s") : "FATAL" ?>] <?= escapeHtml($step["text"]) ?></div>
                <?php endforeach; ?>
            </div>

            <div id="action-area" class="hidden">
                <a href="index.php" class="block text-center w-full py-2 bg-red-600 hover:bg-red-500 text-white font-bold uppercase tracking-wider rounded border border-red-400 shadow-[0_0_15px_rgba(220,38,38,0.5)] transition-all cursor-pointer">
                    Prøv Igjen // Re-Initialize
                </a>
            </div>
        </div>

    </div>

</body>
</html>
