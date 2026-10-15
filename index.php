<?php
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Hovedside | SpillKrasj';
$aktivSide = 'hovedside';
$visHero = true;

$tickets = hentTickets();
$sisteTickets = array_slice($tickets, 0, 2);
$spill = hentBrukerensSpill();

$antallUleste = antallUleste($tickets);
$rolle = ucfirst($bruker['rolle']);
$medlemSiden = date('d.m.Y', strtotime($bruker['opprettet']));
$spillnavn = implode(', ', array_column($spill, 'tittel'));
$antallBrukere = count($brukere);
$sprint = gjeldendeSprint();

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/index.php';
require __DIR__ . '/visning/footer.php';
