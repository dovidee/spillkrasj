<?php
// Beskyttelser ved setting av nytt passord
// Denne har ansvar for:
// 1. Startverdier (sesjon, no-referrer)
// 2. Validering (hash_equals(), tidsangrep, Argon2ID)
// 3. Visning (nyttpassord.php med csrfFelt())

// ------------------------------ STARTVERDIER ------------------------------
// oppsett.php må kjøres først, på grunn av sesjoner.
require_once __DIR__ . '/includes/oppsett.php';
// Referrer-Policy: no-referrer lar ikke tredjepartier se nettsiden sin siste URL, for å ikke lekke sensitive lenker
header('Referrer-Policy: no-referrer');

$sidetittel = 'Nytt passord | SpillKrasj';

$feil = [];
$toast = null;

// ------------------------------ VALIDERING ------------------------------
// Sjekker om epost mangler, om ekspirasjonsdatoen er ugyldig, og henter opp nødvendig teksten for å sammenligne med hash_equals().
$epost = tekst($_GET, 'epost');
$utloper = (int) tekst($_GET, 'utloper');
$hmac = tekst($_GET, 'hmac');

// For mer om tidsangrep, se funksjoner.php:gyldigCsrf().
// En gyldig lenke behøver tre ting:
// 1. Eposten er lik.
// 2. Den signerte lenken har ikke utløpt.
// 3. HMAC-en stemmer (hash_equals()), regnet ut med hashen fra hentNyttEllerTestPassordHash() i auth.php.
$gyldigLenke = strtolower($epost) === strtolower($bruker['epost'])
    && $utloper >= time()
    && hash_equals(tilbakestillingsHmac($epost, $utloper, hentNyttEllerTestPassordHash()), $hmac);

if ($gyldigLenke && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $passord = tekst($_POST, 'passord');
    $bekreftPassord = tekst($_POST, 'bekreftpassord');

    if (mb_strlen($passord) < PASSORD_MIN) {
        $feil[] = 'Passordet må være minst ' . PASSORD_MIN . ' tegn.';
    } elseif (strlen($passord) > PASSORD_MAKS) {
        $feil[] = 'Passordet er for langt.';
    } elseif (svaktPassord($passord, $epost)) {
        $feil[] = 'Passordet kan ikke inneholde e-posten din eller "spillkrasj".';
    } elseif (trim($passord) === '') {
        $feil[] = 'Passord kan ikke bare være mellomrom';
    }
    if ($passord !== $bekreftPassord) {
        $feil[] = 'Passordene er ikke like.';
    }

    // Argon2Id reduserer offline cracking, mens Bcrypt bruker lite minne. 
    // Ble erstattet da registrer.php ikke oppfulgte NIST standard (64 mot 72, nå 128 )
    if (empty($feil)) {
        $_SESSION['passord'] = password_hash($passord, PASSWORD_ARGON2ID);
        header('Location: login.php?passord=endret');
        exit;
    }
    $toast = toast('Ikke lagret', 'Se feilmeldingen over skjemaet.', 'feil');
}

// ------------------------------ VISNING ------------------------------
require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/nyttpassord.php'; // csrfFelt()
require __DIR__ . '/visning/footer.php';
