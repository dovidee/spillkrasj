<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Tilbakestill passord | SpillKrasj';

$feil = [];
$toast = null;
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    } else {
        $toast = toast('Passord tilbakestilt', 'Passordet er tilbakestilt til "' . $standardPassord . '".', 'info');
        $epost = '';
    }
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/tilbakestillpassord.php';
require __DIR__ . '/visning/footer.php';
