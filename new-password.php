<?php
// The link must have the right e-mail, not have expired and have a valid
// HMAC. Other sessions are not logged out when the password is changed.

// ----------------------------------- SETUP -----------------------------------
// Must be loaded first, because it starts the session.
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
checkBot();
// The link has e-mail, expiry time and HMAC in the URL. no-referrer stops
// it from being sent on to other sites in the Referer header.
header("Referrer-Policy: no-referrer");

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Nytt passord | SpillKrasj";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;

// -------------------------------- LINK CHECK ---------------------------------
// inputText() gives an empty string when something is missing, and (int)
// then turns the expiry time into 0, so the link counts as expired.
$epost = inputText($_GET, "epost");
$expires = (int) inputText($_GET, "expires");
$hmac = inputText($_GET, "hmac");

// The hash of the current password is part of the HMAC, so the link stops
// working after the password has been changed once.
$user = findUser($pdo, "epost", $epost);
$isValidLink = isValidResetLink($user, $expires, $hmac);

// ------------------------------- FORM HANDLING -------------------------------
if ($isValidLink && $_SERVER["REQUEST_METHOD"] === "POST") {
    $passord = inputText($_POST, "passord");
    $bekreftpassord = inputText($_POST, "bekreftpassord");

    $errors = passwordErrors($passord, $bekreftpassord, $epost);

    if (empty($errors)) {
        changePassword($pdo, $user["bruker_id"], $passord);
        resetFailedLogins($pdo, $user["bruker_id"]);
        redirect("login.php?message=passwordchanged");
    }

    $statusMessage = statusMessage(
        "Ikke lagret",
        "Se feilmeldingen over skjemaet.",
        "feil"
    );
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/new-password.inc.php";
require __DIR__ . "/views/footer.inc.php";
