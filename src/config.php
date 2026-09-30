<?php
// Felles innstillinger for hele siden.

// Hvor bilder, CSS og JavaScript ligger, sett fra nettleseren.
// Relativ sti fordi alle sidene ligger i samme mappe. Da virker siden uansett hva mappen
// heter eller hvor den ligger i XAMPP.
// Brukes av views/layout/navbar-logo.php og views/layout/hero.php.
$heroAssets = 'assets/';

// Obligatoriske innleveringsfrister fra emnesiden. gjeldendeSprint() i src/funksjoner.php finner sprinten
// ut fra dagens dato, og den vises i merket på hovedsiden ("KRASJ-RAPPORT PORTAL SPRINT 2").
// Sprint 4 og 5 er frivillige og har samme frist som 3, så de kan ikke skilles ut fra datoen alene.
const SPRINT_FRISTER = [
    1 => '2026-09-18',
    2 => '2026-10-23',
    3 => '2026-11-26',
];
