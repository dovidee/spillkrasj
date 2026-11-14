<?php
// One inbox for everything. Users and staff see their own notices, and
// T1, T2 and admin also see the messages from Kontakt oss.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Innboks | SpillKrasj";
$activePage = "inbox";

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && inputText($_POST, "handling") === "slett") {
    deleteInboxMessage(
        $pdo,
        (int) inputText($_POST, "innboks_id"),
        $_SESSION["bruker_id"],
        isStaff()
    );

    redirect("inbox.php");
}

// --------------------------------- PAGE DATA ---------------------------------
$messages = inboxMessages($pdo, $_SESSION["bruker_id"], isStaff());

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/inbox.inc.php";
require __DIR__ . "/views/footer.inc.php";
