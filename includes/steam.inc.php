<?php
// Fetches how many people are playing a game right now from the Steam
// Web API. GetNumberOfCurrentPlayers needs no API key on
// api.steampowered.com, but partner.steam-api.com answers 403 without a
// publisher key.

require_once __DIR__ . "/api.inc.php";

const STEAM_URL = "https://api.steampowered.com/ISteamUserStats/"
    . "GetNumberOfCurrentPlayers/v1/?appid=";

// The three trending games, with the app id from the store page URL.
const STEAM_APP_IDS = [
    "r6" => 359550,
    "dbd" => 381210,
    "rl" => 1343370,
];

/**
 * Asks Steam how many players are in a game right now.
 *
 * The answer looks like {"response":{"player_count":46711,"result":1}}.
 * result 1 means OK. An unknown app id gives HTTP 404 and result 42.
 *
 * @return int The number of players right now.
 * @throws RuntimeException When Steam does not answer or the answer is
 *                          not as expected.
 */
function currentPlayers(int $appId): int {
    $data = fetchJson(STEAM_URL . $appId);

    $antall = $data["response"]["player_count"] ?? null;
    if (($data["response"]["result"] ?? null) !== 1 || !is_int($antall)) {
        throw new RuntimeException("Uventet svar fra Steam.");
    }

    return $antall;
}
