<?php
// Small helpers for the views. They have no data of their own.

/**
 * Shows the start screen and stops the page.
 *
 * Used by index.php for the setup, and by db.inc.php when the site cannot
 * start. $steps is a list of ["text" => ..., "ok" => true or false], and
 * one step that is not ok turns the screen into an error with a retry
 * button.
 */
function showStartScreen(array $steps): void {
    require __DIR__ . "/../views/start-screen.inc.php";
    exit;
}

// aria-current="page" makes screen readers read out "current page".
function currentPageAttribute(bool $active): string {
    return $active ? 'aria-current="page"' : "";
}

function formatDate(string $date): string {
    return date("d.m.Y", strtotime($date));
}

function formatDateTime(string $date): string {
    return date("d.m.Y H:i", strtotime($date));
}

// $type is ok, feil or info. Shown by views/status-popup.inc.php.
function statusMessage(
    string $title,
    string $text,
    string $type = "ok"
): array {
    return ["title" => $title, "text" => $text, "type" => $type];
}

// The first two letters of the username are the profile picture.
function initials(string $brukernavn): string {
    return mb_strtoupper(mb_substr($brukernavn, 0, 2));
}

// The database stores "apen" and "hoy", the user reads "Åpen" and "Høy".
function label(string $value): string {
    $labels = [
        "apen"             => "Åpen",
        "under_behandling" => "Under behandling",
        "eskalert"         => "Eskalert",
        "lukket"           => "Lukket",
        "lav"              => "Lav",
        "middels"          => "Middels",
        "hoy"              => "Høy",
        "kritisk"          => "Kritisk",
        "bruker"           => "Bruker",
        "t1"               => "Kundestøtte T1",
        "t2"               => "Kundestøtte T2",
        "admin"            => "Admin",
        "bot"              => "Bot",
    ];

    return $labels[$value] ?? $value;
}

// Status and priority have different values, so they can share one table.
function badgeClass(string $value): string {
    $classes = [
        "apen"             => "merke-gronn",
        "under_behandling" => "merke-gul",
        "eskalert"         => "merke-rosa",
        "middels"          => "merke-oransje",
        "hoy"              => "merke-rosa",
        "kritisk"          => "merke-fuchsia",
    ];

    return $classes[$value] ?? "merke-noytral";
}
