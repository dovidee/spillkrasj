<?php
// Games, tickets, crashes and posts. All reading and writing of tickets
// goes through the functions in this file.

// The order matters, STATUS+ and STATUS- in KrasjQL walk this list.
const STATUSES = ["apen", "under_behandling", "eskalert", "lukket"];
const PRIORITIES = ["lav", "middels", "hoy", "kritisk"];
// The bot answers and closes tickets with a known crash.
const BOT_BRUKERNAVN = "spillkrasj";

// ----------------------------------- GAMES -----------------------------------
function allGames(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM swx_spill ORDER BY spill_id");

    return $stmt->fetchAll();
}

// The alias column is read directly, so "r6" finds Rainbow Six Siege. The
// game name is accepted too, because a crash report can say "runelite".
function findGame(PDO $pdo, string $alias): array|false {
    $stmt = $pdo->prepare(
        "SELECT * FROM swx_spill WHERE alias = ? OR spillnavn = ?"
    );
    $stmt->execute([$alias, $alias]);

    return $stmt->fetch();
}

function gamesByRecentCrashes(PDO $pdo): array {
    $stmt = $pdo->query(
        "SELECT sp.spill_id, sp.spillnavn, sp.alias,
                COUNT(s.sak_id) AS rapporter
         FROM swx_spill sp
         LEFT JOIN swx_krasj k ON k.spill_id = sp.spill_id
         LEFT JOIN swx_saker s ON s.krasj_id = k.krasj_id
             AND s.opprettet >= NOW() - INTERVAL 7 DAY
         GROUP BY sp.spill_id
         ORDER BY rapporter DESC, sp.spill_id"
    );

    return $stmt->fetchAll();
}

function mostFrequentErrorCode(PDO $pdo, int $spillId): array|false {
    $stmt = $pdo->prepare(
        "SELECT k.feilkode, f.beskrivelse, COUNT(*) AS antall
         FROM swx_krasj k
         JOIN swx_feilkoder f ON f.feilkode = k.feilkode
         WHERE k.spill_id = ?
         GROUP BY k.feilkode, f.beskrivelse
         ORDER BY antall DESC, k.feilkode
         LIMIT 1"
    );
    $stmt->execute([$spillId]);

    return $stmt->fetch();
}

// The games a user has selected on game-selection.php.
function userGames(PDO $pdo, int $brukerId): array {
    $stmt = $pdo->prepare(
        "SELECT sp.* FROM swx_spill sp
         JOIN swx_bruker_spill bs ON bs.spill_id = sp.spill_id
         WHERE bs.bruker_id = ?
         ORDER BY sp.spill_id"
    );
    $stmt->execute([$brukerId]);

    return $stmt->fetchAll();
}

// ---------------------------------- TICKETS ----------------------------------
/**
 * Finds tickets, newest change first.
 *
 * A ticket is spread over several tables because of 3NF, so the game, the
 * crash and the module are joined in here. $filters can hold sak_id,
 * bruker_id, spill_id, feilkode and status. Each filter adds a fixed piece
 * of SQL, and only the value is bound with a placeholder.
 *
 * @return array The tickets, each with the columns from swx_saker and
 *     brukernavn, spill_id, spillnavn, alias, feilkode, modulnavn and
 *     sekunder_til_krasj.
 */
function findTickets(PDO $pdo, array $filters): array {
    $sql = "SELECT s.*, b.brukernavn, k.spill_id, k.feilkode,
                   k.sekunder_til_krasj, m.modulnavn, sp.spillnavn, sp.alias
            FROM swx_saker s
            JOIN swx_brukere b ON b.bruker_id = s.bruker_id
            JOIN swx_krasj k ON k.krasj_id = s.krasj_id
            JOIN swx_spill sp ON sp.spill_id = k.spill_id
            LEFT JOIN swx_moduler m ON m.modul_id = k.modul_id
            WHERE 1 = 1";

    $columns = [
        "sak_id"    => "s.sak_id",
        "bruker_id" => "s.bruker_id",
        "spill_id"  => "k.spill_id",
        "feilkode"  => "k.feilkode",
        "status"    => "s.status",
    ];
    $values = [];

    foreach ($columns as $filter => $column) {
        if (isset($filters[$filter])) {
            $sql .= " AND " . $column . " = ?";
            $values[] = $filters[$filter];
        }
    }

    $sql .= " ORDER BY s.oppdatert DESC, s.sak_id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);

    return $stmt->fetchAll();
}

