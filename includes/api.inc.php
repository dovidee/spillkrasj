<?php
// Fetches JSON from a web API, with error handling for when the API does
// not answer or answers with an error.

/**
 * Sends a GET request and decodes the JSON answer.
 *
 * timeout stops the page from hanging when the API does not answer.
 * ignore_errors makes file_get_contents() return the body also on HTTP
 * errors, so the status line can be checked instead of a warning.
 *
 * @return array The decoded JSON as an associative array.
 * @throws RuntimeException When the API does not answer, answers with
 *                          another status than 200 or sends something
 *                          that is not JSON. The message is in Norwegian
 *                          and can be shown to the user.
 */
function fetchJson(string $url): array {
    $context = stream_context_create([
        "http" => [
            "timeout" => 5,
            "ignore_errors" => true,
            "header" => "Accept: application/json\r\n",
        ],
    ]);

    // @ hides the PHP warning, the error is handled with the exception.
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        throw new RuntimeException("API-et svarer ikke.");
    }

    // PHP 8.4 fills in http_get_last_response_headers(). The first line
    // is the status line, for example "HTTP/1.1 200 OK".
    $statusLine = http_get_last_response_headers()[0] ?? "";
    if (!str_contains($statusLine, " 200")) {
        throw new RuntimeException("API-et svarte med feil: " . $statusLine);
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        throw new RuntimeException("API-et sendte ikke gyldig JSON.");
    }

    return $data;
}
