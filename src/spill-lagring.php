<?php
// Favorittspillene lagres i en JSON-fil til vi har en database.
require_once __DIR__ . '/lagring.php';
require_once __DIR__ . '/data/spill-data.php';

define('SPILL_FIL', __DIR__ . '/../data/spill.json');

// Bare spill som finnes i katalogen OG er utgitt kan velges. GTA 6 vises, men kan ikke velges.
function spillKanVelges($id) {
    global $spillKatalog;
    return is_string($id) && isset($spillKatalog[$id]) && $spillKatalog[$id]['utgitt'];
}

// Tar bare vare på id-er som kan velges, uten duplikater.
// Tåler alt som kommer fra skjemaet eller filen, også lister inni listen.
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

function hentSpillIder() {
    return gyldigeSpillIder(lesJson(SPILL_FIL));
}

// Gir false hvis filen var opptatt, se src/lagring.php.
function lagreSpillIder(array $ider) {
    $gyldige = gyldigeSpillIder($ider);
    return endreJson(SPILL_FIL, function () use ($gyldige) {
        return $gyldige;
    });
}

// GAMMEL KODE MED RACE CONDITION, kommentert ut. Fjernes senere.
// Samme feil som i src/henvendelser.php: LOCK_EX låste bare skrivingen, mens hentSpillIder()
// leste uten lås. Mens filen ble skrevet kunne en annen side lese en tom fil og tro at brukeren
// ikke hadde noen spill. Se src/lagring.php for testen.
//
// function lagreSpillIder(array $ider) {
//     $gyldige = gyldigeSpillIder($ider);
//
//     $mappe = dirname(SPILL_FIL);
//     if (!is_dir($mappe)) {
//         mkdir($mappe, 0777, true);
//     }
//
//     return file_put_contents(SPILL_FIL, json_encode($gyldige, JSON_PRETTY_PRINT), LOCK_EX) !== false;   // låser bare skrivingen
// }

// Id-ene slått opp i katalogen, klare til visning.
function hentBrukerensSpill() {
    global $spillKatalog;

    $spill = [];
    foreach (hentSpillIder() as $id) {
        $spill[$id] = $spillKatalog[$id];
    }
    return $spill;
}
