<?php
// Security functions for XSS, CSRF, login, roles and redirects.

// ------------------------------------ XSS ------------------------------------
// Against XSS, < > " ' & are shown as text instead of being run.
function escapeHtml(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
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
        exit("Skjemaet er utløpt eller kom fra en annen side. "
            . "Gå tilbake, last siden på nytt og prøv igjen.");
    }

    // A used token is thrown away, so the same form cannot be sent again.
    unset($_SESSION["csrf"]);
}

// ----------------------------------- LOGIN -----------------------------------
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
 * Reads aktiv and rolle again on every page, so a banned user is thrown
 * out and a changed role works at once. Must be called before any output,
 * since it sends a header.
 */
function requireLogin(PDO $pdo): void {
    if (!isLoggedIn()) {
        redirect("login.php");
    }

    $stmt = $pdo->prepare(
        "SELECT b.aktiv, r.rolle FROM swx_brukere b
         JOIN swx_roller r ON r.bruker_id = b.bruker_id
         WHERE b.bruker_id = ?"
    );
    $stmt->execute([$_SESSION["bruker_id"]]);
    $user = $stmt->fetch();

    if (!$user || !$user["aktiv"]) {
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