// Shown to staff in the menu and on the front page.
function openTicketCount(PDO $pdo): int {
    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM swx_saker WHERE status <> 'lukket'"
    );

    return (int) $stmt->fetchColumn();
}

/**
 * Creates the crash, the ticket and the first post in one transaction.
 *
 * The game is stored on the crash, not on the ticket (3NF). The three
 * crash fields are NULL until updateCrash() fills them in. The first post
 * is the full description of the ticket.
 *
 * @return int The new sak_id.
 */
function createTicket(
    PDO $pdo,
    int $brukerId,
    int $spillId,
    string $kortBeskrivelse,
    string $tekst,
    string $vedlegg,
    ?string $vedleggFil = null
): int {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO swx_krasj (spill_id) VALUES (?)"
        );
        $stmt->execute([$spillId]);
        $krasjId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "INSERT INTO swx_saker
             (bruker_id, krasj_id, kort_beskrivelse, vedlegg, vedlegg_fil)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $brukerId,
            $krasjId,
            $kortBeskrivelse,
            $vedlegg,
            $vedleggFil
        ]);
        $sakId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "INSERT INTO swx_innlegg (sak_id, bruker_id, tekst)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$sakId, $brukerId, $tekst]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }

    return $sakId;
}

/**
 * Changes the status and tells the people on the ticket.
 *
 * When the ticket is escalated, every T2 gets the message too.
 */
function setStatus(
    PDO $pdo,
    array $ticket,
    string $status,
    int $actorId
): void {
    $stmt = $pdo->prepare(
        "UPDATE swx_saker SET status = ? WHERE sak_id = ?"
    );
    $stmt->execute([$status, $ticket["sak_id"]]);

    notifyTicket(
        $pdo,
        $ticket["sak_id"],
        $actorId,
        "Sak #" . $ticket["sak_id"] . " er nå " . label($status),
        "endret status fra " . label($ticket["status"]) . " til "
            . label($status) . ".",
        $status === "eskalert",
        sendEmail: $status === "eskalert"
    );
}

// ---------------------------------- CRASHES ----------------------------------
// Only finds modules that are in swx_moduler from before, and gives
// false for everything else, so nobody can fill the table by typing.
function moduleId(PDO $pdo, string $modulnavn): int|false {
    $stmt = $pdo->prepare(
        "SELECT modul_id FROM swx_moduler WHERE modulnavn = ?"
    );
    $stmt->execute([$modulnavn]);

    return $stmt->fetchColumn();
}

/**
 * Saves the three fields from a crash report on a crash.
 *
 * The error code and the module must exist in their own tables first,
 * because swx_krasj points at them with foreign keys.
 */
function updateCrash(
    PDO $pdo,
    int $krasjId,
    string $feilkode,
    string $modulnavn,
    int $sekunderTilKrasj
): void {
    $stmt = $pdo->prepare(
        "UPDATE swx_krasj
         SET feilkode = ?, modul_id = ?, sekunder_til_krasj = ?
         WHERE krasj_id = ?"
    );
    // findErrorCode() turns the alias, "C5", into the full code.
    $stmt->execute([
        findErrorCode($pdo, $feilkode),
        moduleId($pdo, $modulnavn),
        $sekunderTilKrasj,
        $krasjId
    ]);
}

/**
 * Finds a known error code from the full code or the alias.
 *
 * "C5" and "0xc0000005" both give "0xC0000005", the way it is written
 * in swx_feilkoder.
 *
 * @return string|false The full code, or false when it is not known.
 */
function findErrorCode(PDO $pdo, string $feilkode): string|false {
    $stmt = $pdo->prepare(
        "SELECT feilkode FROM swx_feilkoder
         WHERE feilkode = ? OR alias = ?"
    );
    $stmt->execute([$feilkode, $feilkode]);

    return $stmt->fetchColumn();
}

/**
 * Lets the bot answer and close a ticket when the crash is known.
 *
 * A crash is known when swx_kjente_krasj has a row with the same game,
 * error code and module. Seconds to crash are not compared.
 */
