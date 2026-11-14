<?php
// The public profile of a user, with the latest posts. Admin can ban the
// user and change the role from here.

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

// The same answer for a profile that does not exist and one the user is
// not allowed to see, so counting bruker_id 1, 2, 3 reveals nothing.
if ($profile === false || !canSeeProfile($pdo, $profile)) {
    redirect("home.php");
}

$pageTitle = $profile["brukernavn"] . " | SpillKrasj";
$statusMessage = null;

// Only admin can ban and change roles, and nobody can do it to
// themselves.
$canManageUser = hasRole(["admin"])
    && $profile["bruker_id"] !== $_SESSION["bruker_id"];
$profileUrl = "user.php?bruker_id=" . $profile["bruker_id"];

// ------------------------------- FORM HANDLING -------------------------------
// sperret = 1 means banned. requireLogin() throws the user out on the next
// page load.
if ($_SERVER["REQUEST_METHOD"] === "POST" && $canManageUser
    && inputText($_POST, "handling") === "sperr") {
    $sperret = 1;

    if ($profile["sperret"]) {
        $sperret = 0;
    }

    $stmt = $pdo->prepare(
        "UPDATE swx_brukere SET sperret = ? WHERE bruker_id = ?"
    );
    $stmt->execute([$sperret, $profile["bruker_id"]]);

    $action = " opphevet sperringen av ";

    if ($sperret === 1) {
        $action = " sperret ";
    }

    error_log("[SPERRET-BRUKER] " . $_SESSION["brukernavn"] . $action
        . $profile["brukernavn"] . ".");

    redirect($profileUrl . "&message=updated");
}

// The role is only changed to one in ROLES, and the bot keeps its role.
// requireLogin() reads the role again on the next page load.
if ($_SERVER["REQUEST_METHOD"] === "POST" && $canManageUser
    && inputText($_POST, "handling") === "rolle") {
    $rolle = inputText($_POST, "rolle");

    if (in_array($rolle, ROLES, true) && $profile["rolle"] !== "bot"
        && $rolle !== $profile["rolle"]) {
        $stmt = $pdo->prepare(
            "UPDATE swx_roller SET rolle = ? WHERE bruker_id = ?"
        );
        $stmt->execute([$rolle, $profile["bruker_id"]]);

        error_log("[ROLLE-ENDRING] " . $_SESSION["brukernavn"]
            . " endret rollen til " . $profile["brukernavn"] . " fra "
            . $profile["rolle"] . " til " . $rolle . ".");
    }

    redirect($profileUrl . "&message=updated");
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
