<?php
// The public profile of a user, with the latest posts. Admin can ban the
// user from here.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$activePage = "";

// ----------------------------------- USER ------------------------------------
$profile = findUser(
    $pdo,
    "bruker_id",
    (int) inputText($_GET, "bruker_id")
);

if ($profile === false) {
    redirect("home.php");
}

$pageTitle = $profile["brukernavn"] . " | SpillKrasj";
$statusMessage = null;

// Only admin can ban, and nobody can ban themselves.
$canBan = hasRole(["admin"])
    && $profile["bruker_id"] !== $_SESSION["bruker_id"];

// ------------------------------- FORM HANDLING -------------------------------
// aktiv = 0 means banned. requireLogin() throws the user out on the next
// page load.
if ($_SERVER["REQUEST_METHOD"] === "POST" && $canBan
    && inputText($_POST, "handling") === "sperr") {
    $aktiv = 1;

    if ($profile["aktiv"]) {
        $aktiv = 0;
    }

    $stmt = $pdo->prepare(
        "UPDATE swx_brukere SET aktiv = ? WHERE bruker_id = ?"
    );
    $stmt->execute([$aktiv, $profile["bruker_id"]]);

    redirect("user.php?bruker_id=" . $profile["bruker_id"]
        . "&message=updated");
}

if (inputText($_GET, "message") === "updated") {
    $statusMessage = statusMessage("Bruker oppdatert", "Endringen er lagret.");
}

// --------------------------------- PAGE DATA ---------------------------------
$posts = userPosts($pdo, $profile["bruker_id"]);

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/user.inc.php";
require __DIR__ . "/views/footer.inc.php";
