<?php
// KrasjQL, the search box on tickets.php for T1, T2 and admin.
//
// GAME r6 EXCEPTION C5      filters on game and error code
// GAME rl STATUS åpen       filters on status
// GAME r6 TICKET 1          opens ticket 1
// GAME r6 TICKET 1 STATUS+  moves ticket 1 one status forward
//
// The rule is that with TICKET the command works on that one ticket, and
// without TICKET it filters the list.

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
        "spill"    => '/\bGAME\s+([a-z0-9]+)/i',
        "sak_id"   => '/\bTICKET\s+(\d{1,9})/i',
        "status"   => '/\bSTATUS\s*(\+|-|[\p{L}_]+)/iu',
        "feilkode" => '/\bEXCEPTION\s*=?\s*(\w+)/i',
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

    // "Åpen" and "åpen" are written "apen" in the database.
    if ($parts["status"] !== null) {
        $parts["status"] = str_replace(
            "å",
            "a",
            mb_strtolower($parts["status"])
        );
    }

    return $parts;
}

/**
 * Finds the status a ticket gets from STATUS+, STATUS- or STATUS name.
 *
 * === false, because array_search() gives position 0 for "apen", which
 * is a valid answer.
 *
 * @return string|false The new status, or false when there is none.
 */
function nextStatus(string $status, string $change): string|false {
    $position = array_search($status, STATUSES, true);

    if ($change === "+") {
        $position = $position + 1;
    } elseif ($change === "-") {
        $position = $position - 1;
    } else {
        $position = array_search($change, STATUSES, true);
    }

    if ($position === false || !isset(STATUSES[$position])) {
        return false;
    }

    return STATUSES[$position];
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

    // GAME picks the game, without it the game on the page is used.
    if ($parts["spill"] !== null) {
        $game = findGame($pdo, $parts["spill"]);

        if ($game === false) {
            return ["Ukjent spill etter GAME."];
        }
    }

    // EXCEPTION takes the full code or the alias, "C5" finds 0xC0000005.
    $feilkode = null;

    if ($parts["feilkode"] !== null) {
        $stmt = $pdo->prepare(
            "SELECT feilkode FROM swx_feilkoder
             WHERE feilkode = ? OR alias = ?"
        );
        $stmt->execute([$parts["feilkode"], $parts["feilkode"]]);
        $feilkode = $stmt->fetchColumn();

        if ($feilkode === false) {
            return ["Ukjent feilkode etter EXCEPTION."];
        }
    }

    $url = "tickets.php?spill=" . urlencode($game["alias"]);

    // Without TICKET the command filters the list.
    if ($parts["sak_id"] === null) {
        $status = $parts["status"];

        if ($status !== null && !in_array($status, STATUSES, true)) {
            return ["STATUS må være åpen, under_behandling, eskalert "
                . "eller lukket når du filtrerer."];
        }

        if ($parts["spill"] === null && $feilkode === null
            && $status === null) {
            return ["Ukjent kommando. Bruk GAME, TICKET, STATUS eller "
                . "EXCEPTION."];
        }

        // http_build_query() leaves out the values that are null.
        redirect($url . "&" . http_build_query([
            "feilkode" => $feilkode,
            "status"   => $status,
            "q"        => $query,
        ]));
    }

    // With TICKET the command works on that one ticket in the game.
    $tickets = findTickets($pdo, [
        "sak_id"   => $parts["sak_id"],
        "spill_id" => $game["spill_id"],
    ]);

    if (empty($tickets)) {
        return ["Fant ikke sak #" . $parts["sak_id"] . " i "
            . $game["spillnavn"] . "."];
    }

    if ($parts["status"] !== null) {
        $status = nextStatus($tickets[0]["status"], $parts["status"]);

        if ($status === false) {
            return ["Saken kan ikke flyttes til den statusen."];
        }

        setStatus($pdo, $tickets[0], $status, $_SESSION["bruker_id"]);
        redirect($url . "&message=updated");
    }

    redirect("ticket.php?sak_id=" . $tickets[0]["sak_id"]);

    return [];
}
