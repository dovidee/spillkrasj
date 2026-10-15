<?php
session_start();

require_once __DIR__ . '/funksjoner.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data/spill-data.php';
require_once __DIR__ . '/data/tickets-data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], tekst($_POST, 'csrf')))) {
    http_response_code(403);
    exit('Skjemaet er utløpt eller kom fra en annen side. Gå tilbake, last siden på nytt og prøv igjen.');
}

if (!isset($_SESSION['csrf']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$antallTickets = count(hentTickets());
