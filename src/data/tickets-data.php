<?php
// Testtickets til vi har en database. Nye tickets lagres i data/tickets.json (se src/tickets-lagring.php).
// Det andre bildenavnet i ticket 1 er med vilje en XSS-test: det skal vises som tekst, ikke kjøres.
$testTickets = [
    [
        'id' => 1,
        'spill' => 'r6s',
        'tittel' => 'Rainbow Six Siege krasjer ved oppstart',
        'beskrivelse' => "Jeg har problemer med å starte Rainbow Six Siege. Spillet krasjer umiddelbart etter at jeg trykker på 'Start'. Jeg har prøvd å reinstallere spillet, men problemet vedvarer. Kan dere hjelpe meg med å løse dette problemet?",
        'status' => 'Åpen/Draft',
        'opprettet' => '2024-06-01 10:30:00',
        'alvorlighetsgrad' => 'Høy',
        'ulest' => true,
        'vedleggDMP' => ['RainbowSix.exe.1234.dmp', 'RainbowSix.exe.5678.dmp'],
        'vedleggBILDE' => ['screenshot1.png', "<img src=x onerror=alert(window.location='https://uia.no')>"],
    ],
    [
        'id' => 2,
        'spill' => 'runelite',
        'tittel' => 'RuneLite krasjer ved oppstart',
        'beskrivelse' => 'RuneLite vil ikke starte på min datamaskin. Jeg har prøvd å oppdatere Java og reinstallere RuneLite flere ganger, men det hjelper ikke. Kan dere gi meg noen tips for å få det til å fungere?',
        'status' => 'Åpen',
        'opprettet' => '2024-06-01 10:30:00',
        'alvorlighetsgrad' => 'Høy',
        'ulest' => true,
        'vedleggDMP' => ['RuneLite.exe.1234.dmp', 'RuneLite.exe.5678.dmp'],
        'vedleggBILDE' => ['screenshot1.png', 'screenshot2.png'],
    ],
];
