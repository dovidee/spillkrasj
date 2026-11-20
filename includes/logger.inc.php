<?php
// Writes events to the end of a log file and reads the newest ones back.

const LOG_FILE = DATA_DIR . "\\events.log";

/**
 * Writes one event as a new line at the end of the log file.
 *
 * Line breaks in the message are replaced with spaces, so one event is
 * always exactly one line. FILE_APPEND adds to the end instead of
 * overwriting, and LOCK_EX stops two requests from writing at the same
 * time and mixing their lines.
 *
 * @return bool False when the file could not be written to.
 */
function logEvent(string $message): bool {
    if (!is_dir(DATA_DIR) && !@mkdir(DATA_DIR, recursive: true)) {
        error_log("[LOGG] Kunne ikke lage " . DATA_DIR);
        return false;
    }

    $oneLine = str_replace(["\r\n", "\r", "\n"], " ", trim($message));
    $line = date("Y-m-d H:i:s") . " | " . $oneLine . PHP_EOL;

    $written = @file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);

    if ($written === false) {
        error_log("[LOGG] Kunne ikke skrive til " . LOG_FILE);
    }

    return $written !== false;
}

/**
 * Reads the newest events from the log file.
 *
 * file() gives one array element per line. array_slice() with a
 * negative offset takes the last lines, and array_reverse() puts the
 * newest first.
 *
 * @return string[] Up to $count lines, newest first. Empty when the log
 *                  file does not exist yet.
 */
function latestEvents(int $count = 10): array {
    if (!is_file(LOG_FILE)) {
        return [];
    }

    $lines = file(LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    return array_reverse(array_slice($lines, -$count));
}
