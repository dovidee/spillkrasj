<?php
// Henvendelser fra kontaktoss.php lagres i en JSON-fil til vi har en database.
define('HENVENDELSER_FIL', __DIR__ . '/../data/henvendelser.json');

// Bare admin og support skal se henvendelsene i innboksen.
function kanSeHenvendelser($bruker) {
    return in_array($bruker['rolle'], ['admin', 'support'], true);
}

// Henvendelsene i samme rekkefølge som i filen, eldste først.
function lesHenvendelser() {
    if (!is_file(HENVENDELSER_FIL)) {
        return [];
    }
    $henvendelser = json_decode(file_get_contents(HENVENDELSER_FIL), true);
    if (!is_array($henvendelser)) {
        return [];
    }
    // Hopp over oppføringer som mangler et felt, så innboksen ikke krasjer på en ødelagt fil.
    return array_values(array_filter($henvendelser, 'gyldigHenvendelse'));
}

function gyldigHenvendelse($henvendelse) {
    foreach (['fra', 'emne', 'melding', 'opprettet'] as $felt) {
        if (!is_string($henvendelse[$felt] ?? null)) {
            return false;
        }
    }
    return true;
}

// Nyeste først, for visning i innboksen.
function hentHenvendelser() {
    return array_reverse(lesHenvendelser());
}

function lagreHenvendelse($epost, $emne, $melding) {
    $henvendelser = lesHenvendelser();
    $henvendelser[] = [
        'fra'       => $epost,
        'emne'      => $emne,
        'melding'   => $melding,
        'opprettet' => date('Y-m-d H:i'),
    ];

    $mappe = dirname(HENVENDELSER_FIL);
    if (!is_dir($mappe)) {
        mkdir($mappe, 0777, true);
    }

    return file_put_contents(
        HENVENDELSER_FIL,
        json_encode($henvendelser, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false;
}
