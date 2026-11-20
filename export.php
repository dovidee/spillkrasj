<?php
// ----------------------------------- SETUP -----------------------------------
require_once __DIR__ . "/includes/db.inc.php";
requireLogin($pdo);

// ---------------------------------- TICKET -----------------------------------
$tickets = findTickets($pdo, [
    "sak_id" => (int) inputText($_GET, "sak_id"),
]);

if (empty($tickets) || (!isStaff()
    && $tickets[0]["bruker_id"] !== $_SESSION["bruker_id"])) {
    redirect("tickets.php");
}

$ticket = $tickets[0];
$posts = ticketPosts($pdo, $ticket["sak_id"]);
$assigneeNames = array_column(
    ticketAssignees($pdo, $ticket["sak_id"]),
    "brukernavn"
);

$row = [
    "sak_id" => $ticket["sak_id"],
    "brukernavn" => $ticket["brukernavn"],
    "spillnavn" => $ticket["spillnavn"],
    "kort_beskrivelse" => $ticket["kort_beskrivelse"],
    "melding" => $posts[0]["tekst"] ?? "",
    "status" => label($ticket["status"]),
    "prioritet" => label($ticket["prioritet"]),
    "feilkode" => $ticket["feilkode"] ?? "",
    "modulnavn" => $ticket["modulnavn"] ?? "",
    "sekunder_til_krasj" => $ticket["sekunder_til_krasj"] ?? "",
    "ansvarlige" => implode(", ", $assigneeNames),
    "laast" => $ticket["laast"] ? "Ja" : "Nei",
    "vedlegg" => $ticket["vedlegg"],
    "opprettet" => $ticket["opprettet"],
    "oppdatert" => $ticket["oppdatert"],
];

// --------------------------------- DOWNLOAD ----------------------------------
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"sak-"
    . $ticket["sak_id"] . ".csv\"");
header("X-Content-Type-Options: nosniff");

$file = fopen("php://output", "w");
fwrite($file, "\xEF\xBB\xBF");
fputcsv($file, array_keys($row), ";", "\"", "");
fputcsv(
    $file,
    array_map(fn($value) => csvSafeValue((string) $value), $row),
    ";",
    "\"",
    ""
);
fclose($file);
exit;
