<?php
// Innboks: henvendelser fra Kontakt oss (bare admin og support) og faste meldinger.
// Bare PHP her. HTML-en ligger i views/sider/innboks.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/krev-innlogging.php';
require_once __DIR__ . '/src/henvendelser.php';
require __DIR__ . '/src/data/innboks-data.php';

$sidetittel = 'Innboks | SpillKrasj';
$aktivSide = 'innboks';

$seHenvendelser = kanSeHenvendelser($bruker);
$henvendelser = $seHenvendelser ? hentHenvendelser() : [];

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/innboks.php';
require __DIR__ . '/views/layout/footer.php';
