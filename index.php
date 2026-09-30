<?php
// Hovedside: 3D-heroen, statistikk, siste krasj-rapporter og spillene dine.
// Bare PHP her. HTML-en ligger i views/sider/index.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/krev-innlogging.php';

$sidetittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visHero = true;    // 3D-heroen vises bare her, se views/layout/header.php

$tickets = hentTickets();
$sisteTickets = array_slice($tickets, 0, 2);
$spill = hentBrukerensSpill();

// Tallene på de fire kortene.
$antallUleste = antallUleste($tickets);
$rolle = ucfirst($bruker['rolle']);
$medlemSiden = date('d.m.Y', strtotime($bruker['opprettet']));
$spillnavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($brukere);
$sprint = gjeldendeSprint();    // regnes ut fra datoen, se src/config.php

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/index.php';
require __DIR__ . '/views/layout/footer.php';
