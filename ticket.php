<?php
// One ticket as a forum thread. The first post is the full description,
// the rest are replies from the user, staff and the bot.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$activePage = "tickets";

// ---------------------------------- TICKET -----------------------------------
// (int) turns everything that is not a number into 0, which finds nothing.
$tickets = findTickets($pdo, [
    "sak_id" => (int) inputText($_GET, "sak_id"),
]);

// Standard users can only open their own tickets.
if (empty($tickets) || (!isStaff()
    && $tickets[0]["bruker_id"] !== $_SESSION["bruker_id"])) {
    redirect("tickets.php");
}

$ticket = $tickets[0];
$pageTitle = "Sak #" . $ticket["sak_id"] . " | SpillKrasj";

// ---------------------------------- ACCESS -----------------------------------
$isOwner = $ticket["bruker_id"] === $_SESSION["bruker_id"];
$isClosed = $ticket["status"] === "lukket";

// Staff can always reply. The owner can reply while the ticket is open
// and not locked, and can reopen a closed ticket that is not locked.
$canReply = isStaff() || ($isOwner && !$isClosed && !$ticket["laast"]);
$canReopen = $isOwner && $isClosed && !$ticket["laast"];

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require __DIR__ . "/includes/ticket-actions.inc.php";
}

if (inputText($_GET, "message") === "updated") {
    $statusMessage = statusMessage("Sak oppdatert", "Endringene er lagret.");
}

// --------------------------------- PAGE DATA ---------------------------------
$posts = ticketPosts($pdo, $ticket["sak_id"]);
$assignees = ticketAssignees($pdo, $ticket["sak_id"]);
$canEscalate = canEscalate($assignees);
$staffUsers = [];

if (isStaff()) {
    $staffUsers = staffUsers($pdo);
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/ticket.inc.php";
require __DIR__ . "/views/footer.inc.php";
