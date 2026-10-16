<?php
// Separasjon av ansvar, hver side i roten er en sidekontroller som tar imot forespørselen, sjekker skjemaet og bestemmer hva som skal vises.
// Template view er i /visning/*.php, mens denne filen er sidekontrolleren. 

// Apache åpner filen som står i DirectoryIndex (httpd.conf) når man går til mappen.
// Denne filen har ansvar for:
// 1. Oppsett (oppsett.php) og autorisering (krev-innlogging.php)
// 2. Sideinnstillinger (header.php)
// 3. Bruker (opprettet dato, joiner spillnavn)
// 4. Visning (sandwich: header, body, footer)
// ------------------------------ OPPSETT OG AUTORISERING ------------------------------
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

// ------------------------------ SIDEINNSTILLINGER  ------------------------------
$sidetittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visHero = true;

// ------------------------------ BRUKER ------------------------------
$tickets = hentTickets();
$sisteTickets = array_slice($tickets, 0, 2);
$spill = hentBrukerensSpill();

$antallUleste = antallUleste($tickets);
$rolle = ucfirst($bruker['rolle']);

// strtotime() gir Unix timestamp, date() viser den som 23.09.2026.
$medlemSiden = date('d.m.Y', strtotime($bruker['opprettet']));
// ['Rainbow Six Siege', ...] blir 'Rainbow Six Siege, RuneLite'
$spillnavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($brukere);

// ------------------------------ VISNING ------------------------------
// header() (redirect) må kjøres før HTML sendes, derfor kommer visningen sist.
require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/index.php';
require __DIR__ . '/visning/footer.php';
