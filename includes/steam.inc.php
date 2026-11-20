<?php
// Fetches how many people are playing a game right now from the Steam
// Web API. GetNumberOfCurrentPlayers needs no API key on
// api.steampowered.com, but partner.steam-api.com answers 403 without a
// publisher key.

require_once __DIR__ . "/api.inc.php";

const STEAM_URL = "https://api.steampowered.com/ISteamUserStats/"
    . "GetNumberOfCurrentPlayers/v1/?appid=";

const STEAM_CACHE_FILE = DATA_DIR . "\\steam-players.json";
const STEAM_CACHE_SECONDS = 300;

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

    $playerCount = $data["response"]["player_count"] ?? null;
    if (($data["response"]["result"] ?? null) !== 1 || !is_int($playerCount)) {
        throw new RuntimeException("Uventet svar fra Steam.");
    }

    return $playerCount;
}

function cachedPlayers(int $appId): ?int {
    $cache = [];

    if (is_file(STEAM_CACHE_FILE)) {
        $json = @file_get_contents(STEAM_CACHE_FILE);
        $cache = json_decode((string) $json, true);
    }

    if (!is_array($cache)) {
        $cache = [];
    }

    $entry = $cache[$appId] ?? [];
    $players = $entry["players"] ?? null;
    $fetchedAt = $entry["fetchedAt"] ?? 0;

    if (!is_int($players)) {
        $players = null;
    }

    if (is_int($fetchedAt) && time() - $fetchedAt < STEAM_CACHE_SECONDS) {
        return $players;
    }

    try {
        $players = currentPlayers($appId);
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
    }

    $cache[$appId] = ["players" => $players, "fetchedAt" => time()];

    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, recursive: true);
    }

    if (@file_put_contents(STEAM_CACHE_FILE, json_encode($cache), LOCK_EX)
        === false) {
        error_log("[STEAM] Kunne ikke skrive til " . STEAM_CACHE_FILE);
    }

    return $players;
}
