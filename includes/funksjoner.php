<?php
// Konverter "" og ' til HTML-entiteter for å forhindre XSS-angrep, og UTF-8 for å støtte "ÅØÆ"
function escape($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}

// Makslengder for skjemafeltene. Samme tall brukes i maxlength i HTML-en.
const EPOST_MAKS = 254;   // lengste gyldige e-postadresse (RFC 5321)
const PASSORD_MAKS = 72;  // password_hash() med bcrypt bruker bare de første 72 bytene
const EMNE_MAKS = 150;
const MELDING_MAKS = 5000;
const BIO_MAKS = 500;

// Henter et tekstfelt fra $_POST eller $_GET. Gir '' hvis feltet mangler eller ikke er tekst,
// f.eks. når noen endrer forespørselen til felt[]=x. Da ville trim() og strlen() krasjet siden.
function tekst(array $kilde, $navn) {
    $verdi = $kilde[$navn] ?? '';
    return is_string($verdi) ? $verdi : '';
}

function gyldigEpost($epost) {
    return strlen($epost) <= EPOST_MAKS && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}
