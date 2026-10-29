<?php
// Innlogging med samme feilmelding for ukjent e-post og feil passord.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Logg inn | SpillKrasj';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;
$epost = '';

if (isset($_GET['loggetut'])) {
    $statusmelding = lagStatusmelding(
        'Logget ut',
        'Du har blitt logget ut av systemet.',
        'info'
    );
}

// Mer info i new-password.php
if (hentTekst($_GET, 'passord') === 'endret') {
    $statusmelding = lagStatusmelding(
        'Passord endret',
        'Logg inn med det nye passordet ditt.'
    );
}

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = mb_trim(hentTekst($_POST, 'epost'));
    $passord = hentTekst($_POST, 'passord');

    if (!erGyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    if ($passord === '') {
        $feil[] = 'Skriv inn passordet ditt.';
    }

    if (empty($feil)) {
        // erRiktigPassord() kjøres alltid, også når e-posten er feil, så
        // svartiden ikke avslører om e-posten finnes.
        $epostStemmer = $bruker->harEpost($epost);
        $passordStemmer = $bruker->erRiktigPassord($passord);
        if ($epostStemmer && $passordStemmer) {
            // Ny sesjons-ID mot sesjonsfiksering, så en plantet ID blir
            // verdiløs.
            session_regenerate_id(true);
            $_SESSION['loggetInn'] = true;
            header('Location: index.php');
            exit;
        }

        $feil[] = 'Feil e-post eller passord.';
    }
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/login.inc.php';
require __DIR__ . '/views/footer.inc.php';
