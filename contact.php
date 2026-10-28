<?php
/**
 * Kontaktskjemaet. Henvendelsen lagres i $_SESSION.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
// Åpen side, så login-guard.inc.php lastes ikke.
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Kontakt oss | SpillKrasj';
$aktivSide = 'kontakt';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;
$epost = $innlogging->loggetInn ? $bruker->epost : '';
$emne = '';
$melding = '';

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$innlogging->loggetInn) {
        $epost = mb_trim(hentTekst($_POST, 'epost'));
    }
    $emne = mb_trim(hentTekst($_POST, 'emne'));
    $melding = mb_trim(hentTekst($_POST, 'melding'));

    if (!erGyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    if ($emne === '' || mb_strlen($emne) > EMNE_MAKS) {
        $feil[] = 'Emnet må være mellom 1 og ' . EMNE_MAKS . ' tegn.';
    }
    if ($melding === '' || mb_strlen($melding) > MELDING_MAKS) {
        $feil[] = 'Meldingen må være mellom 1 og ' . MELDING_MAKS . ' tegn.';
    }

    if (empty($feil)) {
        $_SESSION['henvendelser'][] = [
            'fra'       => $epost,
            'emne'      => $emne,
            'melding'   => $melding,
            'opprettet' => date('Y-m-d H:i'),
        ];
        $_SESSION['sisteHenvendelse'] = $emne;
        header('Location: confirmation.php');
        exit;
    }
    $statusmelding = lagStatusmelding('Ikke sendt', $feil[0], 'feil');
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/contact.inc.php';
require __DIR__ . '/views/footer.inc.php';
