<?php
// Nye saker lagres i $_SESSION til databasen kommer.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Saker | SpillKrasj';
$aktivSide = 'saker';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;

// ----------------------------- SKJEMABEHANDLING ------------------------------
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && hentTekst($_POST, 'handling') === 'ny'
) {
    $spillId = hentTekst($_POST, 'spill');
    $tittel = mb_trim(hentTekst($_POST, 'tittel'));
    $beskrivelse = mb_trim(hentTekst($_POST, 'beskrivelse'));

    if (!$spillKatalog->erValgbartSpill($spillId)) {
        $feil[] = 'Velg et spill fra listen.';
    }
    if ($tittel === '' || mb_strlen($tittel) > TITTEL_MAKS) {
        $feil[] = 'Tittelen må være mellom 1 og ' . TITTEL_MAKS . ' tegn.';
    }
    if ($beskrivelse === '' || mb_strlen($beskrivelse) > MELDING_MAKS) {
        $feil[] = 'Beskrivelsen må være mellom 1 og ' . MELDING_MAKS
            . ' tegn.';
    }

    if (empty($feil)) {
        $sakKilde->leggTilSak($spillId, $tittel, $beskrivelse);
        header('Location: tickets.php?spill=' . urlencode($spillId) . '&ny=lagret');
        exit;
    }

    $statusmelding = lagStatusmelding(
        'Sak ikke sendt',
        'Se feilmeldingen øverst på siden.',
        'feil'
    );
}

if (hentTekst($_GET, 'ny') === 'lagret') {
    $statusmelding = lagStatusmelding(
        'Sak opprettet!',
        'Saken er sendt til kundestøtten.'
    );
}

// --------------------------------- SIDEDATA ----------------------------------
$valgtSpillId = hentTekst($_GET, 'spill');
if ($spillKatalog->erValgbartSpill($valgtSpillId)) {
    $valgtSpill = $spillKatalog->spill[$valgtSpillId];
} else {
    $valgtSpill = null;
}
$saker = [];
foreach ($sakKilde->hentSaker() as $sak) {
    if ($sak['spill'] === $valgtSpillId) {
        $saker[] = $sak;
    }
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/tickets.inc.php';
require __DIR__ . '/views/footer.inc.php';
