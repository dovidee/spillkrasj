<?php
// Henvendelser fra kontaktoss.php lagres i en JSON-fil til vi har en database.
require_once __DIR__ . '/lagring.php';

define('HENVENDELSER_FIL', __DIR__ . '/../data/henvendelser.json');

// Bare admin og support skal se henvendelsene i innboksen.
function kanSeHenvendelser($bruker) {
    return in_array($bruker['rolle'], ['admin', 'support'], true);
}

// Hopp over oppføringer som mangler et felt, så innboksen ikke krasjer på en ødelagt fil.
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
    $henvendelser = array_filter(lesJson(HENVENDELSER_FIL), 'gyldigHenvendelse');
    return array_reverse(array_values($henvendelser));
}

// Gir false hvis filen var opptatt, se src/lagring.php.
function lagreHenvendelse($epost, $emne, $melding) {
    $ny = [
        'fra'       => $epost,
        'emne'      => $emne,
        'melding'   => $melding,
        'opprettet' => date('Y-m-d H:i'),
    ];

    return endreJson(HENVENDELSER_FIL, function ($henvendelser) use ($ny) {
        $henvendelser[] = $ny;
        return $henvendelser;
    });
}

// GAMMEL KODE MED RACE CONDITION, kommentert ut. Fjernes senere.
// LOCK_EX låste bare selve skrivingen. Lesingen i lesHenvendelser() skjedde uten lås, så to
// innsendinger samtidig leste samme gamle liste, og den siste som skrev slettet den andres melding.
// Testet med 100 samtidige innsendinger: bare 16, 31 og 10 av 100 ble lagret (se src/lagring.php).
//
// function lagreHenvendelse($epost, $emne, $melding) {
//     $henvendelser = lesHenvendelser();                      // leser UTEN lås
//     $henvendelser[] = [
//         'fra'       => $epost,
//         'emne'      => $emne,
//         'melding'   => $melding,
//         'opprettet' => date('Y-m-d H:i'),
//     ];
//
//     $mappe = dirname(HENVENDELSER_FIL);
//     if (!is_dir($mappe)) {
//         mkdir($mappe, 0777, true);
//     }
//
//     return file_put_contents(
//         HENVENDELSER_FIL,
//         json_encode($henvendelser, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
//         LOCK_EX                                              // låser bare skrivingen
//     ) !== false;
// }
