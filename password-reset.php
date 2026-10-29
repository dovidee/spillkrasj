<?php
// Samme melding uansett om e-posten finnes, mot user enumeration.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Tilbakestill passord | SpillKrasj';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;
$epost = '';

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = mb_trim(hentTekst($_POST, 'epost'));

    if (!erGyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }

    if (empty($feil) && $bruker->harEpost($epost)) {
        $lenke = $bruker->lagLenke();
        // Havner i C:\xampp\apache\logs\error.log i stedet for e-post.
        error_log('[TEST-E-POST] Til: ' . $epost . ' | ' . $lenke);
    }

    // Samme svar uansett, så svaret ikke avslører om e-posten finnes.
    if (empty($feil)) {
        $statusmelding = lagStatusmelding(
            'Sjekk e-posten din',
            'Hvis e-posten finnes, får du en lenke for å tilbakestille '
                . 'passordet.',
            'info'
        );
        $epost = '';
    }
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/password-reset.inc.php';
require __DIR__ . '/views/footer.inc.php';
