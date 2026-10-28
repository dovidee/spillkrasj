<?php
/**
 * Hovedsiden etter innlogging.
 *
 * Separasjon av ansvar, hver side i roten er en sidekontroller som tar imot
 * forespørselen, sjekker skjemaet og bestemmer hva som skal vises.
 * Malene ligger i /views/*.inc.php, mens denne filen er sidekontrolleren.
 *
 * Apache åpner filen som står i DirectoryIndex (httpd.conf) når man går til
 * mappen. Denne filen har ansvar for:
 * 1. Oppsett (setup.inc.php) og autorisering (login-guard.inc.php)
 * 2. Sideinnstillinger (header.inc.php)
 * 3. Sidedata (opprettet dato, slår sammen spillnavn)
 * 4. Visning (sandwich: topp, innhold, bunn)
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visToppbilde = true;

// --------------------------------- SIDEDATA ----------------------------------
$saker = $sakKilde->saker;
$sisteSaker = array_slice($saker, 0, 2);
$spill = $spillKatalog->hentSpill($bruker->spillIder);

$antallUleste = $sakKilde->antallUleste;
// ['Rainbow Six Siege', ...] blir 'Rainbow Six Siege, RuneLite'
$spillNavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($brukerKilde->brukere);

// ---------------------------------- VISNING ----------------------------------
// header() (videresending) må kjøres før HTML sendes, derfor kommer
// visningen sist.
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/index.inc.php';
require __DIR__ . '/views/footer.inc.php';
