<?php
// Bare POST, så en lenke på en annen side ikke kan logge deg ut.

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';

// --------------------------------- UTLOGGING ---------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Beholder nytt passord, som ellers ville forsvunnet fra $_SESSION.
$passord = $_SESSION['passord'] ?? null;
if ($passord === null) {
    $_SESSION = [];
} else {
    $_SESSION = ['passord' => $passord];
}
session_regenerate_id(true);
header('Location: login.php?loggetut=1');
exit;
