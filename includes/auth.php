<?php
// Innlogging i $_SESSION. Ligger på serveren, så brukeren kan ikke jukse seg inn.
require_once __DIR__ . '/data/bruker-data.php';

$loggetinn = isset($_SESSION['loggetinn']) && $_SESSION['loggetinn'] === true;

function loggInn() {
    $_SESSION['loggetinn'] = true;
}

function loggUt() {
    unset($_SESSION['loggetinn']);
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
