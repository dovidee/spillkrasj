<?php
/**
 * Felles konstanter og hjelpefunksjoner for hele nettstedet.
 *
 * Validering, sikkerhet (XSS) og hjelp til visningen. Dette er funksjoner
 * uten egne data. Det som har data, ligger i classes/.
 *
 * @since 1.0.0
 */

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

/**
 * Henter et tekstfelt fra $_GET eller $_POST.
 *
 * Gir tom streng hvis feltet mangler eller ikke er tekst, for eksempel
 * når noen sender felt[]=x for å få en matrise.
 *
 * @since 2.0.0
 * @param array $kilde $_GET eller $_POST.
 * @return string Verdien i feltet, eller tom streng hvis feltet mangler
 *     eller ikke er tekst.
 */
function hentTekst(array $kilde, string $feltNavn): string {
    return is_string($kilde[$feltNavn] ?? null) ? $kilde[$feltNavn] : '';
}

/**
 * Sjekker lengden og formatet på en e-postadresse.
 *
 * FILTER_VALIDATE_EMAIL avviser blant annet mellomrom, komma, parenteser,
 * to @ og æøå. !== false fordi filter_var() returnerer adressen, ikke
 * true, når den er gyldig.
 *
 * @since 2.0.0
 * @link https://www.php.net/manual/en/filter.filters.validate.php
 * @return bool true hvis adressen har gyldig format og er høyst EPOST_MAKS
 *     byte, ellers false.
 */
function erGyldigEpost(string $epost): bool {
    return strlen($epost) <= EPOST_MAKS
        && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sjekker om passordet inneholder ord som er lette å gjette.
 *
 * Blokkerer "spillkrasj", hele e-posten og delen før @, uten store og små
 * bokstaver, slik NIST anbefaler for ord knyttet til tjenesten og
 * brukeren. Ord under 4 tegn hoppes over, ellers ville korte brukernavn
 * blokkert for mye.
 *
 * @since 2.0.0
 * @link https://pages.nist.gov/800-63-4/sp800-63b.html
 * @return bool true hvis passordet inneholder et av ordene, ellers false.
 */
function erSvaktPassord(
    #[\SensitiveParameter] string $passord,
    string $epost
): bool {
    $passord = strtolower($passord);
    $epost = strtolower($epost);
    $brukernavn = explode('@', $epost)[0];
    return array_any(
        ['spillkrasj', $epost, $brukernavn],
        fn (string $ord) => strlen($ord) >= 4 && str_contains($passord, $ord)
    );
}

/**
 * Sjekker om to e-postadresser er like, uten store og små bokstaver.
 *
 * RFC 5321 tillater at delen før @ skiller på store og små bokstaver, men de
 * fleste e-posttjenester gjør det ikke.
 *
 * @since 3.0.0
 * @return bool true hvis adressene er like uten store og små bokstaver,
 *     ellers false.
 */
function erSammeEpost(string $forsteEpost, string $andreEpost): bool {
    return strtolower($forsteEpost) === strtolower($andreEpost);
}

/**
 * Finner feilene i et nytt passord.
 *
 * NIST SP 800-63B-4: minimum 15 tegn, ingen komposisjonsregler, blokker
 * svake passord, Unicode tillatt og ingen periodiske passordendringer.
 * Vi oppfyller ikke kravet om maksimum 100 forsøk per bruker, det trenger
 * database først.
 *
 * @since 3.0.0
 * @see erSvaktPassord()
 * @link https://pages.nist.gov/800-63-4/sp800-63b.html
 * @param string $epost E-posten passordet ikke får inneholde.
 * @return string[] Feilmeldingene, eller tom matrise hvis passordet er
 *     godkjent.
 */
function finnPassordFeil(
    #[\SensitiveParameter] string $passord,
    #[\SensitiveParameter] string $bekreftPassord,
    string $epost
): array {
    $feil = [];
    if (mb_strlen($passord) < PASSORD_MIN) {
        $feil[] = 'Passordet må være minst ' . PASSORD_MIN . ' tegn.';
    } elseif (strlen($passord) > PASSORD_MAKS) {
        $feil[] = 'Passordet er for langt.';
    } elseif (erSvaktPassord($passord, $epost)) {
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
/**
 * Gjør tekst trygg å skrive ut i HTML, mot XSS.
 *
 * htmlentities() med ENT_QUOTES gjør < > " ' & om til HTML-entiteter, så
 * nettleseren viser dem som tekst i stedet for å kjøre dem som kode.
 * Tall, som ID-en til en sak, gjøres automatisk om til tekst.
 *
 * @since 1.0.0
 * @link https://www.php.net/manual/en/function.htmlentities.php
 * @return string Teksten med < > " ' & gjort om til HTML-entiteter.
 */
function sikreTekst(string $tekst): string {
    return htmlentities($tekst, ENT_QUOTES, 'UTF-8');
}

// -------------------------------- GRENSESNITT --------------------------------
/**
 * Merker lenken til siden brukeren er på, for skjermlesere.
 *
 * aria-current="page" gjør at skjermleseren leser opp "gjeldende side".
 *
 * @since 2.0.0
 * @return string aria-current="page" hvis $aktiv er true, ellers tom
 *     streng.
 */
function markerGjeldendeSide(bool $aktiv): string {
    return $aktiv ? 'aria-current="page"' : '';
}

/**
 * Viser en dato som 23.09.2026.
 *
 * strtotime() gir Unix-tidsstempel, date() viser det som 23.09.2026.
 *
 * @since 3.0.0
 * @link https://www.php.net/manual/en/function.date.php
 * @param string $dato For eksempel 2026-09-23.
 * @return string Datoen som dd.mm.åååå.
 */
function formaterDato(string $dato): string {
    return date('d.m.Y', strtotime($dato));
}

/**
 * Lager en kort melding til brukeren, for eksempel "Passord endret".
 *
 * @since 2.0.0
 * @param string $type Valgfri. ok, feil eller info. Standard er ok.
 * @return array{tittel: string, tekst: string, type: string} Meldingen som
 *     views/toast.inc.php viser.
 */
function lagStatusmelding(
    string $tittel,
    string $tekst,
    string $type = 'ok'
): array {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}

/**
 * Gir CSS-klassen til merket for status eller alvorlighetsgrad.
 *
 * Status og grad har ulike verdier, så de kan dele en tabell.
 *
 * @since 3.0.0
 * @param string $verdi Status eller alvorlighetsgrad fra en sak.
 * @return string Fargeklassen til verdien, eller merke-noytral hvis verdien
 *     er ukjent.
 */
function hentMerkeKlasse(string $verdi): string {
    $farger = [
        'Åpen'        => 'merke-gronn',
        'Åpen/Utkast' => 'merke-gul',
        'Lukket'      => 'merke-noytral',
        'Høy'         => 'merke-rosa',
        'Middels'     => 'merke-oransje',
        'Lav'         => 'merke-lime',
    ];
    return $farger[$verdi] ?? 'merke-noytral';
}
