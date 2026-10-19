<?php
// Tilbakestiller passord etter nyttpassord.php er verifisert.
require_once __DIR__ . '/includes/oppsett.php';

$sidetittel = 'Tilbakestill passord | SpillKrasj';

$feil = [];
$toast = null;
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim(tekst($_POST, 'epost'));

    if (!gyldigEpost($epost)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    } else {
        if (strtolower($epost) === strtolower($bruker['epost'])) {
            $utloper = time() + 60; // 1 minutt for testing, burde bli satt til 15 minutter (900).
            $lenke = BASE_URL . 'nyttpassord.php?' . http_build_query([
                'epost'   => $epost,
                'utloper' => $utloper,
                // HMAC (Hash-based Message Authentication Code) er en stateless måte for å verifisere epost uten å lagre tokens.
                // Vanskelig å brute-force og har egen utløpsdato.
                'hmac'    => tilbakestillingsHmac($epost, $utloper, hentNyttEllerTestPassordHash()),
            ]);
            // Sendes til C:\xampp\apache\logs\error.log.
            error_log('[DUMMY E-POST] Til: ' . $epost . ' | ' . $lenke);
        }
        $toast = toast('Sjekk e-posten din', 'Hvis e-posten finnes, får du en lenke for å tilbakestille passordet.', 'info');
        $epost = '';
    }
}

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/tilbakestillpassord.php';
require __DIR__ . '/visning/footer.php';
