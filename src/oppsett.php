<?php
// Tas med først på hver side. Laster alt sidene deler, i riktig rekkefølge,
// så hver side bare trenger én linje. Ingen HTML skrives ut her, så redirect
// og setcookie virker fortsatt etterpå.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funksjoner.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/spill-lagring.php';    // spillene trengs i "Ny ticket"-vinduet på alle sider
require_once __DIR__ . '/tickets-lagring.php';

// Tallet ved "Tickets" i menylinjen.
$antallTickets = count(hentTickets());
