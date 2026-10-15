<?php
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Kontakt oss | SpillKrasj';
$aktivSide = 'kontakt';

$feil = [];
$toast = null;

if (tekst($_GET, 'feil') !== '') {
    $feil[] = 'Fyll ut alle feltene, bruk en gyldig e-postadresse, og hold deg innenfor makslengden.';
}
if (!empty($feil)) {
    $toast = toast('Ikke sendt', $feil[0], 'feil');
}

$epost = $loggetinn ? $bruker['epost'] : '';

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/kontaktoss.php';
require __DIR__ . '/visning/footer.php';
