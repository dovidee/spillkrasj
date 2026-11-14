<?php
// Without a game in the address the page shows the games to pick from.
// With a game it shows the tickets for that game, and staff get KrasjQL.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Saker | SpillKrasj";
$activePage = "tickets";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
// The KrasjQL command that is shown in the search box.
$query = inputText($_GET, "q");

// The alias in the address picks the game, tickets.php?spill=r6.
$games = allGames($pdo);
$game = findGame($pdo, inputText($_GET, "spill"));

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $handling = inputText($_POST, "handling");

    if ($handling === "ny") {
        require __DIR__ . "/includes/new-ticket.inc.php";
    }

    if ($handling === "krasjql" && $game !== false && isStaff()) {
        require __DIR__ . "/includes/krasjql.inc.php";

        // A click on an example sends that command, otherwise the text
        // field is used.
        $query = inputText($_POST, "example");

        if ($query === "") {
            $query = mb_trim(inputText($_POST, "q"));
        }

        $errors = runKrasjql($pdo, $query, $game);
    }
}

if (inputText($_GET, "message") === "updated") {
    $statusMessage = statusMessage(
        "Sak oppdatert",
        "Statusen er endret med KrasjQL."
    );
}

// --------------------------------- PAGE DATA ---------------------------------
$tickets = [];

if ($game !== false) {
    $filters = ["spill_id" => $game["spill_id"]];

    // Standard users only ever see their own reports.
    if (!isStaff()) {
        $filters["bruker_id"] = $_SESSION["bruker_id"];
    }

    // KrasjQL puts the filter in the address as feilkode and status.
    if (inputText($_GET, "feilkode") !== "") {
        $filters["feilkode"] = inputText($_GET, "feilkode");
    }

    if (in_array(inputText($_GET, "status"), STATUSES, true)) {
        $filters["status"] = inputText($_GET, "status");
    }

    $tickets = findTickets($pdo, $filters);

    // The assigned staff for each ticket in the list.
    foreach ($tickets as $index => $ticket) {
        $tickets[$index]["ansvarlige"] = ticketAssignees(
            $pdo,
            $ticket["sak_id"]
        );
    }
}

// The popup for a new ticket is locked to the game on the page.
$lockedGame = $game;

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/tickets.inc.php";
require __DIR__ . "/views/footer.inc.php";
