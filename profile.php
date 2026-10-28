<?php
/**
 * Profilsiden med fanene profil, passord og varsler.
 *
 * Skjemaet sender handling, som bestemmer hva som endres: profil, passord,
 * fjernspill eller varsler.
 *
 * @since 2.0.0
 */

// ---------------------------------- OPPSETT ----------------------------------
require_once __DIR__ . '/includes/setup.inc.php';
require __DIR__ . '/includes/login-guard.inc.php';

// ----------------------------- SIDEINNSTILLINGER -----------------------------
$sideTittel = 'Profil | SpillKrasj';
$aktivSide = 'profil';

$faner = [
    'profil'  => 'Profil',
    'passord' => 'Passord',
    'varsler' => 'Varsler',
];

$aktivFane = hentTekst($_GET, 'fane');
$aktivFane = array_key_exists($aktivFane, $faner) ? $aktivFane : 'profil';

// ------------------------------- STARTVERDIER --------------------------------
$feil = [];
$statusmelding = null;

$varsler = [
    'svar'    => ['tekst' => 'E-postvarsling ved svar på en sak', 'pa' => true],
    'analyse' => ['tekst' => 'Varsle når krasjdump er analysert', 'pa' => true],
];

if (hentTekst($_GET, 'spill') === 'lagret') {
    $statusmelding = lagStatusmelding(
        'Spill lagret',
        'Spillene dine er oppdatert.'
    );
}

// ----------------------------- SKJEMABEHANDLING ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handling = hentTekst($_POST, 'handling');

    if ($handling === 'profil') {
        $epost = mb_trim(hentTekst($_POST, 'epost'));
        $omMeg = mb_trim(hentTekst($_POST, 'ommeg'));

        if (!erGyldigEpost($epost)) {
            $feil[] = 'Ugyldig e-postadresse.';
        }
        if (mb_strlen($omMeg) > OM_MEG_MAKS) {
            $feil[] = 'Om meg kan ikke være lengre enn ' . OM_MEG_MAKS
                . ' tegn.';
        }

        $bruker->epost = $epost;
        $bruker->omMeg = $omMeg;

        if (empty($feil)) {
            $statusmelding = lagStatusmelding(
                'Endringer lagret!',
                'Profilen er oppdatert.'
            );
        }
    } elseif ($handling === 'passord') {
        $naavaerendePassord = hentTekst($_POST, 'naavaerendepassord');
        $passord = hentTekst($_POST, 'passord');
        $bekreftPassord = hentTekst($_POST, 'bekreftpassord');

        if (!$bruker->erRiktigPassord($naavaerendePassord)) {
            $feil[] = 'Nåværende passord er feil.';
        }
        $feil = array_merge(
            $feil,
            finnPassordFeil($passord, $bekreftPassord, $bruker->epost)
        );
        if ($passord === $naavaerendePassord) {
            $feil[] = 'Det nye passordet må være forskjellig fra det '
                . 'nåværende.';
        }

        if (empty($feil)) {
            $bruker->byttPassord($passord);
            $brukerKilde->lagreBruker($bruker);
            $statusmelding = lagStatusmelding(
                'Passord oppdatert!',
                'Ditt passord har blitt endret.'
            );
        }
    } elseif ($handling === 'fjernspill') {
        $fjernId = hentTekst($_POST, 'spillid');
        $spillIder = $bruker->spillIder;

        if (count($spillIder) <= 1) {
            $feil[] = 'Du må ha minst ett favorittspill.';
        } elseif (!in_array($fjernId, $spillIder, true)) {
            $feil[] = 'Dette spillet ligger ikke blant favorittene dine.';
        } else {
            $bruker->spillIder = array_values(
                array_diff($spillIder, [$fjernId])
            );
            $brukerKilde->lagreBruker($bruker);
            $statusmelding = lagStatusmelding(
                'Spill fjernet',
                $spillKatalog->spill[$fjernId]['tittel']
                    . ' er fjernet fra kontoen din.'
            );
        }
    } elseif ($handling === 'varsler') {
        foreach ($varsler as $nokkel => $varsel) {
            $varsler[$nokkel]['pa'] = isset($_POST['varsler'][$nokkel]);
        }
        $statusmelding = lagStatusmelding(
            'Varsler lagret',
            'Dine preferanser er oppdatert.'
        );
    }
}

// --------------------------------- SIDEDATA ----------------------------------
$spill = $spillKatalog->hentSpill($bruker->spillIder);

// ---------------------------------- VISNING ----------------------------------
require __DIR__ . '/views/header.inc.php';
require __DIR__ . '/views/pages/profile.inc.php';
require __DIR__ . '/views/footer.inc.php';
