<?php
/**
 * Testbrukeren til databasen kommer i sprint 4.
 *
 * @return array Testbrukeren, med brukernavn, e-post, passordets hashverdi,
 *     om meg, rolle, dato og spill.
 */

return [
    [
        'brukernavn' => 'test',
        'epost'      => 'admin@spillkrasj.no',
        // Generert med:
        // echo password_hash('nottheactualpassword', PASSWORD_ARGON2ID);
        // m=65536, hvert forsøk trenger 64 MB RAM, t=4 iterasjoner, og p=1
        // antall parallelle tråder per forsøk. Gjør det tregere å knekke
        // hashverdien hvis den lekker. m eller t kan økes når maskinvaren
        // blir raskere.
        'passord'    => '$argon2id$v=19$m=65536,t=4,p=1$dFh3eGNjallBYmRpazhETg$CGCLqZRg3tlNMhv6a/sGsdBSBKpKbxQRriNhKPStfmI',
        'omMeg'      => '',
        'rolle'      => 'admin',
        'opprettet'  => '2026-09-23',
        'spill'      => ['r6s'],
    ],
];
