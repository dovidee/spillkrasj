<?php
// Tar imot skjemaet fra Kontakt oss, sjekker det og lagrer henvendelsen.
// Bare PHP her. HTML-en ligger i views/sider/godkjentskjema.php.
require_once __DIR__ . '/src/oppsett.php';
require_once __DIR__ . '/src/henvendelser.php';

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
// Er filen opptatt av en annen innsending for lenge (se src/lagring.php), får brukeren prøve igjen.
if (!lagreHenvendelse($epost, $emne, $melding)) {
    header('Location: kontaktoss.php?feil=opptatt');
    exit;
}

$tilbake = $loggetinn ? 'index.php' : 'login.php';
$toast = toast('Melding sendt', 'Vi har mottatt henvendelsen din.');

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/godkjentskjema.php';
require __DIR__ . '/views/layout/footer.php';
