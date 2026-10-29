<?php
// Henvendelsene fra Kontakt oss vises bare for admin og kundestøtte.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Innboks | SpillKrasj';
$aktivSide = 'innboks';

// --------------------------------- SIDEDATA ----------------------------------
$meldinger = require __DIR__ . '/includes/data/messages.inc.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && hentTekst($_POST, 'handling') === 'skjul'
) {
    $meldingId = (int) hentTekst($_POST, 'melding');
    if (in_array($meldingId, array_column($meldinger, 'id'), true)) {
        $_SESSION['meldingAktiv'][$meldingId] = false;
    }
    header('Location: inbox.php');
    exit;
}

$innboks = [];
foreach ($meldinger as $melding) {
    if ($_SESSION['meldingAktiv'][$melding['id']] ?? $melding['aktiv']) {
        $innboks[] = $melding;
    }
}
$seHenvendelser = in_array($bruker->rolle, ['admin', 'kundestotte'], true);
$henvendelser = [];
if ($seHenvendelser && isset($_SESSION['henvendelser'])) {
    $henvendelser = array_reverse($_SESSION['henvendelser']);
}

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/inbox.inc.php';
require __DIR__ . '/views/footer.inc.php';
