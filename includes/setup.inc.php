<?php
// Lastes først. Bare OBJEKTER må endres når PDO kommer i sprint 4.
// Krever includes/config.local.inc.php (se README).

// ------------------------------ FEILHÅNDTERING -------------------------------
// Først, så den også gjelder feil i sesjonen og filene under.
require_once __DIR__ . '/error-handling.inc.php';

// ---------------------------------- SESJON -----------------------------------
// Må settes før session_start(), ellers ignoreres den.
// HttpOnly skjuler informasjonskapselen for sesjonen for JavaScript, så
// XSS ikke kan lese den fra document.cookie.
session_set_cookie_params(['httponly' => true]);
session_start();

// ----------------------------------- FILER -----------------------------------
require_once __DIR__ . '/config.local.inc.php';
require_once __DIR__ . '/functions.inc.php';
require_once __DIR__ . '/classes/user.lib.php';
require_once __DIR__ . '/classes/ticket-source.lib.php';
require_once __DIR__ . '/classes/game-catalog.lib.php';

// --------------------------------- OBJEKTER ----------------------------------
// Laster inn rådata direkte fra datafilene.
$spillKatalog = new Spillkatalog(require __DIR__ . '/data/games.inc.php');
$sakKilde = new SakKilde(require __DIR__ . '/data/tickets.inc.php');

// Den eneste testbrukeren (admin) til databasen kommer.
$testBrukere = require __DIR__ . '/data/users.inc.php';
$bruker = new Bruker(
    $testBrukere[0]['brukernavn'],
    $testBrukere[0]['epost'],
    $_SESSION['passord'] ?? $testBrukere[0]['passord'],
    $_SESSION['omMeg'] ?? $testBrukere[0]['omMeg'],
    $testBrukere[0]['rolle'],
    $testBrukere[0]['opprettet'],
    $_SESSION['spill'] ?? $testBrukere[0]['spill'],
);

// ----------------------------------- CSRF ------------------------------------
// Mot CSRF, se erGyldigEngangskode(). Bare POST sjekkes, fordi bare POST skal endre
// noe. Engangskoden ligger i skjemaet og aldri i URL-en, der det kunne
// lekket via Referer-feltet i HTTP-hodet.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && !erGyldigEngangskode(hentTekst($_POST, 'csrf'))
) {
    http_response_code(403);
    exit('Skjemaet er utløpt eller kom fra en annen side. '
        . 'Gå tilbake, last siden på nytt og prøv igjen.');
}

// Ny engangskode etter hver POST, så en brukt engangskode ikke kan sendes
// på nytt.
// bin2hex(), fordi rå byte ofte ikke er gyldig UTF-8 for sikreTekst().
if (!isset($_SESSION['csrf']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// -------------------------------- INNLOGGING ---------------------------------
// Innloggingen lagres i sesjonen, så den gjelder på alle sider.
$loggetInn = isset($_SESSION['loggetInn']);

// ----------------------------------- MENY ------------------------------------
// Regnes ut her fordi menyen på alle sider viser antallet.
$antallSaker = count($sakKilde->hentSaker());
