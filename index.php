<?php
// Hovedside: 3D-heroen, statistikk, siste krasj-rapporter og spillene dine.
// Bare PHP her. HTML-en ligger i visning/sider/index.php.
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visHero = true;    // 3D-heroen vises bare her, se visning/header.php

$tickets = hentTickets();
$sisteTickets = array_slice($tickets, 0, 2);
$spill = hentBrukerensSpill();

// Tallene på de fire kortene.
$antallUleste = antallUleste($tickets);
$rolle = ucfirst($bruker['rolle']);
$medlemSiden = date('d.m.Y', strtotime($bruker['opprettet']));
$spillnavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($brukere);
$sprint = gjeldendeSprint();    // regnes ut fra datoen, se includes/funksjoner.php

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/index.php';
require __DIR__ . '/visning/footer.php';
