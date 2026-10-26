<?php
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Profil | SpillKrasj';
$aktivSide = 'profil';

$faner = [
    'profil' => 'Profil',
    'passord' => 'Passord',
    'varsler' => 'Varsler',
];

$aktivFane = tekst($_GET, 'fane');
if (!array_key_exists($aktivFane, $faner)) {
    $aktivFane = 'profil';
}

$initialer = mb_strtoupper(mb_substr($bruker['brukernavn'], 0, 2));

$feil = [];
$toast = null;

$varsler = [
    'svar' => ['tekst' => 'E-postvarsling ved svar på ticket', 'pa' => true],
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
        if (mb_strlen($passord) < PASSORD_MIN) {
            $feil[] = 'Passordet må være minst ' . PASSORD_MIN . ' tegn.';
        } elseif (strlen($passord) > PASSORD_MAKS) {
            $feil[] = 'Passordet er for langt.';
        } elseif (svaktPassord($passord, $bruker['epost'])) {
            $feil[] = 'Passordet kan ikke inneholde e-posten din eller "spillkrasj".';
        } elseif (trim($passord) === '') {
            $feil[] = 'Passord kan ikke bare være mellomrom';
        }
        if ($passord !== $bekreftPassord) {
            $feil[] = 'Passordene er ikke like.';
        }
        if ($passord === $naavaerendePassord) {
            $feil[] = 'Det nye passordet må være forskjellig fra det nåværende.';
        }

        if (empty($feil)) {
            $_SESSION['passord'] = password_hash($passord, PASSWORD_ARGON2ID);
            $toast = toast('Passord oppdatert!', 'Ditt passord har blitt endret.');
        }
    } elseif ($handling === 'fjernspill') {
        $fjernId = tekst($_POST, 'spillid');
        $spillIder = brukerensSpillIder();

        if (count($spillIder) <= 1) {
            $feil[] = 'Du må ha minst ett favorittspill.';
        } elseif (!in_array($fjernId, $spillIder, true)) {
            $feil[] = 'Dette spillet ligger ikke blant favorittene dine.';
        } else {
            $_SESSION['spill'] = array_values(array_diff($spillIder, [$fjernId]));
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

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/profil.php';
require __DIR__ . '/visning/footer.php';
