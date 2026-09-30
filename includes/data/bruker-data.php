<?php
// Midlertidig "database" med en testbruker. Byttes ut når vi kobler på MySQL.
// Passordet ligger i klartekst med vilje så lenge dette bare er en testkonto,
// det blir password_hash() / password_verify() når brukerne kommer i databasen.
$brukere = [
    [
        'brukernavn' => 'test',
        'epost'      => 'test@spillkrasj.no',
        'passord'    => 'spillkrasjtesting',
        'bio'        => '',
        'rolle'      => 'admin',
        'opprettet'  => '2026-09-23',
        'spill'      => ['r6s'],    // favorittspillene, id-ene fra includes/data/spill-data.php
    ],
];

// Den innloggede brukeren. Det finnes bare en til vi har ekte innlogging.
$bruker = $brukere[0];

// Passordet tilbakestillpassord.php later som den setter. Godtas også ved innlogging
// slik at flyten henger sammen før vi har et sted å lagre nye passord.
$standardPassord = 'spillkrasjdefault';
