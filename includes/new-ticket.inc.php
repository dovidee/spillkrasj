<?php
// Handles the new ticket form. Loaded by tickets.php, uses $pdo, sets
// $errors and $statusMessage, and redirects to the new ticket.

require_once __DIR__ . "/uploads.inc.php";

$spill = inputText($_POST, "spill");
$kortBeskrivelse = mb_trim(inputText($_POST, "kort_beskrivelse"));
$tekst = mb_trim(inputText($_POST, "tekst"));
$upload = $_FILES["vedlegg_fil"] ?? null;
$vedlegg = "";
$vedleggFil = false;

$postedGame = findGame($pdo, $spill);

$errors = array_merge(
    $errors,
    lengthErrors($kortBeskrivelse, KORT_BESKRIVELSE_MAX, "Kort beskrivelse"),
    lengthErrors($tekst, TEKST_MAX, "Beskrivelsen")
);

// The user must hand in either a crash report or a screenshot.
$uploadErrors = uploadErrors($upload);
$errors = array_merge($errors, $uploadErrors);

if (empty($uploadErrors)) {
    $vedlegg = ATTACHMENT_TYPES[uploadExtension($upload)];
}

if ($vedlegg === "skjermbilde" && $postedGame === false) {
    $errors[] = "Velg spillet skjermbildet er fra.";
}

if ($vedlegg === "krasjrapport") {
    $fields = crashDumpFields($upload["tmp_name"]);
    $errors = array_merge($errors, crashRowErrors($pdo, $fields));
}

if (empty($errors) && $vedlegg === "krasjrapport") {
    $postedGame = findGame($pdo, $fields[0]);

    if ($postedGame === false) {
        $errors[] = "Krasjrapporten gjelder et spill SpillKrasj ikke "
            . "har.";
    }
}

if (empty($errors)) {
    if ($vedlegg === "krasjrapport") {
        $vedleggFil = saveCrashDump($upload["tmp_name"]);
    } else {
        $vedleggFil = saveResizedImage(
            $upload["tmp_name"],
            uploadExtension($upload),
            SCREENSHOT_MAX_SIDE
        );
    }

    if ($vedleggFil === false) {
        $errors[] = "Filen kunne ikke leses eller lagres. Bruk en .dmp, "
            . "PNG eller JPEG under 4096 x 4096 piksler.";
    }
}

if (empty($errors)) {
    $sakId = createTicket(
        $pdo,
        $_SESSION["bruker_id"],
        $postedGame["spill_id"],
        $kortBeskrivelse,
        $tekst,
        $vedlegg,
        $vedleggFil
    );

    // A report fills in the crash, and the bot closes a known crash.
    if ($vedlegg === "krasjrapport") {
        $ticket = findTickets($pdo, ["sak_id" => $sakId])[0];
        updateCrash(
            $pdo,
            $ticket["krasj_id"],
            $fields[1],
            $fields[2],
            (int) $fields[3]
        );
        closeKnownCrash($pdo, $ticket);
    }

    redirect("ticket.php?sak_id=" . $sakId);
}

$statusMessage = statusMessage(
    "Sak ikke sendt",
    "Se feilmeldingen øverst på siden.",
    "feil"
);
