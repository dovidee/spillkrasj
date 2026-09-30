<?php
// Favorittspillene lagres i en JSON-fil til vi har en database.
require_once __DIR__ . '/spill-data.php';

define('SPILL_FIL', __DIR__ . '/../data/spill.json');

// Tar bare vare på id-er som er tekst og finnes i katalogen, uten duplikater.
// Tåler alt som kommer fra skjemaet eller filen, også lister inni listen.
function gyldigeSpillIder(array $ider) {
    global $spillKatalog;

    $tekstIder = array_filter($ider, 'is_string');
    return array_values(array_unique(array_intersect($tekstIder, array_keys($spillKatalog))));
}

function hentSpillIder() {
    if (!is_file(SPILL_FIL)) {
        return [];
    }
    $ider = json_decode(file_get_contents(SPILL_FIL), true);
    if (!is_array($ider)) {
        return [];
    }
    return gyldigeSpillIder($ider);
}

function lagreSpillIder(array $ider) {
    $gyldige = gyldigeSpillIder($ider);

    $mappe = dirname(SPILL_FIL);
    if (!is_dir($mappe)) {
        mkdir($mappe, 0777, true);
    }

    return file_put_contents(SPILL_FIL, json_encode($gyldige, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

// Id-ene slått opp i katalogen, klare til visning.
function hentBrukerensSpill() {
    global $spillKatalog;

    $spill = [];
    foreach (hentSpillIder() as $id) {
        $spill[$id] = $spillKatalog[$id];
    }
    return $spill;
}
