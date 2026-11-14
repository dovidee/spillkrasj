<?php
// Receipt after the contact form has been sent.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Takk | SpillKrasj";
$activePage = "contact";

// --------------------------------- PAGE DATA ---------------------------------
// Without a sent message there is nothing to say thanks for.
if (!isset($_SESSION["last_contact"])) {
    redirect("contact.php");
}

$emne = $_SESSION["last_contact"];
$backUrl = "login.php";

if (isLoggedIn()) {
    $backUrl = "home.php";
}

$statusMessage = statusMessage(
    "Melding sendt",
    "Vi har mottatt henvendelsen din."
);

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/confirmation.inc.php";
require __DIR__ . "/views/footer.inc.php";
