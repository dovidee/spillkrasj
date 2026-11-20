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

$notifications = [
    "varsel_svar" => [
        "text" => "E-postvarsling ved svar på en sak",
        "on" => (bool) $user["varsel_svar"],
    ],
    "nyhetsbrev" => [
        "text" => "Motta nyhetsbrev på e-post",
        "on" => (bool) $user["nyhetsbrev"],
    ],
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
    } elseif ($handling === "profilbilde") {
        require_once __DIR__ . "/includes/uploads.inc.php";
        $upload = $_FILES["profilbilde"] ?? null;
        $errors = uploadErrors($upload);

        if (empty($errors)
            && ATTACHMENT_TYPES[uploadExtension($upload)] !== "skjermbilde") {
            $errors[] = "Profilbildet må være PNG eller JPEG.";
        }

        if (empty($errors)) {
            $profilbilde = saveResizedImage(
                $upload["tmp_name"],
                uploadExtension($upload),
                PROFILE_PICTURE_MAX_SIDE
            );

            if ($profilbilde === false) {
                $errors[] = "Bildet kunne ikke leses. Bruk PNG eller JPEG "
                    . "under 4096 x 4096 piksler.";
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                "UPDATE swx_brukere SET profilbilde = ? WHERE bruker_id = ?"
            );
            $stmt->execute([$profilbilde, $user["bruker_id"]]);

            $oldPath = UPLOAD_DIR . "\\" . basename($user["profilbilde"] ?? "");

            if ($user["profilbilde"] !== null && is_file($oldPath)) {
                unlink($oldPath);
            }

            $user["profilbilde"] = $profilbilde;
            $statusMessage = statusMessage(
                "Profilbilde lagret",
                "Det nye bildet vises på profilen og i sakene dine."
            );
        }
    } elseif ($handling === "varsler") {
        foreach ($notifications as $key => $notification) {
            $notifications[$key]["on"] = isset($_POST["varsler"][$key]);
        }

        $stmt = $pdo->prepare(
            "UPDATE swx_brukere SET varsel_svar = ?, nyhetsbrev = ?
             WHERE bruker_id = ?"
        );
        $stmt->execute([
            (int) $notifications["varsel_svar"]["on"],
            (int) $notifications["nyhetsbrev"]["on"],
            $user["bruker_id"]
        ]);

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
