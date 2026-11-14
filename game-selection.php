<?php
// The user picks favourite games. Ids outside the catalogue are never
// used, because the loop goes over the catalogue and not over $_POST.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);
checkCsrf();

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Velg spill | SpillKrasj";
$activePage = "profile";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;
$games = allGames($pdo);

// The games the user has saved, read from the database every time.
$selectedIds = array_column(
    userGames($pdo, $_SESSION["bruker_id"]),
    "spill_id"
);
$canCancel = !empty($selectedIds);

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selectedIds = [];

    // spill[]=x in $_POST can be anything, so it is only used to check
    // which games in the catalogue are ticked.
    foreach ($games as $game) {
        if (is_array($_POST["spill"] ?? null)
            && in_array($game["alias"], $_POST["spill"], true)) {
            $selectedIds[] = $game["spill_id"];
        }
    }

    if (empty($selectedIds)) {
        $errors[] = "Velg minst ett spill.";
    }

    if (empty($errors)) {
        // The old choices are replaced by the new in one transaction, so
        // the user is never left without games if something fails.
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "DELETE FROM swx_bruker_spill WHERE bruker_id = ?"
            );
            $stmt->execute([$_SESSION["bruker_id"]]);

            $stmt = $pdo->prepare(
                "INSERT INTO swx_bruker_spill (bruker_id, spill_id)
                 VALUES (?, ?)"
            );

            foreach ($selectedIds as $spillId) {
                $stmt->execute([$_SESSION["bruker_id"], $spillId]);
            }

            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }

        redirect("profile.php?message=gamessaved");
    }

    $statusMessage = statusMessage(
        "Ikke lagret",
        "Se feilmeldingen over spillene.",
        "feil"
    );
}

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/game-selection.inc.php";
require __DIR__ . "/views/footer.inc.php";
