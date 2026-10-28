<?php
/**
 * Alle spill som støttes, med spill-ID som nøkkel.
 *
 * Spill som ikke er utgitt, har utgitt false og datoen i kommer.
 *
 * @since 2.0.0
 * @return array<string, array{tittel: string, bilde: string, utgitt: bool,
 *     kommer?: string}>
 */
return [
    'r6s' => [
        'tittel' => 'Rainbow Six Siege',
        'bilde'  => 'frontend/covers/r6s.webp',
        'utgitt' => true,
    ],
    'runelite' => [
        'tittel' => 'RuneLite',
        'bilde'  => 'frontend/covers/runelite.jpg',
        'utgitt' => true,
    ],
    'dbd' => [
        'tittel' => 'Dead by Daylight',
        'bilde'  => 'frontend/covers/dbd.webp',
        'utgitt' => true,
    ],
    'gta6' => [
        'tittel' => 'Grand Theft Auto VI',
        'bilde'  => 'frontend/covers/gta6.webp',
        'utgitt' => false,
        'kommer' => '19.11',
    ],
];
