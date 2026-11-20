<?php
// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
require_once __DIR__ . "/includes/uploads.inc.php";
requireLogin($pdo);

// ---------------------------------- PICTURE ----------------------------------
$profile = findUser($pdo, "bruker_id", inputText($_GET, "bruker_id"));

if ($profile === false || $profile["profilbilde"] === null) {
    http_response_code(404);
    exit;
}

$fileName = basename($profile["profilbilde"]);
$extension = pathinfo($fileName, PATHINFO_EXTENSION);
$path = UPLOAD_DIR . "\\" . $fileName;

if (!in_array($extension, ["png", "jpg"], true) || !is_file($path)) {
    http_response_code(404);
    exit;
}

header("Content-Type: " . DOWNLOAD_TYPES[$extension]);
header("Content-Length: " . filesize($path));
header("X-Content-Type-Options: nosniff");
readfile($path);
exit;
