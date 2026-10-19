<?php
// Gjenbrukbare funksjoner og konstanter for hele nettstedet.
// Noen viktige funksjoner er:
// 1. Validering (epost standard, Argon2id passord).
// 2. Sikkerhet (XSS, CSRF, streng validering).
// 3. Frontend (universalitet, toast meldinger).
// 4. Spill (globale verdier, kun utgitt kan velges, fjerner ugyldige spill).
// 5. Bruker (spill-ID til spilldata, nyeste først, teller for uleste tickets).

// ------------------------------ VALIDERING ------------------------------
// epost standard, høyst 254 tegn (RFC 5321).
const EPOST_MAKS = 254;
// Argon2id har ingen 72-byte grense som bcrypt, så maksimum er 128 bytes.
// Minimum bruker mb_strlen() (tegn, som NIST krever), maksimum bruker strlen() (bytes, mot enorm input).
// æøå er 2 bytes, så 128 bytes gir minst 64 tegn (NIST anbefaler minst 64).
const PASSORD_MAKS = 128;
const PASSORD_MIN = 15;
const EMNE_MAKS = 150;
const TITTEL_MAKS = 150;
const MELDING_MAKS = 5000;
const BIO_MAKS = 500;

// ------------------------------ SIKKERHET ------------------------------
// XSS (Cross Site Scripting) kan la en angriper injisere kode i nettsiden, som kan stjele sensitiv data.
// Med htmlentities(), konverterer den spesialtegn (<, >, ", ', &) til HTML entiteter, blir ikke tolket av nettleser, ingen kode kjøres.
function escape($tekst): string {
    return htmlentities((string) $tekst, ENT_QUOTES, 'UTF-8');
}

function tekst(array $kilde, string $navn): string {
    if (isset($kilde[$navn]) && is_string($kilde[$navn])) {
        return $kilde[$navn];
    }
    return '';
}

// CSRF (Cross Site Request Forgery) kan la en angriper utføre handlinger på vegne av en bruker, uten deres samtykke.
// Med en hidden form som har unik token, verifiserer serveren at forespørselen kommer fra den legitime brukeren, og ikke en angriper.
function csrfFelt(): string {
    return '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

// Tidsangrep (sidekanalangrep) kan la en angriper avsløre hemmeligheten ved tidsforskjell.
// Om en angriper sjekker "Aaa" og gir 1 mikrosekund, og om "Baa" gir 2 mikrosekund, kan hente bit for bit.
// hash_equals() krever at bruker string er i andre posisjon (krav i PHP-dokumentasjon, kjent php-jwt bug), og at begge to er av samme lengde (kan lekke lengden)
function gyldigCsrf(): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], tekst($_POST, 'csrf'));
}

// FILTER_VALIDATE_EMAIL sjekker formatet. Ikke lov: mellomrom, komma, ( ), to @, æøå.
// Strict comparison over å bruke loose comparison, ellers kan man få uventede resultater, f.eks. at 0 == '0' == false.
function gyldigEpost(string $epost): bool {
    return strlen($epost) <= EPOST_MAKS && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}

function svaktPassord(string $passord, string $epost): bool {
    $passord = strtolower($passord);
    $epost = strtolower($epost);
    $brukernavn = explode('@', $epost)[0];
    foreach (['spillkrasj', $epost, $brukernavn] as $ord) {
        if (strlen($ord) >= 4 && str_contains($passord, $ord)) {
            return true;
        }
    }
    return false;
}

// ------------------------------ FRONTEND ------------------------------
// For universalitet, slik at blinde kan lese nettsiden vår og navigere med tastatur. 
// Gir beskrivelser som "Profilfaner, navigasjon" og så "Varsler, gjeldende side, lenke".
function ariaCurrent(bool $aktiv): string {
    return $aktiv ? 'aria-current="page"' : '';
}

// For å vise meldinger til brukeren i ticket sending, profil, valg av spill, kontakt form, logging ut og tilbakestilling av passord:
// "Ticket opprettet", "Ticket ikke sendt", "Spill lagret", "Spill fjernet", "Endringer lagret", "Passord oppdatert", 
// "Varsler lagret", "Ikke lagret", "Ikke sendt", "Melding sendt", "Logget ut", "Sjekk e-posten din", "Passord endret"
function toast(string $tittel, string $tekst, string $type = 'ok'): array {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}

// ------------------------------ SPILL ------------------------------
// Global erstatter ikke include, men gjør at $spillKatalog er tilgjengelig i funksjonene nedenfor.
// is_string sørger at spill ID er en streng, kan bli arrays hvis den blir spill[][]=x.
function spillKanVelges($id): bool {
    global $spillKatalog;
    return is_string($id) && isset($spillKatalog[$id]['utgitt']) && $spillKatalog[$id]['utgitt'] === true;
}

// Valgte spill ender opp i $_SESSION['spill'], som brukes i index.php og profil.php for å vise spillene brukeren har valgt.
function gyldigeSpillIder(array $ider): array {
    $gyldige = [];
    foreach ($ider as $id) {
        if (spillKanVelges($id) && !in_array($id, $gyldige, true)) {
            $gyldige[] = $id;
        }
    }
    return $gyldige;
}

// array_values enn å kun bruke array_unique. array_values reindekserer mens array_unique ikke gjør det.
// gyldigeSpillIder() fjerner ugyldige spill, ikkeUtgitteSpill() gir error, if(empty($feil)) i velgspill.php hindrer at den lagres.
function ikkeUtgitteSpill(array $ider): array {
    global $spillKatalog;
    $navn = [];
    foreach ($ider as $id) {
        if (is_string($id) && isset($spillKatalog[$id]) && ($spillKatalog[$id]['utgitt'] ?? null) !== true) {
            $navn[] = $spillKatalog[$id]['tittel'];
        }
    }
    return array_values(array_unique($navn));
}

// ------------------------------ BRUKER ------------------------------
function brukerensSpillIder(): array {
    global $bruker;
    return isset($_SESSION['spill']) ? $_SESSION['spill'] : $bruker['spill'];
}

// Gjør spill-ID-er om til spilldata (tittel, bilde, utgitt) fra $spillKatalog, vises i index.php og profil.php.
function hentBrukerensSpill(): array {
    global $spillKatalog;

    $spill = [];
    foreach (brukerensSpillIder() as $id) {
        $spill[$id] = $spillKatalog[$id];
    }
    return $spill;
}

// Nyeste vises først, nye tickets legges bakerst, så listen snus. Testdata havner alltid under.
function hentTickets(): array {
    global $testTickets;
    $nye = isset($_SESSION['tickets']) ? $_SESSION['tickets'] : [];
    return array_merge(array_reverse($nye), $testTickets);
}

// Gir melding "X (tall) trenger oppmerksomhet" i index.php.
function antallUleste(array $tickets): int {
    $antall = 0;
    foreach ($tickets as $ticket) {
        if ($ticket['ulest']) {
            $antall++;
        }
    }
    return $antall;
}

function statusFarge(string $status): string {
    $farger = [
        'Åpen'       => 'merke-gronn',
        'Åpen/Draft' => 'merke-gul',
        'Lukket'     => 'merke-noytral',
    ];
    return isset($farger[$status]) ? $farger[$status] : 'merke-noytral';
}

function alvorlighetsFarge(string $grad): string {
    $farger = [
        'Høy'     => 'merke-rosa',
        'Middels' => 'merke-oransje',
        'Lav'     => 'merke-lime',
    ];
    return isset($farger[$grad]) ? $farger[$grad] : 'merke-noytral';
}