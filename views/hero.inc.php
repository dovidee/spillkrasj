<?php
$heroDesign = [
    "r6" => [
        "status" => "Under analyse",
        "farge" => "yellow",
        "bilde" => "covers/r6s.webp",
        "modell" => "models/rainbow_six_siege_drone/scene.glb",
    ],
    "rl" => [
        "status" => "Ny",
        "farge" => "rose",
        "bilde" => "covers/runelite.jpg",
        "modell" => "models/runescape_wizardhat/scene.glb",
    ],
    "dbd" => [
        "status" => "Kjent feil",
        "farge" => "orange",
        "bilde" => "covers/dbd.webp",
        "modell" => "models/dead_by_daylight_legion/scene.glb",
    ],
];

$heroData = [];

foreach ($heroGames as $game) {
    $design = $heroDesign[$game["alias"]] ?? [];
    $heroData[] = [
        "id" => $game["alias"],
        "navn" => $game["spillnavn"],
        "rapporter" => (int) $game["rapporter"],
        "spillere" => $game["spillere"],
        "kode" => $game["feilkode"] ?? "0x00000000",
        "feil" => $game["beskrivelse"] ?? "Ingen feilkode ennå",
        "status" => $design["status"] ?? "Ny",
        "farge" => $design["farge"] ?? "orange",
        "bilde" => $design["bilde"] ?? "",
        "modell" => $design["modell"] ?? "",
    ];
}

$firstGame = $heroData[0];
?>
<link rel="stylesheet" href="frontend/css/hero.css">
<section class="skh" id="skh" aria-label="Trender nå på SpillKrasj" data-assets="frontend/">
  <canvas class="skh-gl" id="skh-gl" aria-hidden="true"></canvas>
  <div class="skh-tear" aria-hidden="true"></div>
  <div class="skh-shade" aria-hidden="true"></div>


  <div class="skh-inner">
    <div class="skh-content">
      <h2 class="skh-heading">Hva krasjer <span>denne uka?</span></h2>

      <article class="skh-card" id="skh-card" aria-live="polite">
        <div class="skh-card-top">
          <span class="skh-rank" id="skh-rank">Trender #1 av 3</span>
          <span class="skh-status" id="skh-status"><?= escapeHtml($firstGame["status"]) ?></span>
        </div>
        <h3 class="skh-game" id="skh-game"><?= escapeHtml($firstGame["navn"]) ?></h3>
        <p class="skh-meta" id="skh-players"></p>
        <p class="skh-meta" id="skh-meta"><strong><?= $firstGame["rapporter"] ?></strong> krasj-rapporter siste 7 dager</p>
        <p class="skh-code"><code id="skh-code"><?= escapeHtml($firstGame["kode"]) ?></code><span id="skh-err"><?= escapeHtml($firstGame["feil"]) ?></span></p>
        <div class="skh-actions">
          <button type="button" class="skh-btn skh-btn-main" id="skh-report">Rapporter krasj</button>
          <button type="button" class="skh-btn skh-btn-ghost" id="skh-cases">Se saker</button>
        </div>
      </article>

      <div class="skh-dots" id="skh-dots" role="tablist" aria-label="Velg spill"></div>
    </div>
  </div>

  <div class="skh-hudbar">
    <p class="skh-hint" aria-hidden="true">@SFDVRC, @Mahli, @Halsely_</p>
    <p class="skh-hud" id="skh-hud" aria-live="off">STATUS <b>0x00000000</b> · RUNNING</p>
  </div>
</section>

<script type="application/json" id="skh-data">
<?= json_encode($heroData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?>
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
<script src="frontend/js/hero.js" defer></script>
