<?php
// Creates an account. The answer is the same whether the e-mail exists.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
checkBot();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Registrer | SpillKrasj";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$brukernavn = "";
$epost = "";

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $brukernavn = mb_trim(inputText($_POST, "brukernavn"));
    $epost = mb_trim(inputText($_POST, "epost"));
    $passord = inputText($_POST, "passord");
    $bekreftpassord = inputText($_POST, "bekreftpassord");

    $errors = array_merge(
        usernameErrors($brukernavn),
        emailErrors($epost),
        passwordErrors($passord, $bekreftpassord, $epost)
    );

    if (!isset($_POST["vilkar"])) {
        $errors[] = "Du må godta vilkårene og betingelsene.";
    }

    // The username is shown on every post, so it is not a secret that it
    // is taken.
    if (empty($errors)
        && findUser($pdo, "brukernavn", $brukernavn) !== false) {
        $errors[] = "Brukernavnet er opptatt.";
    }

    // "There is already a user" tells an attacker that the user exists,
    // which makes password guessing easier (user enumeration).
    if (empty($errors)) {
        if (findUser($pdo, "epost", $epost) !== false) {
            sendEmail(
                $epost,
                "Du har allerede en konto",
                "Du har allerede en konto på SpillKrasj. Logg inn eller "
                    . "tilbakestill passordet på " . SITE_URL
                    . "password-reset.php"
            );
        } else {
            $brukerId = createUser(
                $pdo,
                $brukernavn,
                $epost,
                $passord,
                "bruker"
            );
            addInboxMessage(
                $pdo,
                $brukerId,
                null,
                "Velkommen til SpillKrasj!",
                "Velg spillene dine på profilen, og rapporter en krasj "
                    . "fra hovedsiden."
            );
        }

        // Sending the same message for every registration gives the
        // attacker little information.
        $statusMessage = statusMessage(
            "Registrering mottatt",
            "Du kan logge inn hvis e-posten ikke var registrert fra før.",
            "info"
        );
        $brukernavn = "";
        $epost = "";
    }
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/registration.inc.php";
require __DIR__ . "/views/footer.inc.php";
