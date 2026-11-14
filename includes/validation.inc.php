<?php
// Validation for all forms. Every ...Errors() function returns a list of
// error messages, which is empty when the input is accepted.

// ---------------------------------- LIMITS -----------------------------------
// Longest legal e-mail address (RFC 5321).
const EPOST_MAX = 254;
// NIST SP 800-63B-4, at least 15 characters, and the maximum must allow at
// least 64 characters. The minimum is counted in characters with
// mb_strlen(), the maximum in bytes with strlen() to stop enormous input.
// With æøå (2 bytes) 128 bytes gives at least 64 characters. Argon2id does
// not have the 72 byte limit of bcrypt, so 128 bytes is fine.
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
    string $feilkode,
    string $modulnavn,
    string $sekunderTilKrasj
): array {
    $errors = [];

    if (!preg_match('/^0x[0-9A-Fa-f]{8}$/', $feilkode)) {
        $errors[] = "Feilkoden må være 0x og åtte heksadesimale tegn, "
            . "for eksempel 0xC0000005.";
    }

    if (!preg_match('/^[A-Za-z0-9_.-]{1,100}$/', $modulnavn)) {
        $errors[] = "Modulen må være et filnavn, for eksempel jvm.dll.";
    }

    if (!preg_match('/^\d{1,6}$/', $sekunderTilKrasj)) {
        $errors[] = "Sekunder til krasj må være et heltall.";
    }

    return $errors;
}

function crashRowErrors(string $krasjrapport): array {
    // str_getcsv() gives one empty field for an empty string.
    if ($krasjrapport === "") {
        return ["Lim inn en rad fra krasjrapporten."];
    }

    $fields = crashRowFields($krasjrapport);

    if (count($fields) !== 4) {
        return ["Krasjrapporten må ha fire felt, spill, feilkode, modul "
            . "og sekunder til krasj."];
    }

    return crashFieldErrors($fields[1], $fields[2], $fields[3]);
}
