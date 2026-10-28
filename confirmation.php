<?php
/**
 * Kvittering etter at kontaktskjemaet er sendt.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Takk | SpillKrasj';
$aktivSide = 'kontakt';

// --------------------------------- SIDEDATA ----------------------------------
// Uten en sendt henvendelse er det ingenting å takke for.
if (!isset($_SESSION['sisteHenvendelse'])) {
    header('Location: contact.php');
    exit;
}

$emne = $_SESSION['sisteHenvendelse'];
$tilbake = $innlogging->loggetInn ? 'index.php' : 'login.php';
$statusmelding = lagStatusmelding(
    'Melding sendt',
    'Vi har mottatt henvendelsen din.'
);

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/confirmation.inc.php';
require __DIR__ . '/views/footer.inc.php';
