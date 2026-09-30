<?php
// Logoen i menylinjen (Big K / Kafka). Oppførselen ligger i assets/js/navbar-logo.js,
// stilen i assets/css/navbar-logo.css. Tas med fra views/layout/header.php.

// Hvorfor htmlspecialchars() her, når $heroAssets bare er en fast sti vi selv har skrevet i src/config.php?
// Den er ikke her på grunn av brukerinput i dag, men som sikkerhet hvis brukerinput en dag havner der,
// f.eks. hvis stien flyttes til en innstilling eller en database. Stien skrives rett inn i href="" og src=""
// under. Uten escaping kunne en " i stien avslutte attributtet og slippe inn egen HTML eller JavaScript (XSS).
// Linjen koster ingenting og skal derfor bli stående.
// ?? '/ticketsystem/assets/' er reserven hvis $heroAssets ikke er satt, f.eks. hvis filen brukes alene.
$assets = htmlspecialchars($heroAssets ?? '/ticketsystem/assets/', ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="<?= $assets ?>css/navbar-logo.css">
<a href="index.php" class="skh-logo" id="skh-logo" data-assets="<?= $assets ?>" data-logo="k" aria-label="SpillKrasj, til hovedsiden">
  <span class="skh-ghost skh-ghost-a" aria-hidden="true"></span>
  <span class="skh-ghost skh-ghost-b" aria-hidden="true"></span>
  <img class="skh-logo-ok" src="<?= $assets ?>spillkrasj-logo.webp" alt="SpillKrasj" draggable="false">
  <img class="skh-logo-krasj" src="<?= $assets ?>spillkrasj-logo-krasj.webp" alt="" aria-hidden="true" draggable="false">
  <span class="skh-slice skh-slice-1" aria-hidden="true"></span>
  <span class="skh-slice skh-slice-2" aria-hidden="true"></span>
  <span class="skh-slice skh-slice-3" aria-hidden="true"></span>
</a>
<script src="<?= $assets ?>js/navbar-logo.js"></script>
