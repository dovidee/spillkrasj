<?php
// Tickets: testdataene pluss de som er sendt inn med "Ny ticket", lagret i en JSON-fil
// til vi har en database.
require_once __DIR__ . '/lagring.php';
require_once __DIR__ . '/data/tickets-data.php';

define('TICKETS_FIL', __DIR__ . '/../data/tickets.json');

// Hopp over oppføringer med feil form, så siden ikke krasjer på en ødelagt fil.
function gyldigTicket($ticket) {
    foreach (['spill', 'tittel', 'beskrivelse', 'status', 'opprettet', 'alvorlighetsgrad'] as $felt) {
        if (!is_string($ticket[$felt] ?? null)) {
            return false;
        }
    }
    return is_int($ticket['id'] ?? null)
        && is_bool($ticket['ulest'] ?? null)
        && is_array($ticket['vedleggDMP'] ?? null)
        && is_array($ticket['vedleggBILDE'] ?? null);
}

function lagredeTickets() {
    return array_values(array_filter(lesJson(TICKETS_FIL), 'gyldigTicket'));
}

// Nyeste først: de innsendte (siste øverst), så testdataene.
function hentTickets() {
    global $testTickets;
    return array_merge(array_reverse(lagredeTickets()), $testTickets);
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

// Fargen på merkelappene, som klassenavn fra assets/css/app.css.
// Rare-paletten (grønn/lime) betyr i orden, Opposite (rosa/fuchsia) betyr at noe haster.
function statusFarge($status) {
    $farger = [
        'Åpen'       => 'merke-gronn',
        'Åpen/Draft' => 'merke-gul',
        'Lukket'     => 'merke-noytral',
    ];
    return $farger[$status] ?? 'merke-noytral';
}

function alvorlighetsFarge($grad) {
    $farger = [
        'Høy'     => 'merke-rosa',
        'Middels' => 'merke-oransje',
        'Lav'     => 'merke-lime',
    ];
    return $farger[$grad] ?? 'merke-noytral';
}

// Gir false hvis filen var opptatt, se src/lagring.php.
function lagreTicket($spillId, $tittel, $beskrivelse) {
    global $testTickets;

    return endreJson(TICKETS_FIL, function ($lagrede) use ($testTickets, $spillId, $tittel, $beskrivelse) {
        // Neste ledige nummer etter både testdataene og det som er lagret.
        $hoyeste = 0;
        foreach (array_merge($testTickets, $lagrede) as $ticket) {
            if (is_int($ticket['id'] ?? null)) {
                $hoyeste = max($hoyeste, $ticket['id']);
            }
        }

        $lagrede[] = [
            'id'               => $hoyeste + 1,
            'spill'            => $spillId,
            'tittel'           => $tittel,
            'beskrivelse'      => $beskrivelse,
            'status'           => 'Åpen',
            'opprettet'        => date('Y-m-d H:i:s'),
            'alvorlighetsgrad' => 'Middels',
            'ulest'            => false,
            'vedleggDMP'       => [],    // opplasting kommer i en senere sprint
            'vedleggBILDE'     => [],
        ];
        return $lagrede;
    });
}
