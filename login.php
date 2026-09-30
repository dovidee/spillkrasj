<?php
// Innlogging. Bare PHP her. HTML-en ligger i views/sider/login.php.
require_once __DIR__ . '/src/oppsett.php';

$sidetittel = 'Login | SpillKrasj';

$feil = [];
$toast = null;
$epost = '';

if (isset($_GET['loggetut'])) {
    $toast = toast('Logget ut', 'Du har blitt logget ut av systemet.', 'info');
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
        if ($epost === $bruker['epost'] && riktigPassord($passord)) {
            loggInn(isset($_POST['husk']));
            header('Location: index.php');
            exit;
        }

        $feil[] = 'Feil e-post eller passord.';
    }
}

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/login.php';
require __DIR__ . '/views/layout/footer.php';
