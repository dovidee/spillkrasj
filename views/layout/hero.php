<?php
// Trender-heroen på forsiden. Tas med fra views/layout/header.php når $visHero er satt (bare index.php).
// All oppførsel ligger i assets/js/hero.js, all stil i assets/css/hero.css.

// Hvorfor htmlspecialchars() her, når $heroAssets bare er en fast sti vi selv har skrevet i src/config.php?
// Den er ikke her på grunn av brukerinput i dag, men som sikkerhet hvis brukerinput en dag havner der,
// f.eks. hvis stien flyttes til en innstilling eller en database. Stien skrives rett inn i data-assets=""
// og src="" under. Uten escaping kunne en " i stien avslutte attributtet og slippe inn egen HTML eller
// JavaScript (XSS). Linjen koster ingenting og skal derfor bli stående.
// ?? '/ticketsystem/assets/' er reserven hvis $heroAssets ikke er satt, f.eks. hvis filen brukes alene.
$assets = htmlspecialchars($heroAssets ?? '/ticketsystem/assets/', ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="<?= $assets ?>css/hero.css">
<section class="skh" id="skh" aria-label="Trender nå på SpillKrasj" data-assets="<?= $assets ?>">
  <canvas class="skh-gl" id="skh-gl" aria-hidden="true"></canvas>
  <div class="skh-tear" aria-hidden="true"></div>
  <div class="skh-shade" aria-hidden="true"></div>


  <div class="skh-inner">
    <div class="skh-content">
      <h2 class="skh-heading">Hva krasjer <span>denne uka?</span></h2>

      <article class="skh-card" id="skh-card" aria-live="polite">
        <div class="skh-card-top">
          <span class="skh-rank" id="skh-rank">Trender #1 av 4</span>
          <span class="skh-status" id="skh-status">Under analyse</span>
        </div>
        <h3 class="skh-game" id="skh-game">Rainbow Six Siege</h3>
        <p class="skh-meta" id="skh-meta"><strong>412</strong> krasj-rapporter denne uka · <em class="up">▲ 38 %</em></p>
        <p class="skh-code"><code id="skh-code">0xC0000005</code><span id="skh-err">ACCESS_VIOLATION</span></p>
        <div class="skh-actions">
          <button type="button" class="skh-btn skh-btn-main" id="skh-report">Rapporter krasj</button>
          <button type="button" class="skh-btn skh-btn-ghost" id="skh-cases">Se saker</button>
        </div>
      </article>

      <div class="skh-dots" id="skh-dots" role="tablist" aria-label="Velg spill"></div>
    </div>
  </div>

  <div class="skh-hudbar">
    <p class="skh-hint" aria-hidden="true">@SFDVRC, @Mahli, @pariuudit, @sirenheadfn</p>
    <p class="skh-hud" id="skh-hud" aria-live="off">STATUS <b>0x00000000</b> · RUNNING</p>
  </div>
</section>

<script type="application/json" id="skh-data">
[
  { "id": "r6s",  "navn": "Rainbow Six Siege",    "rapporter": 412, "endring": 38,  "kode": "0xC0000005", "feil": "ACCESS_VIOLATION",       "status": "Under analyse", "farge": "yellow",  "bilde": "covers/r6s.webp",  "modell": "models/rainbow_six_siege_drone/scene.glb" },
  { "id": "runelite", "navn": "RuneLite",     "rapporter": 98,  "endring": 54,  "kode": "0xC00000FD", "feil": "STACK_OVERFLOW",         "status": "Ny",            "farge": "rose",    "bilde": "covers/runelite.jpg", "modell": "models/runescape_wizardhat/scene.glb" },
  { "id": "gta6", "navn": "Grand Theft Auto VI",  "rapporter": 0,   "endring": 0,   "kode": "0x887A0006", "feil": "DXGI_ERROR_DEVICE_HUNG", "status": "Kommer 19.11",  "farge": "fuchsia", "bilde": "covers/gta6.webp", "modell": "models/lucia/scene.glb" },
  { "id": "dbd",  "navn": "Dead by Daylight",     "rapporter": 164, "endring": -12, "kode": "0xC0000409", "feil": "STACK_BUFFER_OVERRUN",   "status": "Kjent feil",    "farge": "orange",  "bilde": "covers/dbd.webp",  "modell": "models/dead_by_daylight_-_demogorgon/scene.glb" }
]
</script>

<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/shaders/CopyShader.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/shaders/LuminosityHighPassShader.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/shaders/GammaCorrectionShader.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/postprocessing/EffectComposer.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/postprocessing/RenderPass.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/postprocessing/ShaderPass.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/postprocessing/UnrealBloomPass.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/environments/RoomEnvironment.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/examples/js/loaders/GLTFLoader.js" defer></script>
<script src="<?= $assets ?>js/hero.js" defer></script>
