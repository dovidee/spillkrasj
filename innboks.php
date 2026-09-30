<?php
// Innboks: henvendelser fra Kontakt oss (bare admin og support) og faste meldinger.
// Bare PHP her. HTML-en ligger i visning/sider/innboks.php.
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';
require __DIR__ . '/includes/data/innboks-data.php';

$sidetittel = 'Innboks | SpillKrasj';
$aktivSide = 'innboks';

// Bare admin og support skal se henvendelsene fra Kontakt oss. Nyeste først.
$seHenvendelser = in_array($bruker['rolle'], ['admin', 'support'], true);
$henvendelser = [];
if ($seHenvendelser && isset($_SESSION['henvendelser'])) {
    $henvendelser = array_reverse($_SESSION['henvendelser']);
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/innboks.php';
require __DIR__ . '/visning/footer.php';
