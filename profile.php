<?php
// The form field handling decides what is saved.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Profil | SpillKrasj";
$activePage = "profile";

$tabs = [
    "profil"  => "Profil",
    "passord" => "Passord",
    "varsler" => "Varsler",
];

$activeTab = inputText($_GET, "tab");

if (!array_key_exists($activeTab, $tabs)) {
    $activeTab = "profil";
}

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$user = findUser($pdo, "bruker_id", $_SESSION["bruker_id"]);
$userGames = userGames($pdo, $user["bruker_id"]);

// The notification choices are not saved yet.
$notifications = [
    "svar"    => ["text" => "E-postvarsling ved svar på en sak", "on" => true],
    "analyse" => ["text" => "Varsle når krasjdump er analysert", "on" => true],
];

$message = inputText($_GET, "message");

if ($message === "gamessaved") {
    $statusMessage = statusMessage(
        "Spill lagret",
        "Spillene dine er oppdatert."
    );
} elseif ($message === "gameremoved") {
    $statusMessage = statusMessage(
        "Spill fjernet",
        "Spillet er fjernet fra kontoen din."
    );
}

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $handling = inputText($_POST, "handling");

    if ($handling === "profil") {
        $epost = mb_trim(inputText($_POST, "epost"));
        $fornavn = mb_trim(inputText($_POST, "fornavn"));
        $etternavn = mb_trim(inputText($_POST, "etternavn"));
        $mobilnummer = mb_trim(inputText($_POST, "mobilnummer"));

        $errors = emailErrors($epost);

        // The name and the phone number are optional.
        if (mb_strlen($fornavn) > NAVN_MAX
            || mb_strlen($etternavn) > NAVN_MAX) {
            $errors[] = "Navn kan ikke være lengre enn " . NAVN_MAX
                . " tegn.";
        }

        if ($mobilnummer !== "") {
            $errors = array_merge($errors, phoneErrors($mobilnummer));
        }

        // The e-mail is the login name, so two users cannot share one.
        $otherUser = findUser($pdo, "epost", $epost);

        if ($otherUser !== false
            && $otherUser["bruker_id"] !== $user["bruker_id"]) {
            $errors[] = "E-postadressen kan ikke brukes.";
        }

        // Shows what the user typed again, also when it has an error.
        $user["epost"] = $epost;
        $user["fornavn"] = $fornavn;
        $user["etternavn"] = $etternavn;
        $user["mobilnummer"] = $mobilnummer;

        if (empty($errors)) {
            // Only the expected fields are saved, never all of $_POST
            // (mass assignment). NULLIF() stores an empty field as NULL.
            $stmt = $pdo->prepare(
                "UPDATE swx_brukere
                 SET epost = ?, fornavn = NULLIF(?, ''),
                     etternavn = NULLIF(?, ''), mobilnummer = NULLIF(?, '')
                 WHERE bruker_id = ?"
            );
            $stmt->execute([
                $epost,
                $fornavn,
                $etternavn,
                $mobilnummer,
                $user["bruker_id"]
            ]);

            $statusMessage = statusMessage(
                "Endringer lagret!",
                "Profilen er oppdatert."
            );
        }
    } elseif ($handling === "passord") {
        $naavaerendepassord = inputText($_POST, "naavaerendepassord");
        $passord = inputText($_POST, "passord");
        $bekreftpassord = inputText($_POST, "bekreftpassord");

        if (!password_verify($naavaerendepassord, $user["passord"])) {
            $errors[] = "Nåværende passord er feil.";
        }

        $errors = array_merge(
            $errors,
            passwordErrors($passord, $bekreftpassord, $user["epost"])
        );

        if ($passord === $naavaerendepassord) {
            $errors[] = "Det nye passordet må være forskjellig fra det "
                . "nåværende.";
        }

        if (empty($errors)) {
            changePassword($pdo, $user["bruker_id"], $passord);
            $statusMessage = statusMessage(
                "Passord oppdatert!",
                "Ditt passord har blitt endret."
            );
        }
    } elseif ($handling === "fjernspill") {
        if (count($userGames) <= 1) {
            $errors[] = "Du må ha minst ett favorittspill.";
        } else {
            $stmt = $pdo->prepare(
                "DELETE FROM swx_bruker_spill
                 WHERE bruker_id = ? AND spill_id = ?"
            );
            $stmt->execute([
                $user["bruker_id"],
                (int) inputText($_POST, "spill_id")
            ]);

            redirect("profile.php?message=gameremoved");
        }
    } elseif ($handling === "sikkerhetskopi" && hasRole(["admin"])) {
        require __DIR__ . "/includes/backup.inc.php";

        // The error text is shown, because only admin gets this far.
        try {
            createBackup($pdo);
            error_log("[SIKKERHETSKOPI] " . $_SESSION["brukernavn"]
                . " tok sikkerhetskopi av databasen.");
            $statusMessage = statusMessage(
                "Sikkerhetskopi tatt",
                "Lagret i " . BACKUP_FILE . "."
            );
        } catch (RuntimeException $e) {
            error_log("[SIKKERHETSKOPI] " . $e->getMessage());
            $errors[] = $e->getMessage();
        }
    } elseif ($handling === "varsler") {
        foreach ($notifications as $key => $notification) {
            $notifications[$key]["on"] = isset($_POST["varsler"][$key]);
        }

        $statusMessage = statusMessage(
            "Varsler lagret",
            "Dine preferanser er oppdatert."
        );
    }
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/profile.inc.php";
require __DIR__ . "/views/footer.inc.php";