function closeKnownCrash(PDO $pdo, array $ticket): void {
    $stmt = $pdo->prepare(
        "SELECT kk.losning FROM swx_kjente_krasj kk
         JOIN swx_krasj k ON k.spill_id = kk.spill_id
             AND k.feilkode = kk.feilkode
             AND k.modul_id = kk.modul_id
         WHERE k.krasj_id = ?"
    );
    $stmt->execute([$ticket["krasj_id"]]);
    $losning = $stmt->fetchColumn();

    if ($losning === false) {
        return;
    }

    $bot = findUser($pdo, "brukernavn", BOT_BRUKERNAVN);

    $tekst = "Dette er en kjent krasj. " . $losning . " Saken er lukket "
        . "automatisk. Du kan gjenåpne den hvis løsningen ikke hjelper.";

    $innleggId = addPost($pdo, $ticket["sak_id"], $bot["bruker_id"], $tekst);
    notifyTicket(
        $pdo,
        $ticket["sak_id"],
        $bot["bruker_id"],
        "Nytt svar i sak #" . $ticket["sak_id"],
        "svarte:\n" . $tekst,
        sendEmail: true,
        innleggId: $innleggId
    );
    setStatus($pdo, $ticket, "lukket", $bot["bruker_id"]);
}

// ----------------------------------- POSTS -----------------------------------
// The posts in a ticket, oldest first, with the author's name and role.
function ticketPosts(PDO $pdo, int $sakId): array {
    $stmt = $pdo->prepare(
        "SELECT i.*, b.brukernavn, b.profilbilde, r.rolle FROM swx_innlegg i
         JOIN swx_brukere b ON b.bruker_id = i.bruker_id
         JOIN swx_roller r ON r.bruker_id = i.bruker_id
         WHERE i.sak_id = ?
         ORDER BY i.innlegg_id"
    );
    $stmt->execute([$sakId]);

    return $stmt->fetchAll();
}

// A new post also counts as a change to the ticket, so oppdatert is set.
function addPost(PDO $pdo, int $sakId, int $brukerId, string $tekst): int {
    $stmt = $pdo->prepare(
        "INSERT INTO swx_innlegg (sak_id, bruker_id, tekst)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$sakId, $brukerId, $tekst]);
    $innleggId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare(
        "UPDATE swx_saker SET oppdatert = NOW() WHERE sak_id = ?"
    );
    $stmt->execute([$sakId]);

    return $innleggId;
}

function findPost(PDO $pdo, int $innleggId): array|false {
    $stmt = $pdo->prepare(
        "SELECT i.*, b.brukernavn, b.profilbilde, r.rolle FROM swx_innlegg i
         JOIN swx_brukere b ON b.bruker_id = i.bruker_id
         JOIN swx_roller r ON r.bruker_id = i.bruker_id
         WHERE i.innlegg_id = ?"
    );
    $stmt->execute([$innleggId]);

    return $stmt->fetch();
}

/**
 * The latest posts by one user, for the public profile.
 *
 * Standard users only see posts in their own tickets, so the profile
 * never shows text from another user's report.
 */
function userPosts(PDO $pdo, int $brukerId): array {
    $sql = "SELECT i.*, s.kort_beskrivelse FROM swx_innlegg i
            JOIN swx_saker s ON s.sak_id = i.sak_id
            WHERE i.bruker_id = ?";
    $values = [$brukerId];

    if (!isStaff()) {
        $sql .= " AND s.bruker_id = ?";
        $values[] = $_SESSION["bruker_id"];
    }

    $sql .= " ORDER BY i.innlegg_id DESC LIMIT 20";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);

    return $stmt->fetchAll();
}

// ------------------------------ ASSIGNED STAFF -------------------------------
// Several staff can work on one ticket, so they have their own table.
function ticketAssignees(PDO $pdo, int $sakId): array {
    $stmt = $pdo->prepare(
        "SELECT b.bruker_id, b.brukernavn, r.rolle
         FROM swx_sak_ansvarlige a
         JOIN swx_brukere b ON b.bruker_id = a.bruker_id
         JOIN swx_roller r ON r.bruker_id = a.bruker_id
         WHERE a.sak_id = ?
         ORDER BY b.brukernavn"
    );
    $stmt->execute([$sakId]);

    return $stmt->fetchAll();
}

// A ticket can only be escalated when a T2 is assigned to it, because
// T2 is who an escalated ticket goes to.
function canEscalate(array $assignees): bool {
    foreach ($assignees as $assignee) {
        if ($assignee["rolle"] === "t2") {
            return true;
        }
    }

    return false;
}

// Everyone who can be assigned to a ticket.
function staffUsers(PDO $pdo): array {
    $stmt = $pdo->query(
        "SELECT b.bruker_id, b.brukernavn, r.rolle FROM swx_brukere b
         JOIN swx_roller r ON r.bruker_id = b.bruker_id
         WHERE r.rolle IN ('t1', 't2', 'admin') AND b.sperret = 0
         ORDER BY b.brukernavn"
    );

    return $stmt->fetchAll();
}
