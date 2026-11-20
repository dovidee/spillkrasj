<?php
// Security functions for XSS, CSRF, bots, login, roles and redirects.

// ------------------------------------ XSS ------------------------------------
// Against XSS, < > " ' & are shown as text instead of being run.
function escapeHtml(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

/**
 * Makes a value safe to open in Excel (CSV injection).
 *
 * Excel runs a cell that starts with =, +, -, @, tab or carriage return
 * as a formula. A ' in front makes Excel show the value as text instead.
 *
 * @return string The value, with a ' in front when it could be a formula.
 */
function csvSafeValue(string $value): string {
    if ($value !== "" && str_contains("=+-@\t\r", $value[0])) {
        return "'" . $value;
    }

    return $value;
}

// ----------------------------------- CSRF ------------------------------------
/**
 * Builds a hidden form field with the session's CSRF token.
 *
 * Creates the token on first use. bin2hex(), because raw bytes are often
 * not valid UTF-8 for escapeHtml(). The token is in the form and never in
 * the URL, where it could leak through the Referer header.
 */
function csrfField(): string {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf" value="'
        . escapeHtml($_SESSION["csrf"]) . '">';
}

/**
 * Stops POST requests that do not carry the session's CSRF token.
 *
 * Does nothing on GET, because only POST changes anything. Must be called
 * before any output, since it sets the status code. hash_equals() against
 * timing attacks, with the known value first.
 *
 * @link https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
 */
function checkCsrf(): void {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        return;
    }

    $token = $_POST["csrf"] ?? "";

    if (!is_string($token) || empty($_SESSION["csrf"])
        || !hash_equals($_SESSION["csrf"], $token)) {
        http_response_code(403);
        require __DIR__ . "/../views/error-page.inc.php";
        exit;
    }

    // A used token is thrown away, so the same form cannot be sent again.
    unset($_SESSION["csrf"]);
}

// ------------------------------------ BOT ------------------------------------
// A person needs at least this many seconds to fill in a form.
const FORM_MIN_SECONDS = 2;

/**
 * Builds a hidden form field with the time the form was made.
 *
 * checkBot() compares it with the time the form comes back. A person
 * never sees the field, and a bot that sends the form at once is stopped.
 */
function botField(): string {
    return '<input type="hidden" name="skjematid" value="' . time() . '">';
}

/**
 * Stops POST requests that look like they come from a bot.
 *
 * A bot often has no User-Agent, and sends the form faster than a person
 * can. Does nothing on GET. Must be called before any output, since it
 * sets the status code. Both checks can be faked by a bot that tries, so
 * this slows down the simple bots and is not a full rate limit.
 */
function checkBot(): void {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        return;
    }

    $userAgent = inputText($_SERVER, "HTTP_USER_AGENT");
    $skjematid = inputText($_POST, "skjematid");

    // Only digits, because (int) turns "abc" into 0, which would look
    // like a form from 1970 that a person spent a long time on.
    $isTime = preg_match('/^\d{1,10}$/', $skjematid) === 1;
    $seconds = time() - (int) $skjematid;

    if ($userAgent === "" || !$isTime || $seconds < FORM_MIN_SECONDS) {
        http_response_code(429);
        require __DIR__ . "/../views/error-page.inc.php";
        exit;
    }
}

// ----------------------------------- LOGIN -----------------------------------
// Against guessing of passwords, the account is locked for
// LOGIN_LOCK_MINUTES after LOGIN_MAX_ATTEMPTS wrong passwords.
const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCK_MINUTES = 15;

// The time is compared in the database with NOW(), so PHP and MySQL
// cannot disagree about the time zone.
function isLoginLocked(PDO $pdo, int $brukerId): bool {
    $stmt = $pdo->prepare(
        "SELECT 1 FROM swx_brukere
         WHERE bruker_id = ? AND laast_til > NOW()"
    );
    $stmt->execute([$brukerId]);

    return $stmt->fetchColumn() !== false;
}

/**
 * Counts one wrong password, and locks the account on the last attempt.
 *
 * The counting is done in the SQL, so two attempts at the same time are
 * both counted. The second UPDATE only finds the row when the limit is
 * reached, and starts the count again for the next round.
 */
function addFailedLogin(PDO $pdo, int $brukerId): bool {
    $stmt = $pdo->prepare(
        "UPDATE swx_brukere
         SET feilede_innlogginger = feilede_innlogginger + 1
         WHERE bruker_id = ?"
    );
    $stmt->execute([$brukerId]);

    $stmt = $pdo->prepare(
        "UPDATE swx_brukere
         SET feilede_innlogginger = 0,
             laast_til = DATE_ADD(NOW(), INTERVAL ? MINUTE)
         WHERE bruker_id = ? AND feilede_innlogginger >= ?"
    );
    $stmt->execute([LOGIN_LOCK_MINUTES, $brukerId, LOGIN_MAX_ATTEMPTS]);

    return $stmt->rowCount() === 1;
}

// After a login that works, the count starts from 0 again.
function resetFailedLogins(PDO $pdo, int $brukerId): void {
    $stmt = $pdo->prepare(
        "UPDATE swx_brukere
         SET feilede_innlogginger = 0, laast_til = NULL
         WHERE bruker_id = ?"
    );
    $stmt->execute([$brukerId]);
}

// A login is complete when the session holds bruker_id, brukernavn and
// rolle, which login.php sets together.
function isLoggedIn(): bool {
    return isset(
        $_SESSION["bruker_id"],
        $_SESSION["brukernavn"],
        $_SESSION["rolle"]
    );
}

/**
 * Sends visitors who are not logged in to the login page.
 *
 * Reads sperret and rolle again on every page, so a banned user is thrown
 * out and a changed role works at once. Must be called before any output,
 * since it sends a header.
 */
function requireLogin(PDO $pdo): void {
    if (!isLoggedIn()) {
        redirect("login.php");
    }

    $stmt = $pdo->prepare(
        "SELECT b.sperret, r.rolle FROM swx_brukere b
         JOIN swx_roller r ON r.bruker_id = b.bruker_id
         WHERE b.bruker_id = ?"
    );
    $stmt->execute([$_SESSION["bruker_id"]]);
    $user = $stmt->fetch();

    if (!$user || $user["sperret"]) {
        $_SESSION = [];
        redirect("login.php?message=banned");
    }

    $_SESSION["rolle"] = $user["rolle"];
}

// ----------------------------------- ROLES -----------------------------------
// $roller is the list of roles that are allowed, for example ["admin"].
function hasRole(array $roller): bool {
    return isLoggedIn() && in_array($_SESSION["rolle"], $roller, true);
}

// T1, T2 and admin are the support staff.
function isStaff(): bool {
    return hasRole(["t1", "t2", "admin"]);
}

// --------------------------------- REDIRECT ----------------------------------
// 303 See Other tells the browser to fetch the new address with GET, which
// is what Post/Redirect/Get needs. header("Location") alone sends 302.
function redirect(string $url): void {
    header("Location: " . $url, true, 303);
    exit;
}
