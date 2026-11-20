<?php
// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
require_once __DIR__ . "/includes/newsletter.inc.php";
requireLogin($pdo);
checkCsrf();

if (!hasRole(["admin"])) {
    redirect("home.php");
}

// ------------------------------- PAGE SETTINGS -------------------------------
$pageTitle = "Admin | SpillKrasj";
$activePage = "admin";

// ------------------------------- START VALUES --------------------------------
$errors = [];
$statusMessage = null;

// ------------------------------- FORM HANDLING -------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $handling = inputText($_POST, "handling");

    if ($handling === "sikkerhetskopi") {
        require __DIR__ . "/includes/backup.inc.php";

        // The error text is shown, because only admin gets this far.
        try {
            createBackup($pdo);
            logEvent("[SIKKERHETSKOPI] " . $_SESSION["brukernavn"]
                . " tok sikkerhetskopi av databasen.");
            $statusMessage = statusMessage(
                "Sikkerhetskopi tatt",
                "Lagret i " . BACKUP_FILE . "."
            );
        } catch (RuntimeException $e) {
            error_log("[SIKKERHETSKOPI] " . $e->getMessage());
            $errors[] = $e->getMessage();
        }
    } elseif ($handling === "nyhetsbrev") {
        $recipients = newsletterRecipients($pdo);
        $sentCount = 0;

        foreach ($recipients as $epost) {
            if (sendNewsletter($epost)) {
                $sentCount++;
            }
        }

        logEvent("[NYHETSBREV] " . $_SESSION["brukernavn"]
            . " sendte nyhetsbrevet til "
            . $sentCount . " av " . count($recipients) . " abonnenter.");

        if ($sentCount === count($recipients)) {
            $statusMessage = statusMessage(
                "Nyhetsbrev sendt",
                "Sendt til " . $sentCount . " abonnenter."
            );
        } else {
            $errors[] = "Nyhetsbrevet ble sendt til " . $sentCount . " av "
                . count($recipients) . ". Sjekk sendmail_path i php.ini "
                . "og innstillingene i sendmail.ini.";
        }
    }
}

// --------------------------------- PAGE DATA ---------------------------------
$subscriberCount = count(newsletterRecipients($pdo));
$events = latestEvents(20);

// ----------------------------------- VIEW ------------------------------------
require __DIR__ . "/views/header.inc.php";
require __DIR__ . "/views/pages/admin.inc.php";
require __DIR__ . "/views/footer.inc.php";
