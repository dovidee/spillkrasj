<?php
/**
 * Lastes først på hver side.
 *
 * Slår på feilhåndteringen, starter sesjonen, laster konfigurasjonen,
 * funksjonene og klassene, lager objektene sidene bruker, stopper POST uten
 * gyldig CSRF-engangskode og lager en ny.
 *
 * Objektene lages bare her og får dataene gjennom konstruktøren. Sidene
 * bruker grensesnittene BrukerKilde og SakKilde, så i sprint 4 er det bare
 * linjene under OBJEKTER som må endres for å bruke PDO.
 *
 * Forutsetter at includes/config.local.inc.php finnes (se README).
 *
 * @since 2.0.0
 */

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
// Grensesnittene før klassene som følger dem.
require_once __DIR__ . '/config.local.inc.php';
require_once __DIR__ . '/functions.inc.php';
require_once __DIR__ . '/classes/user-source.lib.php';
require_once __DIR__ . '/classes/ticket-source.lib.php';
require_once __DIR__ . '/classes/user.lib.php';
require_once __DIR__ . '/classes/test-user-source.lib.php';
require_once __DIR__ . '/classes/test-ticket-source.lib.php';
require_once __DIR__ . '/classes/game-catalog.lib.php';
require_once __DIR__ . '/classes/csrf.lib.php';
require_once __DIR__ . '/classes/auth.lib.php';
require_once __DIR__ . '/classes/reset-link.lib.php';

// --------------------------------- OBJEKTER ----------------------------------
// Datafilene returnerer matrisen sin, så den bare finnes i objektet.
$innlogging = new Innlogging($_SESSION);
$csrf = new Csrf($_SESSION);
$spillKatalog = new Spillkatalog(require __DIR__ . '/data/games.inc.php');
$brukerKilde = new TestBrukerKilde(
    require __DIR__ . '/data/users.inc.php',
    $_SESSION
);
$sakKilde = new TestSakKilde(
    require __DIR__ . '/data/tickets.inc.php',
    $_SESSION
);
// 60 sek for testing, skal være 900.
$tilbakestillingslenke = new Tilbakestillingslenke(
    HEMMELIG_NOKKEL,
    NETTSTED_URL,
    60
);

// Den eneste testbrukeren (admin) til databasen kommer.
$bruker = $brukerKilde->brukere[0];

// ----------------------------------- CSRF ------------------------------------
// Mot CSRF, se csrf.lib.php. Bare POST sjekkes, fordi bare POST skal endre
// noe. Engangskoden ligger i skjemaet og aldri i URL-en, der det kunne
// lekket via Referer-feltet i HTTP-hodet.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && !$csrf->erGyldigEngangskode(hentTekst($_POST, 'csrf'))
) {
    http_response_code(403);
    exit('Skjemaet er utløpt eller kom fra en annen side. '
        . 'Gå tilbake, last siden på nytt og prøv igjen.');
}

// Ny engangskode etter hver POST, så en brukt engangskode ikke kan sendes
// på nytt.
if ($csrf->engangskode === '' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf->lagNyEngangskode();
}

// ----------------------------------- MENY ------------------------------------
// Regnes ut her fordi menyen på alle sider viser antallet.
$antallSaker = count($sakKilde->saker);
