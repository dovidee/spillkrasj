<?php
// The inbox. One table holds both kinds of message, type "varsel" is a
// notice to one user and type "henvendelse" comes from Kontakt oss.

function addInboxMessage(
    PDO $pdo,
    int $brukerId,
    ?int $sakId,
    string $emne,
    string $melding
): void {
    $stmt = $pdo->prepare(
        "INSERT INTO swx_innboks (type, bruker_id, sak_id, emne, melding)
         VALUES ('varsel', ?, ?, ?, ?)"
    );
    $stmt->execute([$brukerId, $sakId, $emne, $melding]);
}

/**
 * Tells the owner and the assigned staff about a change in a ticket.
 *
 * UNION removes duplicates, so someone who is both owner and assigned
 * gets one message. $includeT2 adds every T2, used when a ticket is
 * escalated.
 */
function notifyTicket(
    PDO $pdo,
    int $sakId,
    int $actorId,
    string $emne,
    string $melding,
    bool $includeT2 = false,
    bool $sendEmail = false,
    ?int $innleggId = null
): void {
    $stmt = $pdo->prepare(
        "SELECT bruker_id FROM swx_saker WHERE sak_id = ?
         UNION
         SELECT bruker_id FROM swx_sak_ansvarlige WHERE sak_id = ?"
    );
    $stmt->execute([$sakId, $sakId]);
    $recipients = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($includeT2) {
        $stmt = $pdo->query(
            "SELECT bruker_id FROM swx_roller WHERE rolle = 't2'"
        );
        $recipients = array_merge(
            $recipients,
            $stmt->fetchAll(PDO::FETCH_COLUMN)
        );
    }

    $actor = findUser($pdo, "bruker_id", (string) $actorId);
    $melding = $actor["brukernavn"] . " " . $melding;

    $post = false;

    if ($innleggId !== null) {
        $post = findPost($pdo, $innleggId);
    }

    foreach (array_unique($recipients) as $brukerId) {
        // Nobody gets a message about their own change.
        if ((int) $brukerId !== $actorId) {
            addInboxMessage($pdo, (int) $brukerId, $sakId, $emne, $melding);

            if ($sendEmail) {
                $recipient = findUser($pdo, "bruker_id", (string) $brukerId);

                if ($recipient !== false && $recipient["varsel_svar"]
                    && $post !== false) {
                    sendTicketEmail(
                        $recipient["epost"],
                        $emne,
                        $post,
                        $sakId
                    );
                } elseif ($recipient !== false && $recipient["varsel_svar"]) {
                    sendEmail(
                        $recipient["epost"],
                        $emne,
                        $melding . "\n\n" . SITE_URL . "ticket.php?sak_id="
                            . $sakId
                    );
                }
            }
        }
    }
}

// The part of the WHERE that says which messages a user may see. Messages
// from Kontakt oss have no recipient, all staff share them.
function inboxAccess(bool $isStaff): string {
    if ($isStaff) {
        return "(bruker_id = ? OR type = 'henvendelse')";
    }

    return "bruker_id = ?";
}

function inboxMessages(PDO $pdo, int $brukerId, bool $isStaff): array {
    $stmt = $pdo->prepare(
        "SELECT * FROM swx_innboks
         WHERE slettet = 0 AND " . inboxAccess($isStaff) . "
         ORDER BY opprettet DESC, innboks_id DESC"
    );
    $stmt->execute([$brukerId]);

    return $stmt->fetchAll();
}

// The message is only marked as deleted, the row stays in the database.
function deleteInboxMessage(
    PDO $pdo,
    int $innboksId,
    int $brukerId,
    bool $isStaff
): void {
    $stmt = $pdo->prepare(
        "UPDATE swx_innboks SET slettet = 1
         WHERE innboks_id = ? AND " . inboxAccess($isStaff)
    );
    $stmt->execute([$innboksId, $brukerId]);
}
