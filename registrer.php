<?php
// Registrering. Bare PHP her. HTML-en ligger i views/sider/registrer.php.
require_once __DIR__ . '/src/oppsett.php';

$sidetittel = 'Registrer | SpillKrasj';

$feil = [];
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));
    $passord = tekst($_POST, 'passord');
    $bekreftPassord = tekst($_POST, 'bekreftpassord');
    $godtattVilkar = isset($_POST['vilkar']);

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    } elseif (epostErIBruk($epost)) {
        $feil[] = 'Det finnes allerede en konto med denne e-postadressen.';
    }
    if (strlen($passord) < 8) {
        $feil[] = 'Passordet må være minst 8 tegn.';
    } elseif (strlen($passord) > PASSORD_MAKS) {
        $feil[] = 'Passordet er for langt.';
    }
    if ($passord !== $bekreftPassord) {
        $feil[] = 'Passordene er ikke like.';
    }
    if (!$godtattVilkar) {
        $feil[] = 'Du må godta vilkårene og betingelsene.';
    }

    if (empty($feil)) {
        // Kontoen lagres ikke noe sted ennå, men vi logger inn så flyten henger sammen.
        loggInn();
        // Rett etter registrering får brukeren velge favorittspill.
        header('Location: velgspill.php');
        exit;
    }
}

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/registrer.php';
require __DIR__ . '/views/layout/footer.php';
