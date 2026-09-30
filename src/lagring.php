<?php
// Leser og skriver JSON-filene i data/ til vi har en database.
//
// Hvorfor lås: to personer kan sende inn en henvendelse i samme øyeblikk. Uten lås leser
// begge den gamle filen, legger til sin egen melding og skriver tilbake. Den som skriver
// sist vinner, og meldingen til den andre forsvinner. Derfor holder vi låsen hele veien
// fra vi leser filen til vi har skrevet den ferdig.
//
// MIDLERTIDIG FORKLARING (fjernes senere): race condition i den gamle koden med LOCK_EX.
// Gammel kode:  $liste = json_decode(file_get_contents($fil));            // leser UTEN lås
//               $liste[] = $ny;
//               file_put_contents($fil, json_encode($liste), LOCK_EX);    // låser bare selve skrivingen
// LOCK_EX beskytter bare skrivingen, ikke tiden mellom lesing og skriving. To problemer:
//   1. To innsendinger leser samme gamle liste, begge legger til sin, og den siste som skriver
//      sletter den andres melding.
//   2. file_put_contents tømmer filen før den skriver. En som leser akkurat da får en tom eller
//      halv fil, json_decode gir null, listen blir [], og ALLE gamle henvendelser skrives over.
// Testet 30.09.2026 med 100 samtidige innsendinger, tre runder:
//   gammel kode (LOCK_EX): 16, 31 og 10 av 100 lagret
//   endreJson() under:     100, 100 og 100 av 100 lagret
//
// Hvorfor LOCK_NB: vanlig flock(LOCK_EX) står og venter så lenge noen andre holder låsen.
// Med LOCK_NB får vi svar med en gang. Vi prøver da igjen noen få ganger, og gir opp med
// en feilmelding til brukeren i stedet for at siden henger.
// Kilde: https://www.php.net/manual/en/function.flock.php

const LAAS_FORSOK = 20;      // antall forsøk på å få låsen
const LAAS_PAUSE_MS = 50;    // pause mellom forsøkene, til sammen omtrent ett sekund

// $type er LOCK_SH (flere kan lese samtidig) eller LOCK_EX (bare én, for skriving).
function laasFil($fil, $type) {
    for ($forsok = 0; $forsok < LAAS_FORSOK; $forsok++) {
        if (flock($fil, $type | LOCK_NB, $opptatt)) {
            return true;
        }
        if (!$opptatt) {
            return false;    // feilet av en annen grunn enn at noen andre holder låsen
        }
        usleep(LAAS_PAUSE_MS * 1000);
    }
    return false;
}

// Gir innholdet som en liste, eller [] hvis filen mangler, er opptatt eller er ødelagt.
function lesJson($sti) {
    if (!is_file($sti)) {
        return [];
    }
    $fil = fopen($sti, 'r');
    if ($fil === false) {
        return [];
    }

    $innhold = '';
    if (laasFil($fil, LOCK_SH)) {
        $innhold = stream_get_contents($fil);
        flock($fil, LOCK_UN);
    }
    fclose($fil);

    $data = json_decode($innhold, true);
    return is_array($data) ? $data : [];
}

// Leser listen, lar $endring lage den nye listen, og skriver den tilbake, alt under samme lås.
// Gir false hvis filen var opptatt eller ikke kunne skrives, så siden kan si "prøv igjen".
function endreJson($sti, callable $endring) {
    $mappe = dirname($sti);
    if (!is_dir($mappe)) {
        mkdir($mappe, 0777, true);
    }

    // c+ lager filen hvis den mangler, men tømmer den ikke før vi har låsen (det ville 'w' gjort).
    $fil = fopen($sti, 'c+');
    if ($fil === false) {
        return false;
    }
    if (!laasFil($fil, LOCK_EX)) {
        fclose($fil);
        return false;
    }

    $data = json_decode(stream_get_contents($fil), true);
    $data = $endring(is_array($data) ? $data : []);

    ftruncate($fil, 0);
    rewind($fil);
    $skrevet = fwrite($fil, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    fflush($fil);

    flock($fil, LOCK_UN);
    fclose($fil);
    return $skrevet;
}
