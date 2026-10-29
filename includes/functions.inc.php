<?php
// Funksjoner uten egne data. Det som har data, ligger i classes/.

// -------------------------------- VALIDERING ---------------------------------
// Lengste lovlige e-postadresse (RFC 5321).
const EPOST_MAKS = 254;
// NIST SP 800-63B-4: minst 15 tegn, og maks må tillate minst 64 tegn.
// Minimum telles i tegn med mb_strlen(), maks i byte med strlen() for å
// stoppe enorme inndata. Med æøå (2 byte) gir 128 byte minst 64 tegn.
// Argon2id har ikke 72-byte-grensen til bcrypt, så 128 byte går fint.
const PASSORD_MAKS = 128;
const PASSORD_MIN = 15;
const EMNE_MAKS = 150;
const TITTEL_MAKS = 150;
const MELDING_MAKS = 5000;
const OM_MEG_MAKS = 500;

// Tom streng også når noen sender felt[]=x for å få en matrise.
function hentTekst(array $kilde, string $feltNavn): string {
    return is_string($kilde[$feltNavn] ?? null) ? $kilde[$feltNavn] : '';
}

// !== false fordi filter_var() returnerer adressen, ikke true.
function erGyldigEpost(string $epost): bool {
    return strlen($epost) <= EPOST_MAKS
        && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sjekker et nytt passord etter NIST SP 800-63B-4.
 *
 * Reglene, i rekkefølge: minst PASSORD_MIN tegn, maks PASSORD_MAKS byte,
 * ingen "spillkrasj", e-posten eller delen før @, og ikke bare mellomrom.
 * Ingen krav om tall eller spesialtegn, fordi NIST forbyr slike regler.
 * Grensen på 100 forsøk per bruker trenger database.
 *
 * @link https://pages.nist.gov/800-63-4/sp800-63b.html
 * @return array Feilmeldingene, tom hvis passordet er godkjent.
 */
function finnPassordFeil(
    #[\SensitiveParameter] string $passord,
    #[\SensitiveParameter] string $bekreftPassord,
    string $epost
): array {
    $feil = [];

    // NIST: blokker ord om tjenesten og brukeren. Ord under 4 tegn hoppes over.
    $erSvaktPassord = false;
    $brukernavn = explode('@', $epost)[0];
    foreach (['spillkrasj', $epost, $brukernavn] as $ord) {
        if (
            strlen($ord) >= 4
            && str_contains(strtolower($passord), strtolower($ord))
        ) {
            $erSvaktPassord = true;
        }
    }

    if (mb_strlen($passord) < PASSORD_MIN) {
        $feil[] = 'Passordet må være minst ' . PASSORD_MIN . ' tegn.';
    } elseif (strlen($passord) > PASSORD_MAKS) {
        $feil[] = 'Passordet er for langt.';
    } elseif ($erSvaktPassord) {
        $feil[] = 'Passordet kan ikke inneholde e-posten din eller '
            . '"spillkrasj".';
    } elseif (mb_trim($passord) === '') {
        // trim() fjerner ikke Unicode-mellomrom som i Word
        $feil[] = 'Passord kan ikke bare være mellomrom';
    }
    if ($passord !== $bekreftPassord) {
        $feil[] = 'Passordene er ikke like.';
    }
    return $feil;
}

// --------------------------------- SIKKERHET ---------------------------------
// Mot XSS: < > " ' & vises som tekst i stedet for å kjøres.
function sikreTekst(string $tekst): string {
    return htmlentities($tekst, ENT_QUOTES, 'UTF-8');
}

// Mot CSRF: bare brukerens sesjon kjenner engangskoden.
function lagCsrfFelt(): string {
    return '<input type="hidden" name="csrf" value="'
        . sikreTekst($_SESSION['csrf']) . '">';
}

/**
 * Sjekker CSRF-engangskoden fra skjemaet mot den i sesjonen.
 *
 * hash_equals() mot tidsangrep, med den kjente verdien først. Uten kode i
 * sesjonen er svaret alltid false, så en tom kode fra skjemaet godtas aldri.
 *
 * @link https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
 * @return bool true bare når kodene er like.
 */
function erGyldigEngangskode(string $innsendtEngangskode): bool {
    $engangskode = $_SESSION['csrf'] ?? '';
    return $engangskode !== ''
        && hash_equals($engangskode, $innsendtEngangskode);
}

// -------------------------------- GRENSESNITT --------------------------------
// aria-current="page" gjør at skjermlesere leser opp "gjeldende side".
function markerGjeldendeSide(bool $aktiv): string {
    return $aktiv ? 'aria-current="page"' : '';
}

function formaterDato(string $dato): string {
    return date('d.m.Y', strtotime($dato));
}

// $type er ok, feil eller info. Vises av views/status-popup.inc.php.
function lagStatusmelding(
    string $tittel,
    string $tekst,
    string $type = 'ok'
): array {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}

// Status og grad har ulike verdier, så de kan dele en tabell.
function hentMerkeKlasse(string $verdi): string {
    $farger = [
        'Åpen'        => 'merke-gronn',
        'Åpen/Utkast' => 'merke-gul',
        'Høy'         => 'merke-rosa',
        'Middels'     => 'merke-oransje',
    ];
    return $farger[$verdi] ?? 'merke-noytral';
}
