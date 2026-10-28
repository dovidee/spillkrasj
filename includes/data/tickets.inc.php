<?php
/**
 * Testsaker til databasen kommer.
 *
 * Det andre bildevedlegget i den første saken er en XSS-test, som skal
 * vises som tekst.
 *
 * @since 2.0.0
 * @return array<int, array{id: int, spill: string, tittel: string,
 *     beskrivelse: string, status: string, opprettet: string,
 *     alvorlighetsgrad: string, ulest: bool, vedleggDMP: string[],
 *     vedleggBILDE: string[]}>
 */
return [
    [
        'id'               => 1,
        'spill'            => 'r6s',
        'tittel'           => 'Rainbow Six Siege krasjer ved oppstart',
        'beskrivelse'      => "Jeg har problemer med å starte Rainbow Six Siege. Spillet krasjer umiddelbart etter at jeg trykker på 'Start'. Jeg har prøvd å reinstallere spillet, men problemet vedvarer. Kan dere hjelpe meg med å løse dette problemet?",
        'status'           => 'Åpen/Utkast',
        'opprettet'        => '2024-06-01 10:30:00',
        'alvorlighetsgrad' => 'Høy',
        'ulest'            => true,
        'vedleggDMP'       => ['RainbowSix.exe.1234.dmp', 'RainbowSix.exe.5678.dmp'],
        'vedleggBILDE'     => ['skjermbilde1.png', "<img src=x onerror=alert(window.location='https://uia.no')>"],
    ],
    [
        'id'               => 2,
        'spill'            => 'runelite',
        'tittel'           => 'RuneLite krasjer ved oppstart',
        'beskrivelse'      => 'RuneLite vil ikke starte på min datamaskin. Jeg har prøvd å oppdatere Java og reinstallere RuneLite flere ganger, men det hjelper ikke. Kan dere gi meg noen tips for å få det til å fungere?',
        'status'           => 'Åpen',
        'opprettet'        => '2024-06-01 10:30:00',
        'alvorlighetsgrad' => 'Høy',
        'ulest'            => true,
        'vedleggDMP'       => ['RuneLite.exe.1234.dmp', 'RuneLite.exe.5678.dmp'],
        'vedleggBILDE'     => ['skjermbilde1.png', 'skjermbilde2.png'],
    ],
];
