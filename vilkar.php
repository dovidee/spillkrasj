<?php
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/data/vilkar-tekster.php';

$vis = tekst($_GET, 'vis') === 'personvern' ? 'personvern' : '';
$aktivSide = $vis === 'personvern' ? 'personvern' : 'vilkar';

$tillatteSprak = ['no', 'en'];
$sprak = tekst($_GET, 'sprak');
if (!in_array($sprak, $tillatteSprak, true)) {
    $sprak = 'no';
}

$sidetittel = $sprak === 'en' ? 'Terms of Service | SpillKrasj' : 'Vilkår for bruk | SpillKrasj';
$t = $tekster[$sprak];

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/vilkar.php';
require __DIR__ . '/visning/footer.php';
