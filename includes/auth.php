<?php
// Sesjonshåndtering for å logge inn og ut, tilbakestille passord, sjekke passord og sjekke om epost er i bruk.
// Brukerdata ligger i includes/data/bruker-data.php. Viktige sikkerhetstiltak:
// 1. Login & log ut (sesjonsfiksering, tømme sesjon)
// 2. Tilbakestilling (erstatt hash, HMAC-SHA256)
// 3. Validering (epost i bruk)

require_once __DIR__ . '/data/bruker-data.php';

$loggetinn = isset($_SESSION['loggetinn']) && $_SESSION['loggetinn'] === true;

// ------------------------------ LOGIN & LOG UT ------------------------------
// Sesjonsfiksering kan la en angriper plante sin sesjons-ID hos offeret. 
// Når offeret logger inn, blir ID-en innlogget, og angriperen er inne,
// session_regenerate_id(true) gir ny ID ved innlogging og sletter den gamle, så angriperens ID blir verdiløs.
function loggInn() {
    session_regenerate_id(true);
    $_SESSION['loggetinn'] = true;
}

// Tømmer sesjonen, men beholder nytt passord.
function loggUt() {
    $passord = $_SESSION['passord'] ?? null;
    $_SESSION = [];
    if ($passord !== null) {
        $_SESSION['passord'] = $passord;
    }
    session_regenerate_id(true);
}

// ------------------------------ TILBAKESTILLING ------------------------------
// Henter hashen til nytt passord fra reset, ellers testpassordet.
function hentNyttEllerTestPassordHash(): string {
    global $bruker;
    return $_SESSION['passord'] ?? $bruker['passord'];
}

function riktigPassord($passord) {
    return password_verify($passord, hentNyttEllerTestPassordHash());
}

// HMAC-SHA256 hasher med en hemmelig nøkkel i config.local.php, kan kun lages av noen som har nøkkelen.
// Gjør om epost, utløpsdato og hash til en string, som HMAC deretter kjører gjennom SHA-256.
function tilbakestillingsHmac(string $epost, int $utloper, string $passordHash): string {
    return hash_hmac('sha256', json_encode([strtolower($epost), $utloper, $passordHash]), HEMMELIG_NOKKEL);
}

// ------------------------------ VALIDERING ------------------------------
// Store og små bokstaver spiller ingen rolle i e-post, siste kan ifølge standard, men i praksis gjør det de ikke.
// BEMERK: Dette ble oversett i utgangspunktet, men er nå rettet opp.
function epostErIBruk($epost) {
    global $brukere;
    foreach ($brukere as $b) {
        if (strtolower($b['epost']) === strtolower($epost)) {
            return true;
        }
    }
    return false;
}