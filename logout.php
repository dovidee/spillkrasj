<?php
/**
 * Logger ut brukeren. Godtar bare POST, med CSRF-engangskode fra
 * setup.inc.php.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// --------------------------------- UTLOGGING ---------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$innlogging->loggUt();
header('Location: login.php?loggetut=1');
exit;
