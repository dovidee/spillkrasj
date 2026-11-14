<?php
// KrasjQL, the search box on tickets.php for T1, T2 and admin. TKT opens
// one ticket, and without TKT the command filters the list.

// The words after STS, and what the status is called in the database.
const KRASJQL_STATUSES = [
    "åpen"      => "apen",
    "behandles" => "under_behandling",
    "eskalert"  => "eskalert",
    "lukket"    => "lukket",
];

/**
 * Picks the four keywords out of a command with one pattern each.
 *
 * No lexer or parser, each keyword is found on its own with preg_match().
 * A keyword that is not in the command gives null.
 *
 * @return array The values for spill, sak_id, status and feilkode.
 */
function krasjqlParts(string $query): array {
    $patterns = [
        "spill"    => '/\bSPILL\s+([a-z0-9]+)/i',
        "sak_id"   => '/\bTKT\s+(\d{1,9})/i',
        "status"   => '/\bSTS\s+(\p{L}+)/iu',
        "feilkode" => '/\bUNN\s+(\w+)/i',
    ];
    $parts = [];

    foreach ($patterns as $name => $pattern) {
        $parts[$name] = null;

        // === 1, because preg_match() gives 0 for no match and false on
        // an error.
        if (preg_match($pattern, $query, $match) === 1) {
            $parts[$name] = $match[1];
        }
    }

    return $parts;
}

/**
 * Runs a KrasjQL command for the game on the page.
 *
 * Redirects when the command works. A filter becomes feilkode and status
 * in the address, so tickets.php can read them with GET.
 *
 * @return array Error messages, when the command could not be run.
 */
function runKrasjql(PDO $pdo, string $query, array $game): array {
    $parts = krasjqlParts($query);

    // SPILL picks the game, without it the game on the page is used.
    if ($parts["spill"] !== null) {
        $game = findGame($pdo, $parts["spill"]);

        if ($game === false) {
            return ["Ukjent spill etter SPILL."];
        }
    }

    // UNN takes the full code or the alias, "C5" finds 0xC0000005.
    $feilkode = null;

    if ($parts["feilkode"] !== null) {
        $feilkode = findErrorCode($pdo, $parts["feilkode"]);

        if ($feilkode === false) {
            return ["Ukjent feilkode etter UNN."];
        }
    }

    $url = "tickets.php?spill=" . urlencode($game["alias"]);

    // With TKT the command opens that one ticket in the game.
    if ($parts["sak_id"] !== null) {
        $tickets = findTickets($pdo, [
            "sak_id"   => $parts["sak_id"],
            "spill_id" => $game["spill_id"],
        ]);

        if (empty($tickets)) {
            return ["Fant ikke sak #" . $parts["sak_id"] . " i "
                . $game["spillnavn"] . "."];
        }

        redirect("ticket.php?sak_id=" . $tickets[0]["sak_id"]);
    }

    // Without TKT the command filters the list.
    $status = null;

    if ($parts["status"] !== null) {
        $status = KRASJQL_STATUSES[mb_strtolower($parts["status"])] ?? null;

        if ($status === null) {
            return ["STS må være åpen, behandles, eskalert eller lukket."];
        }
    }

    if ($parts["spill"] === null && $feilkode === null
        && $status === null) {
        return ["Ukjent kommando. Bruk SPILL, UNN, STS eller TKT."];
    }

    // http_build_query() leaves out the values that are null.
    redirect($url . "&" . http_build_query([
        "feilkode" => $feilkode,
        "status"   => $status,
        "q"        => $query,
    ]));

    return [];
}
