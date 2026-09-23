<?php
// Henvendelser fra kontaktoss.php lagres i en JSON-fil til vi har en database.
require_once __DIR__ . '/bruker-data.php';

define('HENVENDELSER_FIL', __DIR__ . '/../data/henvendelser.json');

// Bare admin og support skal se henvendelsene i innboksen.
function kanSeHenvendelser($bruker) {
    return in_array($bruker['rolle'], ['admin', 'support'], true);
}

function hentHenvendelser() {
    if (!is_file(HENVENDELSER_FIL)) {
        return [];
    }
    // {}, empty array
    $henvendelser = json_decode(file_get_contents(HENVENDELSER_FIL), true);
    if (!is_array($henvendelser)) {
        return [];
    }
    // Nyeste først
    return array_reverse($henvendelser);
}

function lagreHenvendelse($epost, $emne, $melding) {
    $henvendelser = array_reverse(hentHenvendelser());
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
