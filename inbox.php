<?php
/**
 * Innboksen med meldinger, og henvendelser for admin og kundestøtte.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Innboks | SpillKrasj';
$aktivSide = 'innboks';

// --------------------------------- SIDEDATA ----------------------------------
$innboks = require __DIR__ . '/includes/data/messages.inc.php';
$seHenvendelser = in_array($bruker->rolle, ['admin', 'kundestotte'], true);
$henvendelser = [];
if ($seHenvendelser && isset($_SESSION['henvendelser'])) {
    $henvendelser = array_reverse($_SESSION['henvendelser']);
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/inbox.inc.php';
require __DIR__ . '/views/footer.inc.php';
