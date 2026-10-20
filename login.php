<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Login | SpillKrasj';

$feil = [];
$toast = null;
$epost = '';

if (isset($_GET['loggetut'])) {
    $toast = toast('Logget ut', 'Du har blitt logget ut av systemet.', 'info');
}

// Mer info i tilbakestillpassord.php
if (tekst($_GET, 'passord') === 'endret') {
    $toast = toast('Passord endret', 'Logg inn med det nye passordet ditt.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));
    $passord = tekst($_POST, 'passord');

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    }
    if ($passord === '') {
        $feil[] = 'Skriv inn passordet ditt.';
    }


    if (empty($feil)) {
        $epostStemmer = strtolower($epost) === strtolower($bruker['epost']);
        $passordStemmer = riktigPassord($passord);
        if ($epostStemmer && $passordStemmer) {
            loggInn();
            header('Location: index.php');
            exit;
        }

        $feil[] = 'Feil e-post eller passord.';
    }
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/login.php';
require __DIR__ . '/visning/footer.php';
