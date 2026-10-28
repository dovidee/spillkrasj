<?php
/**
 * Vilkår for bruk og personvern, på norsk eller engelsk.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$vis = hentTekst($_GET, 'vis') === 'personvern' ? 'personvern' : '';
$aktivSide = $vis === 'personvern' ? 'personvern' : 'vilkar';

$tillatteSprak = ['no', 'en'];
$sprak = hentTekst($_GET, 'sprak');
$sprak = in_array($sprak, $tillatteSprak, true) ? $sprak : 'no';

$sideTittel = $sprak === 'en'
    ? 'Terms of Service | SpillKrasj'
    : 'Vilkår for bruk | SpillKrasj';

// --------------------------------- SIDEDATA ----------------------------------
$tekster = require __DIR__ . '/includes/data/terms.inc.php';
$sprakTekster = $tekster[$sprak];

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/terms.inc.php';
require __DIR__ . '/views/footer.inc.php';
