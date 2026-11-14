<?php
// Users, finding them, creating them, passwords and reset links.

// The hash of a random password that nobody knows. login.php checks the
// password against it when the e-mail is unknown, so a wrong e-mail takes
// as long as a wrong password.
const DUMMY_HASH = '$argon2id$v=19$m=65536,t=4,p=1$WHBzZ21WMGp2d29xclVXSQ$8JzW7bLYnv2/x220E7MMKg+7VLIctrXNeRt9+6+VgJc';

/**
 * Finds one user, with the role from swx_roller.
 *
 * A placeholder can only stand for a value, not for a column name, so
 * $column is checked against a fixed list before it goes into the SQL.
 *
 * @return array|false The user, or false when nobody matches.
 */
function findUser(PDO $pdo, string $column, string $value): array|false {
    if (!in_array($column, ["bruker_id", "epost", "brukernavn"], true)) {
        return false;
    }

    $stmt = $pdo->prepare(
        "SELECT b.*, r.rolle FROM swx_brukere b
         JOIN swx_roller r ON r.bruker_id = b.bruker_id
         WHERE b." . $column . " = ?"
    );
    $stmt->execute([$value]);

    return $stmt->fetch();
}

/**
 * Creates a user and the role in one transaction.
 *
 * Both rows are saved or none, so a user can never exist without a role.
 * Argon2id needs a lot of memory per attempt, so the hash is expensive to
 * crack.
 *
 * @return int The new bruker_id.
 */
function createUser(
    PDO $pdo,
    string $brukernavn,
    string $epost,
    #[\SensitiveParameter] string $passord,
    string $rolle
): int {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO swx_brukere (brukernavn, passord, epost)
             VALUES (?, ?, ?)"
        );
        $hash = password_hash($passord, PASSWORD_ARGON2ID);
        $stmt->execute([$brukernavn, $hash, $epost]);
        $brukerId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "INSERT INTO swx_roller (bruker_id, rolle) VALUES (?, ?)"
        );
        $stmt->execute([$brukerId, $rolle]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }

    return $brukerId;
}

// Used both by the profile page and by the reset link.
function changePassword(
    PDO $pdo,
    int $brukerId,
    #[\SensitiveParameter] string $passord
): void {
    $stmt = $pdo->prepare(
        "UPDATE swx_brukere SET passord = ? WHERE bruker_id = ?"
    );
    $hash = password_hash($passord, PASSWORD_ARGON2ID);
    $stmt->execute([$hash, $brukerId]);
}

/**
 * Builds a signed link for resetting the password.
 *
 * HMAC means no codes have to be stored, and the link dies when the
 * password is changed, because the password hash is part of the
 * signature. SITE_URL instead of the Host header, against forged links.
 *
 * @link https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html
 * @return string The whole link, with e-mail, expiry time and HMAC.
 */
function resetLink(array $user): string {
    // 15 minutes.
    $expires = time() + 900;

    return SITE_URL . "new-password.php?" . http_build_query([
        "epost"   => $user["epost"],
        "expires" => $expires,
        "hmac"    => resetHmac($user, $expires),
    ]);
}

/**
 * Checks a link from resetLink().
 *
 * The user must exist, the link must not have expired and the HMAC must
 * be right. hash_equals() against timing attacks, as in checkCsrf().
 */
function isValidResetLink(
    array|false $user,
    int $expires,
    #[\SensitiveParameter] string $hmac
): bool {
    return $user !== false
        && $expires >= time()
        && hash_equals(resetHmac($user, $expires), $hmac);
}

// json_encode() keeps the fields apart, so different values never give
// the same text to sign.
function resetHmac(array $user, int $expires): string {
    $hmacInput = json_encode(
        [strtolower($user["epost"]), $expires, $user["passord"]]
    );

    return hash_hmac("sha256", $hmacInput, SECRET_KEY);
}
