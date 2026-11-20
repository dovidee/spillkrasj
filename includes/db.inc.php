<?php
// Loaded first on every page. Starts the session, loads the shared
// functions and connects. Requires config.local.inc.php (see README).

// ------------------------------ ERROR HANDLING -------------------------------
// First, so it also covers errors in the session and the files below.
require_once __DIR__ . "/error-handling.inc.php";

if (!empty($_SERVER["PATH_INFO"])) {
    http_response_code(404);
    require __DIR__ . "/../views/error-page.inc.php";
    exit;
}

// ---------------------------------- SESSION ----------------------------------
// Set before session_start(), otherwise ignored. HttpOnly hides the cookie
// from JavaScript (XSS), SameSite=Strict stops other sites sending it.
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Strict",
    "secure" => !empty($_SERVER["HTTPS"])
]);
session_start();

// ----------------------------------- DEBUG -----------------------------------
// ?debug=1 turns on the real error messages for a logged-in admin, and
// ?debug=0 turns them off. Saved in the session, so it holds on every page.
if (isset($_GET["debug"])) {
    $_SESSION["debug"] = $_GET["debug"] === "1";
}

if (isset($_GET["test500"]) && !empty($_SESSION["debug"])
    && ($_SESSION["rolle"] ?? "") === "admin") {
    throw new RuntimeException("Testfeil fra ?test500.");
}

// ----------------------------------- FILES -----------------------------------
// Loaded before the database, so the start screen can be shown when the
// connection fails.
require_once __DIR__ . "/security.inc.php";
require_once __DIR__ . "/validation.inc.php";
require_once __DIR__ . "/functions.inc.php";
require_once __DIR__ . "/users.inc.php";
require_once __DIR__ . "/tickets.inc.php";
require_once __DIR__ . "/inbox.inc.php";
require_once __DIR__ . "/mail.inc.php";

// --------------------------------- SETTINGS ----------------------------------
// The key, the address and the database login.
require_once __DIR__ . "/config.local.inc.php";
require_once __DIR__ . "/logger.inc.php";
require_once __DIR__ . "/uploads.inc.php";

// --------------------------------- DATABASE ----------------------------------
// PDO connection string.
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

// Exceptions on errors, rows as arrays with column names, and native
// prepared statements, so SQL and values are sent separately (SQLi).
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Log detailed errors rather than exposing database information.
    error_log($e->getMessage());
    http_response_code(500);
    showStartScreen([
        ["text" => "Leste includes/config.local.inc.php.", "ok" => true],
        [
            "text" => "Kunne ikke koble til databasen. Sjekk at MySQL "
                . "kjører i XAMPP, og at SQL-en i README steg 3 er "
                . "kjørt. Detaljene står i error.log.",
            "ok" => false
        ],
    ]);
}
