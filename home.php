<?php
// Front page. Fetches the data and loads the template from views/ last.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
require_once __DIR__ . "/includes/steam.inc.php";
requireLogin($pdo);

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Hovedside | SpillKrasj";
$activePage = "home";
$showHero = true;

// --------------------------------- PAGE DATA ---------------------------------
$user = findUser($pdo, "bruker_id", $_SESSION["bruker_id"]);
$userGames = userGames($pdo, $user["bruker_id"]);

// The popup for a new ticket lets the user pick between all games here.
$games = allGames($pdo);
$lockedGame = false;

// Standard users see their own reports, staff see the latest from
// everyone.
$filters = [];

if (!isStaff()) {
    $filters["bruker_id"] = $user["bruker_id"];
}

$recentTickets = array_slice(findTickets($pdo, $filters), 0, 3);

// The numbers about all tickets and users are only for staff.
$openTicketCount = 0;
$userCount = 0;

if (isStaff()) {
    $openTicketCount = openTicketCount($pdo);
    $stmt = $pdo->query("SELECT COUNT(*) FROM swx_brukere");
    $userCount = (int) $stmt->fetchColumn();
}

$heroGames = [];

foreach (gamesByRecentCrashes($pdo) as $game) {
    $errorCode = mostFrequentErrorCode($pdo, $game["spill_id"]);
    $game["feilkode"] = $errorCode["feilkode"] ?? null;
    $game["beskrivelse"] = $errorCode["beskrivelse"] ?? null;

    $game["spillere"] = null;
    $appId = STEAM_APP_IDS[$game["alias"]] ?? null;

    if ($appId !== null) {
        try {
            $game["spillere"] = currentPlayers($appId);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
        }
    }

    $heroGames[] = $game;
}

// ----------------------------------- VIEW ------------------------------------
// header() (redirect) must run before HTML is sent, so the view comes
// last.
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/home.inc.php";
require __DIR__ . "/views/footer.inc.php";
