<?php
// Må settes før sesjonen starter, ellers blir den ignorert.
// Med HttpOnly, om en angriper prøver å stjele sesjonscookien via XSS med fetch(), så finnes den ikke i document.cookie.
session_set_cookie_params(['httponly' => true]);
session_start();

require_once __DIR__ . '/config.local.php';
require_once __DIR__ . '/funksjoner.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data/spill-data.php';
require_once __DIR__ . '/data/tickets-data.php';

// For mer om CSRF, se funksjoner.php.
// Sjekker om forespørselen er POST, fordi GET kan lekke sensitiv data via Referer header, hvis brukeren trykker en lenke.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !gyldigCsrf()) {
    http_response_code(403);
    exit('Skjemaet er utløpt eller kom fra en annen side. Gå tilbake, last siden på nytt og prøv igjen.');
}

// random_bytes(32) gir 10^77 mulige verdier, det er 10^80 atomer i universet.
// Rå bytes er sjelden gyldig UTF-8, og da gir htmlentities() i csrfFelt() en tom streng i det skjulte feltet.
// bin2hex() returnerer en ASCII-streng med 64 tegn, som er trygg i HTML, skjemaer og URL-er.
if (!isset($_SESSION['csrf']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$antallTickets = count(hentTickets());