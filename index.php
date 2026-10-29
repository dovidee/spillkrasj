<?php
// Sidekontroller: henter dataene og tar med malen fra views/ til slutt.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visToppbilde = true;

// --------------------------------- SIDEDATA ----------------------------------
$sisteSaker = array_slice($sakKilde->hentSaker(), 0, 2);
$spill = $spillKatalog->hentSpill($bruker->spillIder);

$antallUleste = $sakKilde->tellUleste();
// ['Rainbow Six Siege', ...] blir 'Rainbow Six Siege, RuneLite'
$spillNavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($testBrukere);

// ---------------------------------- VISNING ----------------------------------
// header() (videresending) må kjøres før HTML sendes, derfor kommer
// visningen sist.
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/index.inc.php';
require __DIR__ . '/views/footer.inc.php';
