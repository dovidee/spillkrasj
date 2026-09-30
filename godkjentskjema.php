<?php
// Tar imot skjemaet fra Kontakt oss, sjekker det og husker henvendelsen i økten til vi har en database (sprint 4).
// Bare PHP her. HTML-en ligger i visning/sider/godkjentskjema.php.
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Takk | SpillKrasj';
$aktivSide = 'kontakt';

// Siden skal bare nås ved å sende inn skjemaet på kontaktoss.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kontaktoss.php');
    exit;
}

$epost = trim(tekst($_POST, 'epost'));
$emne = trim(tekst($_POST, 'emne'));
$melding = trim(tekst($_POST, 'melding'));

// Send brukeren tilbake til skjemaet hvis noe mangler eller er for langt.
if (!gyldigEpost($epost)
    || $emne === '' || mb_strlen($emne) > EMNE_MAKS
    || $melding === '' || mb_strlen($melding) > MELDING_MAKS) {
    header('Location: kontaktoss.php?feil=1');
    exit;
}

// Henvendelsen havner i innboksen til admin og support.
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
