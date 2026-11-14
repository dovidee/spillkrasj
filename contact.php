<?php
// Kontakt oss. The message is saved in swx_innboks as a "henvendelse",
// which T1, T2 and admin see in the inbox.

// ----------------------------------- SETUP -----------------------------------
// Open page, so requireLogin() is not called.
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
checkBot();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Kontakt oss | SpillKrasj";
$activePage = "contact";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$epost = "";
$emne = "";
$melding = "";

// A logged-in user always sends from the e-mail on the account.
if (isLoggedIn()) {
    $user = findUser($pdo, "bruker_id", $_SESSION["bruker_id"]);
    $epost = $user["epost"];
}

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isLoggedIn()) {
        $epost = mb_trim(inputText($_POST, "epost"));
    }

    $emne = mb_trim(inputText($_POST, "emne"));
    $melding = mb_trim(inputText($_POST, "melding"));

    $errors = array_merge(
        emailErrors($epost),
        lengthErrors($emne, EMNE_MAX, "Emnet"),
        lengthErrors($melding, MELDING_MAX, "Meldingen")
    );

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO swx_innboks (type, epost, emne, melding)
             VALUES ('henvendelse', ?, ?, ?)"
        );
        $stmt->execute([$epost, $emne, $melding]);

        $_SESSION["last_contact"] = $emne;
        redirect("confirmation.php");
    }

    $statusMessage = statusMessage("Ikke sendt", $errors[0], "feil");
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/contact.inc.php";
require __DIR__ . "/views/footer.inc.php";
