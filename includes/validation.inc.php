<?php
// Validation for all forms. Every ...Errors() function returns a list of
// error messages, which is empty when the input is accepted.

// ---------------------------------- LIMITS -----------------------------------
// Longest legal e-mail address (RFC 5321).
const EPOST_MAX = 254;
// NIST SP 800-63B-4, minimum 15 characters with mb_strlen(), maximum 128
// bytes with strlen(), which is at least 64 characters also with æøå.
const PASSORD_MAX = 128;
const PASSORD_MIN = 15;
const NAVN_MAX = 100;
const EMNE_MAX = 150;
const KORT_BESKRIVELSE_MAX = 150;
const MELDING_MAX = 5000;
const TEKST_MAX = 5000;

// ----------------------------------- INPUT -----------------------------------
// Empty string also when someone sends field[]=x to get an array.
function inputText(array $source, string $field): string {
    return is_string($source[$field] ?? null) ? $source[$field] : "";
}

// ----------------------------------- USER ------------------------------------
function usernameErrors(string $brukernavn): array {
    $errors = [];

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $brukernavn)) {
        $errors[] = "Brukernavnet må være 3 til 30 tegn, bare a-z, tall "
            . "og understrek.";
    }

    return $errors;
}

function emailErrors(string $epost): array {
    $errors = [];

    // === false, because filter_var() returns the address, not true.
    if (strlen($epost) > EPOST_MAX
        || filter_var($epost, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "Skriv inn en gyldig e-postadresse.";
    }

    return $errors;
}

function phoneErrors(string $mobilnummer): array {
    $errors = [];

    if (!preg_match('/^\+?\d{8,15}$/', $mobilnummer)) {
        $errors[] = "Mobilnummer må ha 8 til 15 siffer og eventuelt + "
            . "foran.";
    }

    return $errors;
}

/**
 * Checks a new password against NIST SP 800-63B-4.
 *
 * The rules, in order, are at least PASSORD_MIN characters, at most
 * PASSORD_MAX bytes, no "spillkrasj", the e-mail or the part before @, and
 * not only spaces. No demand for digits or special characters, because
 * NIST forbids such rules.
 *
 * @link https://pages.nist.gov/800-63-4/sp800-63b.html
 */
function passwordErrors(
    #[\SensitiveParameter] string $passord,
    #[\SensitiveParameter] string $bekreftpassord,
    string $epost
): array {
    $errors = [];

    // NIST, block words about the service and the user. Words under 4
    // characters are skipped.
    $isWeakPassword = false;
    $emailName = explode("@", $epost)[0];

    foreach (["spillkrasj", $epost, $emailName] as $word) {
        if (strlen($word) >= 4
            && str_contains(strtolower($passord), strtolower($word))) {
            $isWeakPassword = true;
        }
    }

    if (mb_strlen($passord) < PASSORD_MIN) {
        $errors[] = "Passordet må være minst " . PASSORD_MIN . " tegn.";
    } elseif (strlen($passord) > PASSORD_MAX) {
        $errors[] = "Passordet er for langt.";
    } elseif ($isWeakPassword) {
        $errors[] = "Passordet kan ikke inneholde e-posten din eller "
            . "\"spillkrasj\".";
    } elseif (mb_trim($passord) === "") {
        // trim() does not remove Unicode spaces like the ones from Word.
        $errors[] = "Passord kan ikke bare være mellomrom.";
    }

    if ($passord !== $bekreftpassord) {
        $errors[] = "Passordene er ikke like.";
    }

    return $errors;
}

// ----------------------------------- TEXT ------------------------------------
// $label is the name of the field in the error message, "Emnet".
function lengthErrors(string $text, int $max, string $label): array {
    $errors = [];

    if ($text === "" || mb_strlen($text) > $max) {
        $errors[] = $label . " må være mellom 1 og " . $max . " tegn.";
    }

    return $errors;
}

// ---------------------------------- UPLOAD -----------------------------------
function uploadErrors(mixed $file): array {
    if (!is_array($file) || !is_int($file["error"] ?? null)
        || !is_string($file["name"] ?? null)
        || !is_string($file["tmp_name"] ?? null)
        || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return ["Velg en fil å laste opp."];
    }

    if ($file["error"] === UPLOAD_ERR_INI_SIZE
        || $file["error"] === UPLOAD_ERR_FORM_SIZE
        || $file["size"] > MAX_UPLOAD_BYTES) {
        return ["Filen kan ikke være større enn 2 MB."];
    }

    if ($file["error"] !== UPLOAD_ERR_OK
        || !is_uploaded_file($file["tmp_name"])) {
        return ["Filen ble ikke lastet opp. Prøv igjen."];
    }

    if (!array_key_exists(uploadExtension($file), ATTACHMENT_TYPES)) {
        return ["Bare .dmp, .png, .jpg og .jpeg kan lastes opp."];
    }

    return [];
}

// ------------------------------- CRASH REPORT --------------------------------
/**
 * Splits one row from a crash report into its four fields.
 *
 * "runelite,0xC0000005,jvm.dll,42" becomes spill, feilkode, modul and
 * sekunder_til_krasj. escape is given as "", because relying on the
 * default is deprecated from PHP 8.4.
 */
function crashRowFields(string $krasjrapport): array {
    $fields = [];

    foreach (str_getcsv($krasjrapport, ",", "\"", "") as $field) {
        $fields[] = trim($field ?? "");
    }

    return $fields;
}

// The three fields that describe the crash, also used when staff fill
// them in by hand on a ticket with a screenshot.
function crashFieldErrors(
    PDO $pdo,
    string $feilkode,
    string $modulnavn,
    string $sekunderTilKrasj
): array {
    $errors = [];

    // Only error codes and modules that are in the database from before
    // are accepted. The error code can be the alias, "C5".
    if (findErrorCode($pdo, $feilkode) === false) {
        $errors[] = "Ukjent feilkode. Skriv en kode eller et alias som "
            . "finnes fra før, for eksempel 0xC0000005 eller C5.";
    }

    if (moduleId($pdo, $modulnavn) === false) {
        $errors[] = "Ukjent modul. Skriv en modul som finnes fra før, "
            . "for eksempel jvm.dll.";
    }

    if (!preg_match('/^\d{1,6}$/', $sekunderTilKrasj)) {
        $errors[] = "Sekunder til krasj må være et heltall.";
    }

    return $errors;
}

function crashDumpFields(string $path): array {
    $handle = fopen($path, "r");
    $fields = [];

    while (($row = fgetcsv($handle, null, ",", "\"", "")) !== false) {
        if ($row[0] === null || trim($row[0]) === "spill") {
            continue;
        }

        foreach ($row as $field) {
            $fields[] = trim($field ?? "");
        }

        break;
    }

    fclose($handle);

    return $fields;
}

function crashRowErrors(PDO $pdo, array $fields): array {
    if (empty($fields)) {
        return ["Krasjdumpen har ingen rad med data."];
    }

    if (count($fields) !== 4) {
        return ["Krasjrapporten må ha fire felt, spill, feilkode, modul "
            . "og sekunder til krasj."];
    }

    return crashFieldErrors($pdo, $fields[1], $fields[2], $fields[3]);
}
