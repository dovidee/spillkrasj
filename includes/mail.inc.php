<?php
function emailRecipient(string $epost): string {
    if (MAIL_REDIRECT_TO !== "") {
        return MAIL_REDIRECT_TO;
    }

    return $epost;
}

function sendEmail(string $epost, string $emne, string $melding): bool {
    $headers = [
        "MIME-Version" => "1.0",
        "From" => "SpillKrasj <noreply@spillkrasj.no>",
        "Content-Type" => "text/plain; charset=UTF-8",
        "Content-Transfer-Encoding" => "base64",
    ];

    $sent = @mail(
        emailRecipient($epost),
        "=?UTF-8?B?" . base64_encode($emne) . "?=",
        chunk_split(base64_encode($melding)),
        $headers
    );

    if (!$sent) {
        error_log("[E-POST] Kunne ikke sende: " . $emne);
    }

    return $sent;
}

function sendTicketEmail(
    string $epost,
    string $emne,
    array $post,
    int $sakId
): bool {
    $grense = bin2hex(random_bytes(16));
    $threadId = "<sak-" . $sakId . "@spillkrasj.no>";
    $iconFile = null;

    if ($post["rolle"] === "bot") {
        $iconFile = __DIR__ . "/../frontend/mascot-email.png";
    } elseif ($post["profilbilde"] !== null) {
        $iconFile = UPLOAD_DIR . "\\" . basename($post["profilbilde"]);
    }

    $hasIcon = $iconFile !== null && is_file($iconFile);
    $icon = "<b>" . escapeHtml(initials($post["brukernavn"])) . "</b>";

    if ($hasIcon) {
        $icon = "<img src=\"cid:ikon\" alt=\"\" width=\"48\" height=\"48\""
            . " style=\"border-radius:50%;\">";
    }

    $html = "<p>" . $icon . " <b>" . escapeHtml($post["brukernavn"])
        . "</b> " . escapeHtml(formatDateTime($post["opprettet"])) . "</p>"
        . "<p style=\"white-space:pre-line;\">"
        . escapeHtml($post["tekst"]) . "</p>"
        . "<p>" . escapeHtml(SITE_URL . "ticket.php?sak_id=" . $sakId)
        . "</p>";

    $headers = [
        "MIME-Version" => "1.0",
        "From" => "SpillKrasj <noreply@spillkrasj.no>",
        "Content-Type" => "multipart/related; boundary=\"" . $grense . "\"",
        "Message-ID" => "<" . bin2hex(random_bytes(8)) . ".sak-" . $sakId
            . "@spillkrasj.no>",
        "In-Reply-To" => $threadId,
        "References" => $threadId,
    ];

    $innhold = "--" . $grense . "\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($html));

    if ($hasIcon) {
        $extension = pathinfo($iconFile, PATHINFO_EXTENSION);
        $innhold .= "--" . $grense . "\r\n"
            . "Content-Type: " . DOWNLOAD_TYPES[$extension] . "\r\n"
            . "Content-Transfer-Encoding: base64\r\n"
            . "Content-ID: <ikon>\r\n"
            . "Content-Disposition: inline\r\n\r\n"
            . chunk_split(base64_encode(file_get_contents($iconFile)));
    }

    $innhold .= "--" . $grense . "--\r\n";

    $sent = @mail(
        emailRecipient($epost),
        "=?UTF-8?B?" . base64_encode($emne) . "?=",
        $innhold,
        $headers
    );

    if (!$sent) {
        error_log("[E-POST] Kunne ikke sende: " . $emne);
    }

    return $sent;
}
