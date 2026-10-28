<?php
/**
 * Sender lenken for å tilbakestille passordet.
 *
 * Gir samme melding uansett om e-posten finnes, så ingen kan finne ut
 * hvilke e-poster som er registrert. Lenken skrives til error.log i stedet
 * for å sendes på e-post.
 *
 * Begrensning: bare testbrukeren kan tilbakestille, og lenken varer bare
 * 60 sekunder mens vi tester.
 *
 * @since 2.0.0
 */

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
    } else {
        if ($bruker->harEpost($epost)) {
            $lenke = $tilbakestillingslenke->lagLenke(
                $epost,
                $bruker->passordHashverdi
            );
            // Havner i C:\xampp\apache\logs\error.log i stedet for e-post.
            error_log('[TEST-E-POST] Til: ' . $epost . ' | ' . $lenke);
        }
        // Samme svar uansett, så svaret ikke avslører om e-posten finnes.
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
