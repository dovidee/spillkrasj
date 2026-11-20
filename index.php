<?php
// The first visit lets the user pick a new database or the backup, and
// shows the start screen. After that everyone is sent on to home.php.

// ----------------------------------- SETUP -----------------------------------
// Shows the start screen with an error by itself, when the database
// cannot be reached.
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();
require __DIR__ . "/includes/backup.inc.php";

// Lock file, the setup runs once and then locks itself out.
$lockFile = __DIR__ . "/includes/installed.lock";

// The lock file can follow the folder to a machine with an empty
// database, so the tables are checked too. fetch() gives false if missing.
$stmt = $pdo->query("SHOW TABLES LIKE 'swx_brukere'");
$hasTables = $stmt->fetch() !== false;

if (file_exists($lockFile) && $hasTables) {
    redirect("home.php");
}

// ---------------------------------- CHOICE -----------------------------------
// The two buttons post handling back to this page.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    require __DIR__ . "/views/setup-choice.inc.php";
    exit;
}

// --------------------------- TABLES AND DEMO DATA ----------------------------
// Every step that is done is added to $steps, which becomes the log on
// the start screen.
$steps = [
    ["text" => "Leste includes/config.local.inc.php.", "ok" => true],
    ["text" => "Koblet til databasen " . DB_NAME . ".", "ok" => true],
];

try {
    if (inputText($_POST, "handling") === "gjenopprett") {
        restoreBackup($pdo);
        logEvent("[SIKKERHETSKOPI] Databasen ble gjenopprettet fra "
            . "sikkerhetskopien.");
        $steps[] = [
            "text" => "Gjenopprettet databasen fra sikkerhetskopien, og "
                . "sjekksummene stemmer.",
            "ok" => true
        ];
    } else {
        require __DIR__ . "/includes/setup.inc.php";
    }

    // Lock the setup after a successful run.
    file_put_contents($lockFile, "done");
    $steps[] = [
        "text" => "Låste oppsettet med includes/installed.lock.",
        "ok" => true
    ];
} catch (IntegrityException $e) {
    error_log("[SIKKERHETSKOPI] " . $e->getMessage());
    $steps[] = [
        "text" => $e->getMessage() . " Tøm databasen og prøv igjen.",
        "ok" => false
    ];
} catch (Throwable $e) {
    // A PDOException from the database, or an ErrorException when the
    // lock file cannot be written. Log it without exposing details.
    error_log($e->getMessage());
    $steps[] = [
        "text" => "Oppsettet stoppet. Detaljene står i error.log.",
        "ok" => false
    ];
}

// ----------------------------------- VIEW ------------------------------------
showStartScreen($steps);
