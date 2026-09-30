<?php
// Tickets: listen over alle tickets, og mottak av skjemaet i "Ny ticket"-vinduet.
// Bare PHP her. HTML-en ligger i views/sider/tickets.php.
require_once __DIR__ . '/src/oppsett.php';
require __DIR__ . '/src/krev-innlogging.php';

$sidetittel = 'Tickets | SpillKrasj';
$aktivSide = 'tickets';

$feil = [];
$toast = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && tekst($_POST, 'handling') === 'ny') {
    $spillId = tekst($_POST, 'spill');
    $tittel = trim(tekst($_POST, 'tittel'));
    $beskrivelse = trim(tekst($_POST, 'beskrivelse'));

    // Samme regler som i skjemaet, fordi alt i HTML-en kan endres i nettleseren.
    if (!spillKanVelges($spillId)) {
        $feil[] = isset($spillKatalog[$spillId])
            ? $spillKatalog[$spillId]['tittel'] . ' er ikke utgitt ennå, så det kan ikke få tickets.'
            : 'Velg et spill fra listen.';
    }
    if ($tittel === '' || mb_strlen($tittel) > TITTEL_MAKS) {
        $feil[] = 'Tittelen må være mellom 1 og ' . TITTEL_MAKS . ' tegn.';
    }
    if ($beskrivelse === '' || mb_strlen($beskrivelse) > MELDING_MAKS) {
        $feil[] = 'Beskrivelsen må være mellom 1 og ' . MELDING_MAKS . ' tegn.';
    }

    if (empty($feil)) {
        if (lagreTicket($spillId, $tittel, $beskrivelse)) {
            // Send nettleseren videre, så en oppdatering av siden ikke sender skjemaet på nytt.
            header('Location: tickets.php?ny=lagret');
            exit;
        }
        $feil[] = 'Serveren er opptatt akkurat nå. Prøv igjen om et øyeblikk.';
    }

    $toast = toast('Ticket ikke sendt', 'Se feilmeldingen øverst på siden.', 'feil');
}

if (tekst($_GET, 'ny') === 'lagret') {
    $toast = toast('Ticket opprettet!', 'Saken er sendt til support.');
}

$tickets = hentTickets();
$antallTickets = count($tickets);   // tallet i menylinjen, oppdatert etter en ny ticket

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/sider/tickets.php';
require __DIR__ . '/views/layout/footer.php';
