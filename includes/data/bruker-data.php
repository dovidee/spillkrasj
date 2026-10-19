<?php
$brukere = [
    [
        'brukernavn' => 'test',
        'epost'      => 'admin@spillkrasj.no',
        // Generert med: echo password_hash('nottheactualpassword', PASSWORD_ARGON2ID);
        // m=65536, hvert forsøk trenger 64 MB RAM, t=4 iterasjoner, og p=1 antall parallelle tråder per forsøk.
        // Øker friksjon for offline cracking, og skaleres som hardware blir bedre. Kan øke m eller t.
        'passord'    => '$argon2id$v=19$m=65536,t=4,p=1$dFh3eGNjallBYmRpazhETg$CGCLqZRg3tlNMhv6a/sGsdBSBKpKbxQRriNhKPStfmI',
        'bio'        => '',
        'rolle'      => 'admin',
        'opprettet'  => '2026-09-23',
        'spill'      => ['r6s'],
    ],
];

// admin bruker, skapt i auth.php
$bruker = $brukere[0];