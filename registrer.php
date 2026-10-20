<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Registrer | SpillKrasj';

$feil = [];
$toast = null;
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));
    $passord = tekst($_POST, 'passord');
    $bekreftPassord = tekst($_POST, 'bekreftpassord');
    $godtattVilkar = isset($_POST['vilkar']);

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    // NIST SP 800-63B-4: minimum 15 tegn, ingen komposisjonsregler, blokker svake passord, Unicode tillatt og ingen periodiske passordendringer.
    // Vi oppfyller ikke kravet om maksimum 100 forsøk per bruker, det trenger database først.
    if (mb_strlen($passord) < PASSORD_MIN) {
        $feil[] = 'Passordet må være minst ' . PASSORD_MIN . ' tegn.';
    } elseif (strlen($passord) > PASSORD_MAKS) {
        $feil[] = 'Passordet er for langt.';
    } elseif (svaktPassord($passord, $epost)) {
        $feil[] = 'Passordet kan ikke inneholde e-posten din eller "spillkrasj".';
    } elseif (trim($passord) === '') {
        $feil[] = 'Passord kan ikke bare være mellomrom';
    }

    if ($passord !== $bekreftPassord) {
        $feil[] = 'Passordene er ikke like.';
    }
    if (!$godtattVilkar) {
        $feil[] = 'Du må godta vilkårene og betingelsene.';
    }

    // "Det finnes allerede en bruker" gir informasjon til en angriper om en bruker eksisterer.
    // Ved å enumerere mulige brukere, kan de øke sjansen av suksess i brute force forsøk.
    if (empty($feil)) {
        // Sendes til C:\xampp\apache\logs\error.log.
        if (epostErIBruk($epost)) {
            error_log('[DUMMY E-POST] Til: ' . $epost . ' | Du har allerede en konto. Logg inn eller tilbakestill passordet.');
        } else {
            error_log('[DUMMY E-POST] Til: ' . $epost . ' | Bekreft kontoen din. Kontoen lagres når databasen kommer.');
        }
        // Å sende lik melding hver registrering gir angriperen lite informasjon.
        $toast = toast('Sjekk e-posten din', 'Vi har sendt deg en e-post for å fullføre registreringen.', 'info');
        $epost = '';
    }
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/registrer.php';
require __DIR__ . '/visning/footer.php';
