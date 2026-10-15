<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Takk | SpillKrasj';
$aktivSide = 'kontakt';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kontaktoss.php');
    exit;
}

$epost = trim(tekst($_POST, 'epost'));
$emne = trim(tekst($_POST, 'emne'));
$melding = trim(tekst($_POST, 'melding'));

if (!gyldigEpost($epost)
    || $emne === '' || mb_strlen($emne) > EMNE_MAKS
    || $melding === '' || mb_strlen($melding) > MELDING_MAKS) {
    header('Location: kontaktoss.php?feil=1');
    exit;
}

$_SESSION['henvendelser'][] = [
    'fra'       => $epost,
    'emne'      => $emne,
    'melding'   => $melding,
    'opprettet' => date('Y-m-d H:i'),
];

$tilbake = $loggetinn ? 'index.php' : 'login.php';
$toast = toast('Melding sendt', 'Vi har mottatt henvendelsen din.');

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/godkjentskjema.php';
require __DIR__ . '/visning/footer.php';
