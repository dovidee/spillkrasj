<?php
// Handles the form in views/new-ticket-popup.inc.php. Loaded by
// tickets.php, uses $pdo and sets $errors and $statusMessage. Redirects to
// the new ticket when it is created.

$spill = inputText($_POST, "spill");
$kortBeskrivelse = mb_trim(inputText($_POST, "kort_beskrivelse"));
$tekst = mb_trim(inputText($_POST, "tekst"));
$vedlegg = inputText($_POST, "vedlegg");
$krasjrapport = mb_trim(inputText($_POST, "krasjrapport"));

$postedGame = findGame($pdo, $spill);

if ($postedGame === false) {
    $errors[] = "Velg et spill fra listen.";
}

$errors = array_merge(
    $errors,
    lengthErrors($kortBeskrivelse, KORT_BESKRIVELSE_MAX, "Kort beskrivelse"),
    lengthErrors($tekst, TEKST_MAX, "Beskrivelsen")
);

// The user must hand in either a crash report or a screenshot.
if ($vedlegg === "krasjrapport") {
    $errors = array_merge($errors, crashRowErrors($krasjrapport));
} elseif ($vedlegg !== "skjermbilde") {
    $errors[] = "Velg krasjrapport eller skjermbilde.";
}

// The report must be about the same game as the ticket.
if (empty($errors) && $vedlegg === "krasjrapport") {
    $fields = crashRowFields($krasjrapport);
    $reportGame = findGame($pdo, $fields[0]);

    if ($reportGame === false
        || $reportGame["spill_id"] !== $postedGame["spill_id"]) {
        $errors[] = "Krasjrapporten gjelder et annet spill enn det du "
            . "valgte.";
    }
}

if (empty($errors)) {
    $sakId = createTicket(
        $pdo,
        $_SESSION["bruker_id"],
        $postedGame["spill_id"],
        $kortBeskrivelse,
        $tekst,
        $vedlegg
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
