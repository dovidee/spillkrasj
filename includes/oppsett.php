<?php
// Tas med først på hver side. Laster alt sidene deler, i riktig rekkefølge,
// så hver side bare trenger en linje. Ingen HTML skrives ut her, så redirect
// med header() virker fortsatt etterpå.
//
// Variabler hver side får herfra:
//   $bruker, $brukere      den innloggede brukeren og alle brukere (includes/data/bruker-data.php)
//   $loggetinn             true hvis $_SESSION['loggetinn'] er satt (includes/auth.php)
//   $spillKatalog          alle spillene som finnes (includes/data/spill-data.php)
//   $testTickets           testtickets (includes/data/tickets-data.php)
//   $antallTickets         tallet ved "Tickets" i menylinjen (under)
// $_SESSION husker innloggingen og det brukeren sender inn (tickets, henvendelser, favorittspill) til nettleseren lukkes.
// Må startes før noe HTML skrives ut. Byttes ut med database i sprint 4.
session_start();

require_once __DIR__ . '/funksjoner.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data/spill-data.php';    // spillene trengs i "Ny ticket"-vinduet på alle sider
require_once __DIR__ . '/data/tickets-data.php';

// CSRF-token: bare våre egne skjemaer kjenner det, så andre sider kan ikke sende inn for brukeren.
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Sjekkes her for alle skjemaer.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], tekst($_POST, 'csrf'))) {
    http_response_code(403);
    exit('Skjemaet er utløpt eller kom fra en annen side. Gå tilbake, last siden på nytt og prøv igjen.');
}

// Tallet ved "Tickets" i menylinjen.
$antallTickets = count(hentTickets());
