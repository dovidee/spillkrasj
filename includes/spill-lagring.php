<?php
// Favorittspillene lagres i en JSON-fil til vi har en database.
require_once __DIR__ . '/spill-data.php';

define('SPILL_FIL', __DIR__ . '/../data/spill.json');

function hentSpillIder() {
    global $spillKatalog;

    if (!is_file(SPILL_FIL)) {
        return [];
    }
    $ider = json_decode(file_get_contents(SPILL_FIL), true);
    if (!is_array($ider)) {
        return [];
    }
    // Ta bare vare på id-er som fortsatt finnes i katalogen.
    return array_values(array_intersect($ider, array_keys($spillKatalog)));
}

function lagreSpillIder(array $ider) {
    global $spillKatalog;

    $gyldige = array_values(array_unique(array_intersect($ider, array_keys($spillKatalog))));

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
