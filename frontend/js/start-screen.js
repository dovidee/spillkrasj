// The start screen. The server has already done the work, and the hidden
// lines in the log say what happened. This script shows them while the bar
// and the mascot move, and goes on to the next page.
(function () {
  'use strict';

  const progressBarFill = document.getElementById('progress-bar-fill');
  const progressTrack = document.getElementById('progress-track');
  const mascotRider = document.getElementById('mascot-rider');
  const percentageCounter = document.getElementById('percentage-counter');
  const percentageText = document.getElementById('percentage-text');
  const statusText = document.getElementById('status-text');
  const loadingStepLabel = document.getElementById('loading-step-label');
  const terminalLog = document.getElementById('terminal-log');
  const mascotState = document.getElementById('mascot-state');
  const metricDot = document.getElementById('metric-dot');
  const bgGlow = document.getElementById('bg-glow');
  const actionArea = document.getElementById('action-area');
  const mascotMouth = document.getElementById('mascot-mouth');
  const speechBubble = document.getElementById('speech-bubble');

  // One line per step, written by views/start-screen.inc.php.
  const lines = terminalLog.querySelectorAll('div');

  function logLine(line) {
    line.hidden = false;
    terminalLog.scrollTop = terminalLog.scrollHeight;
  }

  // Everything went well. The bar runs to 100 and the page moves on.
  function showLoading() {
    const stepSize = 100 / lines.length;
    let currentProg = 0;
    let shown = 0;

    const animationInterval = setInterval(function () {
      currentProg += 2;
      if (currentProg > 100) currentProg = 100;

      // Directly apply width and position synchronously without CSS
      // transition delay, so the mascot stays on the end of the bar.
      progressBarFill.style.width = currentProg + '%';
      mascotRider.style.left = currentProg + '%';
      percentageCounter.textContent = currentProg;

      // A step is shown when the bar has passed its share.
      while (shown < lines.length && currentProg >= Math.floor((shown + 1) * stepSize)) {
        loadingStepLabel.textContent = lines[shown].dataset.text;
        logLine(lines[shown]);
        shown += 1;
      }

      if (currentProg === 100) {
        clearInterval(animationInterval);
        statusText.textContent = 'Alt klart! Omdirigerer...';
        loadingStepLabel.textContent = 'Ferdig.';
        mascotState.textContent = 'Ferdig!';
        setTimeout(function () { location.href = document.body.dataset.next; }, 1000);
      }
    }, 40);
  }

  // A step failed. The bar stops, everything turns red, the mascot frowns
  // and the retry button is shown.
  function showError() {
    let errorMsg = '';

    lines.forEach(function (line) {
      if (line.dataset.ok === '0') {
        errorMsg = line.dataset.text;
        line.className = 'text-red-400 font-bold mt-1 bg-red-950/40 p-1 rounded border border-red-500/30';
      }
      logLine(line);
    });

    actionArea.classList.remove('hidden');

    progressBarFill.style.width = '45%';
    mascotRider.style.left = '45%';
    percentageCounter.textContent = '45';

    progressBarFill.className = 'h-full rounded-full barbershop-stripe-error transition-none relative';
    progressTrack.className = 'w-full h-5 bg-slate-950/90 rounded-full overflow-hidden p-1 border border-red-500/50 cyber-glow-error relative transition-all duration-300';
    percentageText.className = 'text-red-400 font-bold text-sm tracking-wider transition-colors duration-300';
    metricDot.className = 'inline-block w-2 h-2 rounded-full bg-red-500 transition-colors duration-300';
    bgGlow.className = 'absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-gradient-to-r from-red-600/15 via-rose-500/15 to-red-900/10 rounded-full blur-[120px] pointer-events-none transition-all duration-500';

    // Only the first sentence fits under the title, the whole text is in
    // the log.
    let firstSentence = errorMsg.split('. ')[0];
    if (!firstSentence.endsWith('.')) firstSentence += '.';
    statusText.textContent = 'Kritisk feil: ' + firstSentence;
    loadingStepLabel.textContent = 'Installasjon avbrutt.';

    mascotMouth.setAttribute('d', 'M 36 64 Q 50 44 64 64');
    document.getElementById('mascot-svg').classList.add('mascot-heat');
    speechBubble.className = 'absolute -top-7 whitespace-nowrap bg-red-950/90 border border-red-500/60 px-2 py-0.5 rounded text-[10px] font-mono-custom text-red-300 shadow-lg';
    mascotState.textContent = 'KRASJ!';
  }

  if (document.body.dataset.failed === '1') {
    showError();
  } else {
    showLoading();
  }
})();
