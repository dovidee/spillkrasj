<?php
// Kontakt oss. Skjemaet sendes til godkjentskjema.php, som sjekker og lagrer.
// Bare PHP her. HTML-en ligger i views/sider/kontaktoss.php.
require_once __DIR__ . '/src/oppsett.php';

$sidetittel = 'Kontakt oss | SpillKrasj';
$aktivSide = 'kontakt';

$feil = [];
$toast = null;

$grunn = tekst($_GET, 'feil');
if ($grunn === 'opptatt') {
    $feil[] = 'Serveren er opptatt akkurat nå. Prøv å sende meldingen igjen om et øyeblikk.';
} elseif ($grunn !== '') {
    $feil[] = 'Fyll ut alle feltene, bruk en gyldig e-postadresse, og hold deg innenfor makslengden.';
}
if (!empty($feil)) {
    $toast = toast('Ikke sendt', $feil[0], 'feil');
}

// Innloggede brukere slipper å skrive e-posten sin.
$epost = $loggetinn ? $bruker['epost'] : '';

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/kontaktoss.php';
require __DIR__ . '/views/layout/footer.php';
