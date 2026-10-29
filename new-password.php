<?php
// Lenken må ha riktig e-post, ikke ha utløpt og ha gyldig HMAC.
// Andre sesjoner logges ikke ut når passordet endres.

// ---------------------------------- OPPSETT ----------------------------------
// Må lastes først, fordi den starter sesjonen.
require_once __DIR__ . '/includes/setup.inc.php';
// Lenken har e-post, utløpstid og HMAC i URL-en. no-referrer hindrer at
// den sendes videre til andre sider i Referer-feltet i HTTP-hodet.
header('Referrer-Policy: no-referrer');

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Nytt passord | SpillKrasj';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;

// -------------------------------- LENKESJEKK ---------------------------------
// hentTekst() gir tom streng hvis noe mangler, og (int) gjør da
// utløpstiden om til 0, så lenken regnes som utløpt.
$epost = hentTekst($_GET, 'epost');
$utloper = (int) hentTekst($_GET, 'utloper');
$hmac = hentTekst($_GET, 'hmac');

// Hashverdien til gjeldende passord er med i HMAC-en, så lenken slutter
// å virke etter at passordet er endret en gang.
$gyldigLenke = $bruker->erGyldigLenke($epost, $utloper, $hmac);

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($gyldigLenke && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $passord = hentTekst($_POST, 'passord');
    $bekreftPassord = hentTekst($_POST, 'bekreftpassord');

    $feil = finnPassordFeil($passord, $bekreftPassord, $epost);

    if (empty($feil)) {
        $bruker->byttPassord($passord);
        $bruker->lagre();
        header('Location: login.php?passord=endret');
        exit;
    }
    $statusmelding = lagStatusmelding(
        'Ikke lagret',
        'Se feilmeldingen over skjemaet.',
        'feil'
    );
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/new-password.inc.php';
require __DIR__ . '/views/footer.inc.php';
