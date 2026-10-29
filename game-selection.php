<?php
// Brukeren velger favorittspill, og ID-er utenfor katalogen hoppes over.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Velg spill | SpillKrasj';
$aktivSide = 'profil';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;
$valgte = $bruker->spillIder;

$kanAvbryte = !empty($valgte);

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $innsendt = is_array($_POST['spill'] ?? null) ? $_POST['spill'] : [];
    // $innsendt kommer rett fra $_POST, så de kan være hva som helst.
    $valgte = [];
    foreach ($innsendt as $spillId) {
        if (
            $spillKatalog->erValgbartSpill($spillId)
            && !in_array($spillId, $valgte, true)
        ) {
            $valgte[] = $spillId;
        }
    }

    if (empty($valgte)) {
        $feil[] = 'Velg minst ett spill.';
    }

    if (empty($feil)) {
        $bruker->spillIder = $valgte;
        $bruker->lagre();
        header('Location: profile.php?spill=lagret');
        exit;
    }
    $statusmelding = lagStatusmelding(
        'Ikke lagret',
        'Se feilmeldingen over spillene.',
        'feil'
    );
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/game-selection.inc.php';
require __DIR__ . '/views/footer.inc.php';
