<?php
// Builds the newsletter as HTML and sends it as e-mail with the logo
// embedded inside the message.

const LOGO_FILE = __DIR__ . "/../frontend/spillkrasj-logo-email.png";

const NEWS = [
    [
        "tittel" => "Rainbow Six Siege: ny sesong er ute",
        "tekst" => "Nye operatører og endringer i rangert. Har du fått"
            . " krasj etter oppdateringen, send oss en sak.",
        "lenke" => "https://store.steampowered.com/app/359550/",
    ],
    [
        "tittel" => "Dead by Daylight: kjente feil etter patchen",
        "tekst" => "Utvikleren har publisert en liste over kjente feil"
            . " og når de blir rettet.",
        "lenke" => "https://deadbydaylight.com/news/",
    ],
    [
        "tittel" => "RuneLite: oppdater klienten",
        "tekst" => "Gamle versjoner av RuneLite kan krasje ved"
            . " innlogging. Last ned siste versjon fra nettsiden.",
        "lenke" => "https://runelite.net/",
    ],
];

/**
 * Builds the newsletter as one HTML document.
 *
 * E-mail programs ignore <style> and external CSS, so all styling is
 * inline, and the layout uses a table, which Outlook handles best.
 *
 * @param string $logoSrc "cid:logo" in the e-mail, the local file in the
 *                        preview on the web page.
 * @return string The whole HTML document.
 */
function newsletterHtml(string $logoSrc): string {
    $nyheter = "";
    foreach (NEWS as $nyhet) {
        $nyheter .= "<tr><td style=\"padding:16px 24px;"
            . "border-bottom:1px solid #333;\">"
            . "<h2 style=\"margin:0 0 8px;color:#fdc700;font-size:18px;\">"
            . escapeHtml($nyhet["tittel"]) . "</h2>"
            . "<p style=\"margin:0 0 8px;color:#e5e5e5;\">"
            . escapeHtml($nyhet["tekst"]) . "</p>"
            . "<a href=\"" . escapeHtml($nyhet["lenke"]) . "\""
            . " style=\"color:#f54900;\">Les mer</a>"
            . "</td></tr>";
    }

    return "<!DOCTYPE html><html lang=\"no\"><head>"
        . "<meta charset=\"UTF-8\"><title>Nyhetsbrev fra SpillKrasj</title>"
        . "</head><body style=\"margin:0;background:#111;"
        . "font-family:Arial,sans-serif;\">"
        . "<table role=\"presentation\" width=\"100%\" cellpadding=\"0\""
        . " cellspacing=\"0\" style=\"max-width:600px;margin:0 auto;"
        . "background:#1a1a1a;\">"
        . "<tr><td style=\"padding:24px;text-align:center;\">"
        . "<img src=\"" . escapeHtml($logoSrc) . "\" alt=\"SpillKrasj\""
        . " width=\"200\" style=\"display:block;margin:0 auto;\">"
        . "<p style=\"color:#e5e5e5;margin:16px 0 0;\">"
        . "Nyheter for spillere som krasjer</p>"
        . "</td></tr>"
        . $nyheter
        . "<tr><td style=\"padding:24px;color:#999;font-size:12px;"
        . "text-align:center;\">"
        . "SpillKrasj, kundestøtte for spillere<br>"
        . "Eksempelveien 1, 0123 Oslo<br>"
        . "<a href=\"mailto:support@spillkrasj.no\" style=\"color:#999;\">"
        . "support@spillkrasj.no</a><br><br>"
        . "Du får denne e-posten fordi du abonnerer på nyhetsbrevet.<br>"
        . "<a href=\"" . escapeHtml(SITE_URL . "profile.php?tab=varsler")
        . "\" style=\"color:#999;\">Meld deg av under Varsler</a>"
        . "</td></tr></table></body></html>";
}

/**
 * Sends the newsletter to one address with mail().
 *
 * The message is multipart/related: the first part is the HTML, the
 * second is the logo. The HTML shows the logo with cid:logo, which
 * matches the Content-ID of the logo part. A random boundary separates
 * the parts.
 *
 * The caller must check $epost with FILTER_VALIDATE_EMAIL first, so a
 * line break can not add extra headers (header injection).
 *
 * @return bool True when mail() handed the message to the mail server.
 */
function sendNewsletter(string $epost): bool {
    $boundary = bin2hex(random_bytes(16));
    $logo = file_get_contents(LOGO_FILE);

    $headere = [
        "MIME-Version" => "1.0",
        "From" => "SpillKrasj <nyhetsbrev@spillkrasj.no>",
        "Content-Type" => "multipart/related; boundary=\"" . $boundary . "\"",
    ];

    // Base64 keeps æ, ø, å and the picture intact, and chunk_split()
    // breaks the text into lines of 76 characters, as e-mail requires.
    $body = "--" . $boundary . "\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode(newsletterHtml("cid:logo")))
        . "--" . $boundary . "\r\n"
        . "Content-Type: image/png\r\n"
        . "Content-Transfer-Encoding: base64\r\n"
        . "Content-ID: <logo>\r\n"
        . "Content-Disposition: inline\r\n\r\n"
        . chunk_split(base64_encode($logo))
        . "--" . $boundary . "--\r\n";

    return mail(
        emailRecipient($epost),
        "Nyhetsbrev fra SpillKrasj",
        $body,
        $headere
    );
}
