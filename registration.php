<?php
/**
 * Registreringsskjemaet.
 *
 * Kontoen lagres ikke før databasen kommer. Svaret er det samme uansett om
 * e-posten finnes, og selve meldingen skrives til error.log.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Registrer | SpillKrasj';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;
$epost = '';

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = mb_trim(hentTekst($_POST, 'epost'));
    $passord = hentTekst($_POST, 'passord');
    $bekreftPassord = hentTekst($_POST, 'bekreftpassord');
    $godtattVilkar = isset($_POST['vilkar']);

    if (!erGyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    $feil = array_merge(
        $feil,
        finnPassordFeil($passord, $bekreftPassord, $epost)
    );
    if (!$godtattVilkar) {
        $feil[] = 'Du må godta vilkårene og betingelsene.';
    }

    // "Det finnes allerede en bruker" gir informasjon til en angriper om en
    // bruker eksisterer. Ved å enumerere mulige brukere, kan de øke sjansen
    // av suksess i forsøk på å gjette passord.
    if (empty($feil)) {
        // Sendes til C:\xampp\apache\logs\error.log.
        error_log('[TEST-E-POST] Til: ' . $epost . ' | '
            . ($brukerKilde->erEpostIBruk($epost)
                ? 'Du har allerede en konto. Logg inn eller tilbakestill '
                    . 'passordet.'
                : 'Bekreft kontoen din. Kontoen lagres når databasen kommer.'));
        // Å sende lik melding hver registrering gir angriperen lite
        // informasjon.
        $statusmelding = lagStatusmelding(
            'Sjekk e-posten din',
            'Vi har sendt deg en e-post for å fullføre registreringen.',
            'info'
        );
        $epost = '';
    }
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/registration.inc.php';
require __DIR__ . '/views/footer.inc.php';
