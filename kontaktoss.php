<?php
// Utelat krev-innlogging.php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Kontakt oss | SpillKrasj';
$aktivSide = 'kontakt';

$feil = [];
$toast = null;
$epost = $loggetinn ? $bruker['epost'] : '';
$emne = '';
$melding = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$loggetinn) {
        $epost = trim(tekst($_POST, 'epost'));
    }
    $emne = trim(tekst($_POST, 'emne'));
    $melding = trim(tekst($_POST, 'melding'));

    if (!gyldigEpost($epost)) {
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
        header('Location: godkjentskjema.php');
        exit;
    }
    $toast = toast('Ikke sendt', $feil[0], 'feil');
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/kontaktoss.php';
require __DIR__ . '/visning/footer.php';
