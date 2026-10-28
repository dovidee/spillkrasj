<?php
/**
 * Gjør PHP-feil om til unntak og viser en generell feilside.
 *
 * Lastes først i setup.inc.php, så den gjelder all kode etter den.
 * Brukeren ser bare en generell melding. Detaljene skrives til
 * error.log, uten sporingen (trace), fordi den kan inneholde argumenter som
 * passord, for eksempel til PDO når databasen kommer i sprint 4.
 *
 * Begrensning: set_error_handler() fanger ikke fatale feil og syntaksfeil.
 *
 * @since 2.0.0
 * @link https://www.php.net/manual/en/function.set-error-handler.php
 * @link https://www.php.net/manual/en/function.set-exception-handler.php
 * @link https://www.php.net/manual/en/class.errorexception.php
 */

// ----------------------------------- FEIL ------------------------------------
// Advarsler som "Undefined array key" blir unntak, så de stopper siden i
// stedet for å gå videre med feil data.
set_error_handler(function (
    int $feilniva,
    string $feilmelding,
    string $filnavn,
    int $linje
): bool {
    // Feil som ikke skal rapporteres, for eksempel med @, går videre til
    // PHPs egen feilhåndtering.
    if (!(error_reporting() & $feilniva)) {
        return false;
    }
    throw new ErrorException($feilmelding, 0, $feilniva, $filnavn, $linje);
});

// ---------------------------------- UNNTAK -----------------------------------
// Kjøres når et unntak ikke blir fanget av try/catch. Siden stopper etterpå.
set_exception_handler(function (Throwable $unntak): void {
    error_log(get_class($unntak) . ': ' . $unntak->getMessage() . ' i '
        . $unntak->getFile() . ':' . $unntak->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo 'Noe gikk galt. Prøv igjen senere.';
});
