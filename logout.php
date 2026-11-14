<?php
// Only POST, so a link on another site cannot log you out.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
checkCsrf();

// ---------------------------------- LOGOUT -----------------------------------
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("home.php");
}

// The data is safe in the database, so the whole session is emptied. The
// new session id makes the old cookie worthless.
$_SESSION = [];
session_regenerate_id(true);

redirect("login.php?message=loggedout");
