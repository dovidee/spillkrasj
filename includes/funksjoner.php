<?php
const EPOST_MAKS = 254;
const PASSORD_MAKS = 72;
const EMNE_MAKS = 150;
const TITTEL_MAKS = 150;
const MELDING_MAKS = 5000;
const BIO_MAKS = 500;

const SPRINT_FRISTER = [
    1 => '2026-09-18',
    2 => '2026-10-23',
    3 => '2026-11-26',
];

function escape($tekst) {
    return htmlentities((string) $tekst, ENT_QUOTES, 'UTF-8');
}

function tekst(array $kilde, $navn) {
    if (isset($kilde[$navn]) && is_string($kilde[$navn])) {
        return $kilde[$navn];
    }
    return '';
}

function csrfFelt() {
    return '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

function gyldigEpost($epost) {
    return strlen($epost) <= EPOST_MAKS && filter_var($epost, FILTER_VALIDATE_EMAIL) !== false;
}

function ariaCurrent($aktiv) {
    return $aktiv ? 'aria-current="page"' : '';
}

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

function toast($tittel, $tekst, $type = 'ok') {
    return ['tittel' => $tittel, 'tekst' => $tekst, 'type' => $type];
}


function spillKanVelges($id) {
    global $spillKatalog;
    return is_string($id) && isset($spillKatalog[$id]) && $spillKatalog[$id]['utgitt'];
}

function gyldigeSpillIder(array $ider) {
    $gyldige = [];
    foreach ($ider as $id) {
        if (spillKanVelges($id) && !in_array($id, $gyldige, true)) {
            $gyldige[] = $id;
        }
    }
    return $gyldige;
}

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


function hentTickets() {
    global $testTickets;
    $nye = isset($_SESSION['tickets']) ? $_SESSION['tickets'] : [];
    return array_merge(array_reverse($nye), $testTickets);
}

function antallUleste(array $tickets) {
    $antall = 0;
    foreach ($tickets as $ticket) {
        if ($ticket['ulest']) {
            $antall++;
        }
    }
    return $antall;
}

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
