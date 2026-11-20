<?php
// The user asks for a link to reset the password.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
checkBot();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Tilbakestill passord | SpillKrasj";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$epost = "";

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $epost = mb_trim(inputText($_POST, "epost"));
    $errors = emailErrors($epost);

    if (empty($errors)) {
        $user = findUser($pdo, "epost", $epost);

        if ($user !== false) {
            sendEmail(
                $epost,
                "Tilbakestill passordet",
                "Bruk lenken for å lage et nytt passord:\n"
                    . resetLink($user)
            );
        }

        // The same answer either way, so the answer does not reveal
        // whether the e-mail exists.
        $statusMessage = statusMessage(
            "Sjekk e-posten din",
            "Hvis e-posten finnes, får du en lenke for å tilbakestille "
                . "passordet.",
            "info"
        );
        $epost = "";
    }
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/password-reset.inc.php";
require __DIR__ . "/views/footer.inc.php";
