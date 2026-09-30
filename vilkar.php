<?php
// Vilkår for bruk på norsk og engelsk. Personvern-lenken i menyen går til #personvern her.
// Bare PHP her. Teksten ligger i src/data/vilkar-tekster.php, HTML-en i views/sider/vilkar.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/data/vilkar-tekster.php';

// Alt etter # i en lenke sendes aldri til serveren, så PHP kan ikke se "#personvern".
// Derfor har Personvern-lenken ?vis=personvern, som PHP kan lese og markere i menyen.
// #personvern er bare med for at nettleseren skal rulle ned til avsnittet.
$vis = tekst($_GET, 'vis') === 'personvern' ? 'personvern' : '';
$aktivSide = $vis === 'personvern' ? 'personvern' : 'vilkar';

$tillatteSprak = ['no', 'en'];
$sprak = tekst($_GET, 'sprak');
if (!in_array($sprak, $tillatteSprak, true)) {
    $sprak = 'no';
}

$sidetittel = $sprak === 'en' ? 'Terms of Service | SpillKrasj' : 'Vilkår for bruk | SpillKrasj';
$t = $tekster[$sprak];

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/vilkar.php';
require __DIR__ . '/views/layout/footer.php';
