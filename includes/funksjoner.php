<?php
// Makslengder for skjemafeltene. Samme tall brukes i maxlength i HTML-en.
const EPOST_MAKS = 254;   // lengste gyldige e-postadresse (RFC 5321)
const PASSORD_MAKS = 72;  // password_hash() med bcrypt bruker bare de første 72 bytene
const EMNE_MAKS = 150;
const TITTEL_MAKS = 150;
const MELDING_MAKS = 5000;
const BIO_MAKS = 500;

// Obligatoriske innleveringsfrister fra emnesiden. gjeldendeSprint() under finner sprinten
// ut fra dagens dato, og den vises i merket på hovedsiden ("KRASJ-RAPPORT PORTAL SPRINT 2").
// Sprint 4 og 5 er frivillige og har samme frist som 3, så de kan ikke skilles ut fra datoen alene.
const SPRINT_FRISTER = [
    1 => '2026-09-18',
    2 => '2026-10-23',
    3 => '2026-11-26',
];

// Konverter "" og ' til HTML-entiteter for å forhindre XSS-angrep, og UTF-8 for å støtte "ÅØÆ"
function escape($tekst) {
    return htmlentities((string) $tekst, ENT_QUOTES, 'UTF-8');
}

// Henter et tekstfelt fra $_POST eller $_GET. Gir '' hvis feltet mangler eller ikke er tekst,
// f.eks. når noen endrer forespørselen til felt[]=x. Da ville trim() og strlen() krasjet siden.
function tekst(array $kilde, $navn) {
    if (isset($kilde[$navn]) && is_string($kilde[$navn])) {
        return $kilde[$navn];
    }
    return '';
}

// Skjult felt med CSRF-tokenet. Skal stå i hvert skjema med method="post".
function csrfFelt() {
    return '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

function gyldigEpost($epost) {
    return strlen($epost) <= EPOST_MAKS && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}

// Markerer lenken til siden eller fanen vi står på. PHP bestemmer bare HVILKEN lenke som er aktiv,
// frontend/css/app.css bestemmer hvordan den ser ut ([aria-current="page"]).
// Skjermlesere leser også opp "gjeldende side".
function ariaCurrent($aktiv) {
    return $aktiv ? 'aria-current="page"' : '';
}

// Sprinten vi er i: den første sprinten der den obligatoriske fristen ikke har gått ut ennå.
// Selve fristdagen teller med (23.10 er fortsatt sprint 2). Etter siste frist blir den stående på siste sprint.
// $idag kan sendes inn for å teste en annen dato, ellers brukes dagens dato i norsk tid.
function gjeldendeSprint($idag = null) {
    $tidssone = new DateTimeZone('Europe/Oslo');
    if ($idag === null) {
        $idag = new DateTimeImmutable('today', $tidssone);
    }

    foreach (SPRINT_FRISTER as $sprint => $frist) {
        if ($idag <= new DateTimeImmutable($frist, $tidssone)) {
            return $sprint;
        }
    }
    return max(array_keys(SPRINT_FRISTER));
}

// Et varsel (toast) nederst til høyre. $type er 'ok' (grønn), 'feil' (rosa) eller 'info' (gul).
// Settes i $toast på siden, vises av visning/toast.php og frontend/js/app.js.
function toast($tittel, $tekst, $type = 'ok') {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}

// ---------- Spill ----------
// Valget huskes i $_SESSION['spill']. Før brukeren har valgt noe, brukes spillene i includes/data/bruker-data.php.

// Bare spill som finnes i katalogen OG er utgitt kan velges. GTA 6 vises, men kan ikke velges.
function spillKanVelges($id) {
    global $spillKatalog;
    return is_string($id) && isset($spillKatalog[$id]) && $spillKatalog[$id]['utgitt'];
}

// Tar bare vare på id-er som kan velges, uten duplikater.
// Tåler alt som kommer fra skjemaet, også lister inni listen.
function gyldigeSpillIder(array $ider) {
    $gyldige = [];
    foreach ($ider as $id) {
        if (spillKanVelges($id) && !in_array($id, $gyldige, true)) {
            $gyldige[] = $id;
        }
    }
    return $gyldige;
}

// Navnene på spill i listen som finnes, men ikke er utgitt ennå. Brukes til feilmeldingen.
function ikkeUtgitteSpill(array $ider) {
    global $spillKatalog;
    $navn = [];
    foreach ($ider as $id) {
        if (is_string($id) && isset($spillKatalog[$id]) && !$spillKatalog[$id]['utgitt']) {
            $navn[] = $spillKatalog[$id]['tittel'];
        }
    }
    return array_unique($navn);
}

// Spillene til brukeren slått opp i katalogen, klare til visning.
function brukerensSpillIder() {
    global $bruker;
    return isset($_SESSION['spill']) ? $_SESSION['spill'] : $bruker['spill'];
}

function hentBrukerensSpill() {
    global $spillKatalog;

    $spill = [];
    foreach (brukerensSpillIder() as $id) {
        $spill[$id] = $spillKatalog[$id];
    }
    return $spill;
}

// ---------- Tickets ----------

// Nyeste først: de som er sendt inn i denne økten (siste øverst), så testdataene.
function hentTickets() {
    global $testTickets;
    $nye = isset($_SESSION['tickets']) ? $_SESSION['tickets'] : [];
    return array_merge(array_reverse($nye), $testTickets);
}

// Tickets som ikke er lest ennå, vises som "trenger oppmerksomhet" på hovedsiden.
function antallUleste(array $tickets) {
    $antall = 0;
    foreach ($tickets as $ticket) {
        if ($ticket['ulest']) {
            $antall++;
        }
    }
    return $antall;
}

// Fargen på merkelappene, som klassenavn fra frontend/css/app.css.
// Rare-paletten (grønn/lime) betyr i orden, Opposite (rosa/fuchsia) betyr at noe haster.
function statusFarge($status) {
    $farger = [
        'Åpen'       => 'merke-gronn',
        'Åpen/Draft' => 'merke-gul',
        'Lukket'     => 'merke-noytral',
    ];
    return isset($farger[$status]) ? $farger[$status] : 'merke-noytral';
}

function alvorlighetsFarge($grad) {
    $farger = [
        'Høy'     => 'merke-rosa',
        'Middels' => 'merke-oransje',
        'Lav'     => 'merke-lime',
    ];
    return isset($farger[$grad]) ? $farger[$grad] : 'merke-noytral';
}
