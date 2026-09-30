<?php
// Spillene brukeren kan velge mellom. Id-ene er de samme som i heroen (views/layout/hero.php).
// 'utgitt' => false: spillet vises, men kan ikke velges eller få tickets før det er ute.
$spillKatalog = [
    'r6s' => [
        'tittel' => 'Rainbow Six Siege',
        'bilde'  => 'assets/covers/r6s.webp',
        'utgitt' => true,
    ],
    'runelite' => [
        'tittel' => 'RuneLite',
        'bilde'  => 'assets/covers/runelite.jpg',
        'utgitt' => true,
    ],
    'dbd' => [
        'tittel' => 'Dead by Daylight',
        'bilde'  => 'assets/covers/dbd.webp',
        'utgitt' => true,
    ],
    'gta6' => [
        'tittel'  => 'Grand Theft Auto VI',
        'bilde'   => 'assets/covers/gta6.webp',
        'utgitt'  => false,
        'kommer'  => '19.11',
    ],
];
