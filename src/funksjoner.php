<?php
// Konverter "" og ' til HTML-entiteter for å forhindre XSS-angrep, og UTF-8 for å støtte "ÅØÆ"
function escape($tekst) {
    return htmlspecialchars((string) $tekst, ENT_QUOTES, 'UTF-8');
}

// Makslengder for skjemafeltene. Samme tall brukes i maxlength i HTML-en.
const EPOST_MAKS = 254;   // lengste gyldige e-postadresse (RFC 5321)
const PASSORD_MAKS = 72;  // password_hash() med bcrypt bruker bare de første 72 bytene
const EMNE_MAKS = 150;
const TITTEL_MAKS = 150;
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

// Markerer lenken til siden eller fanen vi står på. PHP bestemmer bare HVILKEN lenke som er aktiv,
// assets/css/app.css bestemmer hvordan den ser ut ([aria-current="page"]).
// Skjermlesere leser også opp "gjeldende side".
function ariaCurrent($aktiv) {
    return $aktiv ? 'aria-current="page"' : '';
}

// Sprinten vi er i: den første sprinten der den obligatoriske fristen ikke har gått ut ennå.
// Selve fristdagen teller med (23.10 er fortsatt sprint 2). Etter siste frist blir den stående på siste sprint.
// $idag kan sendes inn for å teste en annen dato, ellers brukes dagens dato i norsk tid.
function gjeldendeSprint(?DateTimeImmutable $idag = null) {
    $tidssone = new DateTimeZone('Europe/Oslo');
    $idag = $idag ?? new DateTimeImmutable('today', $tidssone);

    foreach (SPRINT_FRISTER as $sprint => $frist) {
        if ($idag <= new DateTimeImmutable($frist, $tidssone)) {
            return $sprint;
        }
    }
    return array_key_last(SPRINT_FRISTER);
}

// Et varsel (toast) nederst til høyre. $type er 'ok' (grønn), 'feil' (rosa) eller 'info' (gul).
// Settes i $toast på siden, vises av views/partials/toast.php og assets/js/app.js.
function toast($tittel, $tekst, $type = 'ok') {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}
