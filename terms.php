<?php
// Viser vilkårene for bruk, uten skjemabehandling.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$aktivSide = 'vilkar';
$sideTittel = 'Vilkår for bruk | SpillKrasj';

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/terms.inc.php';
require __DIR__ . '/views/footer.inc.php';
