<?php
// Sporingen logges ikke, fordi den kan inneholde passord.
// Fanger ikke fatale feil og syntaksfeil.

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
