<?php
// The first page of the site. The first visit creates the tables and the
// demo data and shows the start screen. After that everyone is sent on to
// home.php.

// ----------------------------------- SETUP -----------------------------------
// Shows the start screen with an error by itself, when the database
// cannot be reached.
require_once __DIR__ . "/includes/db.inc.php";

// Lock file, the setup runs once and then locks itself out.
$lockFile = __DIR__ . "/includes/installed.lock";

// The lock file can follow the folder to a machine with an empty database,
// so the tables are checked too. fetch() gives false when the table is
// missing.
$stmt = $pdo->query("SHOW TABLES LIKE 'swx_brukere'");
$hasTables = $stmt->fetch() !== false;

if (file_exists($lockFile) && $hasTables) {
    redirect("home.php");
}

// --------------------------- TABLES AND DEMO DATA ----------------------------
// Every step that is done is added to $steps, which becomes the log on
// the start screen.
$steps = [
    ["text" => "Leste includes/config.local.inc.php.", "ok" => true],
    ["text" => "Koblet til databasen " . DB_NAME . ".", "ok" => true],
];

try {
    require __DIR__ . "/includes/setup.inc.php";

    // Lock the setup after a successful run.
    file_put_contents($lockFile, "done");
    $steps[] = [
        "text" => "Låste oppsettet med includes/installed.lock.",
        "ok" => true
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
