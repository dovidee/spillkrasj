<?php
// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
require_once __DIR__ . "/includes/uploads.inc.php";
requireLogin($pdo);

// ---------------------------------- TICKET -----------------------------------
$tickets = findTickets($pdo, [
    "sak_id" => (int) inputText($_GET, "sak_id"),
]);

if (empty($tickets) || (!isStaff()
    && $tickets[0]["bruker_id"] !== $_SESSION["bruker_id"])
    || $tickets[0]["vedlegg_fil"] === null) {
    http_response_code(404);
    require __DIR__ . "/views/error-page.inc.php";
    exit;
}

$ticket = $tickets[0];
$fileName = basename($ticket["vedlegg_fil"]);
$extension = pathinfo($fileName, PATHINFO_EXTENSION);
$path = UPLOAD_DIR . "\\" . $fileName;

if (!array_key_exists($extension, DOWNLOAD_TYPES) || !is_file($path)) {
    http_response_code(404);
    require __DIR__ . "/views/error-page.inc.php";
    exit;
}

// --------------------------------- DOWNLOAD ----------------------------------
header("Content-Type: " . DOWNLOAD_TYPES[$extension]);
header("Content-Disposition: attachment; filename=\"sak-"
    . $ticket["sak_id"] . "." . $extension . "\"");
header("Content-Length: " . filesize($path));
header("X-Content-Type-Options: nosniff");
readfile($path);
exit;
