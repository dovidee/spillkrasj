<?php
// Profil med tre faner: profil, passord og varsler. Her kan man også fjerne favorittspill.
// Bare PHP her. HTML-en ligger i views/sider/profil.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/krev-innlogging.php';

$sidetittel = 'Profil | SpillKrasj';
$aktivSide = 'profil';

// Bare disse fanene finnes. Alt annet i ?fane= gir profil-fanen.
$faner = [
    'profil'  => 'Profil',
    'passord' => 'Passord',
    'varsler' => 'Varsler',
];

$aktivFane = tekst($_GET, 'fane');
if (!array_key_exists($aktivFane, $faner)) {
    $aktivFane = 'profil';
}

$initialer = strtoupper(substr($bruker['brukernavn'], 0, 2));

$feil = [];
$toast = null;

// Varslene lagres ikke ennå (se README, Gjenstår). Begge er på til brukeren endrer dem.
$varsler = [
    'svar'    => ['tekst' => 'E-postvarsling ved svar på ticket', 'pa' => true],
    'analyse' => ['tekst' => 'Varsle når krasjdump er analysert', 'pa' => true],
];

if (tekst($_GET, 'spill') === 'lagret') {
    $toast = toast('Spill lagret', 'Spillene dine er oppdatert.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handling = tekst($_POST, 'handling');

    if ($handling === 'profil') {
        $epost = trim(tekst($_POST, 'epost'));
        $bio = trim(tekst($_POST, 'bio'));

        if (!gyldigEpost($epost)) {
            $feil[] = 'Ugyldig e-postadresse.';
        }
        if (mb_strlen($bio) > BIO_MAKS) {
            $feil[] = 'Bio kan ikke være lengre enn ' . BIO_MAKS . ' tegn.';
        }

        $bruker['epost'] = $epost;
        $bruker['bio'] = $bio;

        if (empty($feil)) {
            $toast = toast('Endringer lagret!', 'Profilen er oppdatert.');
        }
    } elseif ($handling === 'passord') {
        $naavaerendePassord = tekst($_POST, 'naavaerendepassord');
        $passord = tekst($_POST, 'passord');
        $bekreftPassord = tekst($_POST, 'bekreftpassord');

        if (!riktigPassord($naavaerendePassord)) {
            $feil[] = 'Nåværende passord er feil.';
        }
        if (strlen($passord) < 8) {
            $feil[] = 'Passordet må være minst 8 tegn.';
        } elseif (strlen($passord) > PASSORD_MAKS) {
            $feil[] = 'Passordet er for langt.';
        }
        if ($passord !== $bekreftPassord) {
            $feil[] = 'Passordene er ikke like.';
        }
        if ($passord === $naavaerendePassord) {
            $feil[] = 'Det nye passordet må være forskjellig fra det nåværende.';
        }

        if (empty($feil)) {
            $toast = toast('Passord oppdatert!', 'Ditt passord har blitt endret.');
        }
    } elseif ($handling === 'fjernspill') {
        $fjernId = tekst($_POST, 'spillid');
        $spillIder = hentSpillIder();

        if (count($spillIder) <= 1) {
            $feil[] = 'Du må ha minst ett favorittspill.';
        } elseif (!in_array($fjernId, $spillIder, true)) {
            $feil[] = 'Dette spillet ligger ikke blant favorittene dine.';
        } elseif (!lagreSpillIder(array_diff($spillIder, [$fjernId]))) {
            $feil[] = 'Serveren er opptatt akkurat nå. Prøv igjen om et øyeblikk.';
        } else {
            $toast = toast('Spill fjernet', $spillKatalog[$fjernId]['tittel'] . ' er fjernet fra kontoen din.');
        }
    } elseif ($handling === 'varsler') {
        foreach ($varsler as $nokkel => $varsel) {
            $varsler[$nokkel]['pa'] = isset($_POST['varsler'][$nokkel]);
        }
        $toast = toast('Varsler lagret', 'Dine preferanser er oppdatert.');
    }
}

$spill = hentBrukerensSpill();
$rolle = ucfirst($bruker['rolle']);
$medlemSiden = date('d.m.Y', strtotime($bruker['opprettet']));

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/profil.php';
require __DIR__ . '/views/layout/footer.php';
