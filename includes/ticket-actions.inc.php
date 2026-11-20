<?php
// Handles the forms on ticket.php on POST. Uses $pdo, $ticket, $canReply
// and $canReopen, sets $errors, and redirects back when an action works.

$handling = inputText($_POST, "handling");
$sakId = $ticket["sak_id"];
$url = "ticket.php?sak_id=" . $sakId;

// ----------------------------------- REPLY -----------------------------------
if ($handling === "svar" && $canReply) {
    $tekst = mb_trim(inputText($_POST, "tekst"));
    $errors = lengthErrors($tekst, TEKST_MAX, "Svaret");

    if (empty($errors)) {
        $innleggId = addPost($pdo, $sakId, $_SESSION["bruker_id"], $tekst);
        notifyTicket(
            $pdo,
            $sakId,
            $_SESSION["bruker_id"],
            "Nytt svar i sak #" . $sakId,
            "svarte:\n" . $tekst,
            sendEmail: true,
            innleggId: $innleggId
        );
        redirect($url);
    }
}

// ---------------------------------- REOPEN -----------------------------------
if ($handling === "gjenapne" && $canReopen) {
    setStatus($pdo, $ticket, "apen", $_SESSION["bruker_id"]);
    redirect($url);
}

// Everything below is only for T1, T2 and admin.
if (!isStaff()) {
    return;
}

// ------------------------ STATUS, PRIORITY AND CRASH -------------------------
if ($handling === "oppdater") {
    $status = inputText($_POST, "status");
    $prioritet = inputText($_POST, "prioritet");
    $feilkode = mb_trim(inputText($_POST, "feilkode"));
    $modulnavn = mb_trim(inputText($_POST, "modulnavn"));
    $sekunderTilKrasj = mb_trim(inputText($_POST, "sekunder_til_krasj"));

    if (!in_array($status, STATUSES, true)
        || !in_array($prioritet, PRIORITIES, true)) {
        $errors[] = "Ugyldig status eller prioritet.";
    }

    // The crash fields can be left empty, but one of them needs all
    // three, like a row in a crash report.
    $hasCrashFields = $feilkode !== "" || $modulnavn !== ""
        || $sekunderTilKrasj !== "";

    if ($hasCrashFields) {
        $errors = array_merge(
            $errors,
            crashFieldErrors($pdo, $feilkode, $modulnavn, $sekunderTilKrasj)
        );
    }

    // Escalating sends the ticket to T2, so a T2 must be assigned first.
    // The same rule greys out Eskalert in the form.
    if ($status === "eskalert" && $ticket["status"] !== "eskalert"
        && !canEscalate(ticketAssignees($pdo, $sakId))) {
        $errors[] = "Sett en T2 på saken før du eskalerer den.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE swx_saker SET prioritet = ? WHERE sak_id = ?"
        );
        $stmt->execute([$prioritet, $sakId]);

        if ($hasCrashFields) {
            updateCrash(
                $pdo,
                $ticket["krasj_id"],
                $feilkode,
                $modulnavn,
                (int) $sekunderTilKrasj
            );
        }

        if ($status !== $ticket["status"]) {
            setStatus($pdo, $ticket, $status, $_SESSION["bruker_id"]);
        }

        redirect($url . "&message=updated");
    }
}

// ------------------------------ ASSIGNED STAFF -------------------------------
if ($handling === "tildel") {
    $assignee = findUser($pdo, "bruker_id", inputText($_POST, "bruker_id"));

    // Only staff can be assigned. INSERT IGNORE does nothing when the
    // person is already on the ticket.
    if ($assignee !== false
        && in_array($assignee["rolle"], ["t1", "t2", "admin"], true)) {
        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO swx_sak_ansvarlige (sak_id, bruker_id)
             VALUES (?, ?)"
        );
        $stmt->execute([$sakId, $assignee["bruker_id"]]);

        if ($assignee["bruker_id"] !== $_SESSION["bruker_id"]) {
            addInboxMessage(
                $pdo,
                $assignee["bruker_id"],
                $sakId,
                "Du er satt på sak #" . $sakId,
                $ticket["kort_beskrivelse"]
            );
        }
    }

    redirect($url);
}

if ($handling === "fjernansvarlig") {
    $stmt = $pdo->prepare(
        "DELETE FROM swx_sak_ansvarlige WHERE sak_id = ? AND bruker_id = ?"
    );
    $stmt->execute([$sakId, (int) inputText($_POST, "bruker_id")]);

    redirect($url);
}

// ----------------------------------- LOCK ------------------------------------
// A locked ticket takes no replies from the user and cannot be reopened
// by the user.
if ($handling === "laas") {
    $laast = 1;

    if ($ticket["laast"]) {
        $laast = 0;
    }

    $stmt = $pdo->prepare(
        "UPDATE swx_saker SET laast = ? WHERE sak_id = ?"
    );
    $stmt->execute([$laast, $sakId]);

    redirect($url);
}

// ------------------------------ DELETE A REPLY -------------------------------
if ($handling === "slettinnlegg" && hasRole(["admin"])) {
    $innleggId = (int) inputText($_POST, "innlegg_id");

    // The first post is the description of the ticket and cannot be
    // deleted.
    $stmt = $pdo->prepare(
        "SELECT MIN(innlegg_id) FROM swx_innlegg WHERE sak_id = ?"
    );
    $stmt->execute([$sakId]);
    $firstPostId = (int) $stmt->fetchColumn();

    if ($innleggId !== $firstPostId) {
        $stmt = $pdo->prepare(
            "DELETE FROM swx_innlegg WHERE innlegg_id = ? AND sak_id = ?"
        );
        $stmt->execute([$innleggId, $sakId]);

        if ($stmt->rowCount() === 1) {
            logEvent("[SLETTET-INNLEGG] " . $_SESSION["brukernavn"]
                . " slettet innlegg #" . $innleggId . " i sak #" . $sakId
                . ".");
        }
    }

    redirect($url);
}
