<?php
require_once __DIR__ . '/includes/oppsett.php';
require __DIR__ . '/includes/krev-innlogging.php';

$sidetittel = 'Tickets | SpillKrasj';
$aktivSide = 'tickets';

$feil = [];
$toast = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && tekst($_POST, 'handling') === 'ny') {
    $spillId = tekst($_POST, 'spill');
    $tittel = trim(tekst($_POST, 'tittel'));
    $beskrivelse = trim(tekst($_POST, 'beskrivelse'));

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
        $_SESSION['tickets'][] = [
            'id'               => max(array_column(hentTickets(), 'id')) + 1,
            'spill'            => $spillId,
            'tittel'           => $tittel,
            'beskrivelse'      => $beskrivelse,
            'status'           => 'Åpen',
            'opprettet'        => date('Y-m-d H:i:s'),
            'alvorlighetsgrad' => 'Middels',
            'ulest'            => false,
            'vedleggDMP'       => [],
            'vedleggBILDE'     => [],
        ];
        header('Location: tickets.php?ny=lagret');
        exit;
    }

    $toast = toast('Ticket ikke sendt', 'Se feilmeldingen øverst på siden.', 'feil');
}

if (tekst($_GET, 'ny') === 'lagret') {
    $toast = toast('Ticket opprettet!', 'Saken er sendt til support.');
}

$tickets = hentTickets();

require __DIR__ . '/visning/header.php';
require __DIR__ . '/visning/sider/tickets.php';
require __DIR__ . '/visning/footer.php';
