<?php
/**
 * Valg av favorittspill. Bare utgitte spill kan velges.
 *
 * @since 2.0.0
 */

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
    $valgte = $spillKatalog->filtrerGyldigeSpillIder($innsendt);

    // Går gjennom katalogen, så hvert spill gir høyst en feilmelding.
    foreach ($spillKatalog->spill as $spillId => $spill) {
        if (
            in_array($spillId, $innsendt, true)
            && !$spillKatalog->erValgbartSpill($spillId)
        ) {
            $feil[] = $spill['tittel'] . ' er ikke utgitt ennå og kan ikke '
                . 'velges.';
        }
    }
    if (empty($valgte)) {
        $feil[] = 'Velg minst ett spill.';
    }

    if (empty($feil)) {
        $bruker->spillIder = $valgte;
        $brukerKilde->lagreBruker($bruker);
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
