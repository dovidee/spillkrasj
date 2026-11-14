<?php
// The stack trace is not logged, because it can contain passwords.
// Does not catch fatal errors and syntax errors.

// ---------------------------------- ERRORS -----------------------------------
// Warnings like "Undefined array key" become exceptions, so they stop the
// page instead of going on with wrong data.

set_error_handler(function (
    int $level,
    string $message,
    string $file,
    int $line
): bool {
    // Errors that should not be reported, for example with @, go on to
    // PHP's own error handling.
    if (!(error_reporting() & $level)) {
        return false;
    }
    throw new ErrorException($message, 0, $level, $file, $line);
});

// -------------------------------- EXCEPTIONS ---------------------------------
// Runs when an exception is not caught by try/catch, for example a
// PDOException from a query. The page stops afterwards.
set_exception_handler(function (Throwable $exception): void {
    $details = get_class($exception) . ": " . $exception->getMessage()
        . " in " . $exception->getFile() . ":" . $exception->getLine();
    error_log($details);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo "Noe gikk galt. Prøv igjen senere.";

    // After ?debug=1 a logged-in admin gets the real error. hasRole() is
    // not used, because the error can come before security.inc.php loads.
    if (!empty($_SESSION["debug"])
        && ($_SESSION["rolle"] ?? "") === "admin") {
        echo "<pre>" . htmlspecialchars($details, ENT_QUOTES, "UTF-8")
            . "</pre>";
    }
});
