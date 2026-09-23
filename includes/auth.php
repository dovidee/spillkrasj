<?php
// Enkel innlogging uten sesjoner. $loggetinn er fortsatt bare en av/på-bryter,
// men vi husker den i en cookie slik at den gjelder på alle sidene mens vi navigerer.
require_once __DIR__ . '/bruker-data.php';

$loggetinn = false;
if (isset($_COOKIE['loggetinn']) && $_COOKIE['loggetinn'] === '1') {
    $loggetinn = true;
}

// Må kalles før noe HTML er skrevet ut, ellers rekker ikke cookien å bli satt.
// $husk = true lar innloggingen overleve at nettleseren lukkes (30 dager).
function loggInn($husk = false) {
    setcookie('loggetinn', '1', $husk ? time() + 60 * 60 * 24 * 30 : 0, '/');
}

function loggUt() {
    setcookie('loggetinn', '', time() - 3600, '/');
}
