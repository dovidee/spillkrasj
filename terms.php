<?php
// Shows the terms of use, without any form handling.

// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";

// ------------------------------- PAGE SETTINGS -------------------------------
$activePage = "terms";
$pageTitle = "Vilkår for bruk | SpillKrasj";

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/terms.inc.php";
require __DIR__ . "/views/footer.inc.php";
