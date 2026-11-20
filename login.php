<?php
// Login with the same error message for unknown e-mail and wrong password.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
checkBot();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Logg inn | SpillKrasj";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$epost = "";

$message = inputText($_GET, "message");

if ($message === "loggedout") {
    $statusMessage = statusMessage(
        "Logget ut",
        "Du har blitt logget ut av systemet.",
        "info"
    );
} elseif ($message === "passwordchanged") {
    // More about this in new-password.php.
    $statusMessage = statusMessage(
        "Passord endret",
        "Logg inn med det nye passordet ditt."
    );
} elseif ($message === "banned") {
    $statusMessage = statusMessage(
        "Kontoen er sperret",
        "Kontakt oss hvis du mener dette er feil.",
        "feil"
    );
}

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $epost = mb_trim(inputText($_POST, "epost"));
    $passord = inputText($_POST, "passord");

    $errors = emailErrors($epost);

    if ($passord === "") {
        $errors[] = "Skriv inn passordet ditt.";
    }

    if (empty($errors)) {
        $user = findUser($pdo, "epost", $epost);

        // password_verify() always runs, also when the e-mail is unknown,
        // so the response time does not reveal whether the e-mail exists.
        $hash = DUMMY_HASH;

        if ($user !== false) {
            $hash = $user["passord"];
        }

        $isRightPassword = password_verify($passord, $hash);

        // A locked account gets the same answer as a wrong password, so
        // the lock does not reveal that the e-mail exists.
        $isLocked = $user !== false
            && isLoginLocked($pdo, $user["bruker_id"]);

        if ($user !== false && $isRightPassword && !$user["sperret"]
            && !$isLocked) {
            resetFailedLogins($pdo, $user["bruker_id"]);

            // New session id against session fixation, so a planted id
            // becomes worthless.
            session_regenerate_id(true);

            $_SESSION["bruker_id"] = $user["bruker_id"];
            $_SESSION["brukernavn"] = $user["brukernavn"];
            $_SESSION["rolle"] = $user["rolle"];

            redirect("home.php");
        }

        if ($user !== false && !$isRightPassword && !$isLocked) {
            if (addFailedLogin($pdo, $user["bruker_id"])) {
                sendEmail(
                    $user["epost"],
                    "Kontoen din er låst",
                    "Noen skrev feil passord " . LOGIN_MAX_ATTEMPTS
                        . " ganger. Kontoen er låst i " . LOGIN_LOCK_MINUTES
                        . " minutter. Var det ikke deg, bytt passord på "
                        . SITE_URL . "password-reset.php"
                );
            }
        }

        $errors[] = "Feil e-post eller passord.";
    }
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/login.inc.php";
require __DIR__ . "/views/footer.inc.php";
