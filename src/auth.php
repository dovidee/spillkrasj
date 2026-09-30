<?php
// Enkel innlogging uten sesjoner. $loggetinn er fortsatt bare en av/på-bryter,
// men vi husker den i en cookie slik at den gjelder på alle sidene mens vi navigerer.
require_once __DIR__ . '/data/bruker-data.php';

$loggetinn = ($_COOKIE['loggetinn'] ?? '') === '1';

// Må kalles før noe HTML er skrevet ut, ellers rekker ikke cookien å bli satt.
// $husk = true lar innloggingen overleve at nettleseren lukkes (30 dager).
function loggInn($husk = false) {
    setcookie('loggetinn', '1', $husk ? time() + 60 * 60 * 24 * 30 : 0, '/');
}

function loggUt() {
    setcookie('loggetinn', '', time() - 3600, '/');
}

// $standardPassord godtas fordi tilbakestillpassord.php ikke kan lagre noe ennå.
function riktigPassord($passord) {
    global $bruker, $standardPassord;
    return $passord === $bruker['passord'] || $passord === $standardPassord;
}

function epostErIBruk($epost) {
    global $brukere;
    foreach ($brukere as $b) {
        if ($b['epost'] === $epost) {
            return true;
        }
    }
    return false;
}
