<?php
// Creates the tables (InnoDB, swx_ prefix) and the demo data. Loaded once
// by index.php, and adds to $steps for the log on the start screen.

// ----------------------------------- USERS -----------------------------------
// sperret = 1 is a ban from admin. laast_til is the lock after too many
// wrong passwords, and NULL or a time in the past means not locked.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_brukere (
    bruker_id INT AUTO_INCREMENT PRIMARY KEY,
    brukernavn VARCHAR(100) NOT NULL UNIQUE,
    passord VARCHAR(255) NOT NULL,
    epost VARCHAR(254) NOT NULL UNIQUE,
    fornavn VARCHAR(100) NULL,
    etternavn VARCHAR(100) NULL,
    mobilnummer VARCHAR(20) NULL,
    registreringsdato DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    sperret TINYINT(1) NOT NULL DEFAULT 0,
    feilede_innlogginger INT NOT NULL DEFAULT 0,
    laast_til DATETIME NULL,
    varsel_svar TINYINT(1) NOT NULL DEFAULT 1,
    nyhetsbrev TINYINT(1) NOT NULL DEFAULT 0,
    profilbilde VARCHAR(40) NULL
) ENGINE=InnoDB");

// One role per user, bruker, t1, t2, admin or bot.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_roller (
    bruker_id INT PRIMARY KEY,
    rolle ENUM('bruker', 't1', 't2', 'admin', 'bot') NOT NULL,
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id)
) ENGINE=InnoDB");

// ----------------------------------- GAMES -----------------------------------
// alias is the short name in the address and in KrasjQL, r6, rl and dbd.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_spill (
    spill_id INT AUTO_INCREMENT PRIMARY KEY,
    spillnavn VARCHAR(150) NOT NULL UNIQUE,
    alias VARCHAR(20) NOT NULL UNIQUE,
    bilde VARCHAR(255) NOT NULL
) ENGINE=InnoDB");

// A user has many games and a game has many users, so the two keys
// together are the primary key.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_bruker_spill (
    bruker_id INT NOT NULL,
    spill_id INT NOT NULL,
    PRIMARY KEY (bruker_id, spill_id),
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id),
    FOREIGN KEY (spill_id) REFERENCES swx_spill(spill_id)
) ENGINE=InnoDB");

// ---------------------------------- CRASHES ----------------------------------
// alias is the short name in KrasjQL, C5 is 0xC0000005.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_feilkoder (
    feilkode VARCHAR(20) PRIMARY KEY,
    alias VARCHAR(10) NULL UNIQUE,
    beskrivelse VARCHAR(255) NULL
) ENGINE=InnoDB");

$pdo->exec("CREATE TABLE IF NOT EXISTS swx_moduler (
    modul_id INT AUTO_INCREMENT PRIMARY KEY,
    modulnavn VARCHAR(255) NOT NULL UNIQUE
) ENGINE=InnoDB");

// One row from a crash report, spill,feilkode,modul,sekunder_til_krasj.
// The three last are NULL for a screenshot, until staff fill them in.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_krasj (
    krasj_id INT AUTO_INCREMENT PRIMARY KEY,
    spill_id INT NOT NULL,
    feilkode VARCHAR(20) NULL,
    modul_id INT NULL,
    sekunder_til_krasj INT NULL,
    FOREIGN KEY (spill_id) REFERENCES swx_spill(spill_id),
    FOREIGN KEY (feilkode) REFERENCES swx_feilkoder(feilkode),
    FOREIGN KEY (modul_id) REFERENCES swx_moduler(modul_id)
) ENGINE=InnoDB");

// The solution depends on game, error code and module together, not on
// one crash, so it has its own table (3NF).
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_kjente_krasj (
    kjent_krasj_id INT AUTO_INCREMENT PRIMARY KEY,
    spill_id INT NOT NULL,
    feilkode VARCHAR(20) NOT NULL,
    modul_id INT NOT NULL,
    losning TEXT NOT NULL,
    UNIQUE (spill_id, feilkode, modul_id),
    FOREIGN KEY (spill_id) REFERENCES swx_spill(spill_id),
    FOREIGN KEY (feilkode) REFERENCES swx_feilkoder(feilkode),
    FOREIGN KEY (modul_id) REFERENCES swx_moduler(modul_id)
) ENGINE=InnoDB");

// ---------------------------------- TICKETS ----------------------------------
// The game is not stored here, it is on the crash (3NF). DATETIME and not
// TIMESTAMP, because TIMESTAMP ends in 2038.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_saker (
    sak_id INT AUTO_INCREMENT PRIMARY KEY,
    bruker_id INT NOT NULL,
    krasj_id INT NOT NULL UNIQUE,
    kort_beskrivelse VARCHAR(150) NOT NULL,
    vedlegg ENUM('krasjrapport', 'skjermbilde') NOT NULL,
    vedlegg_fil VARCHAR(40) NULL,
    status ENUM('apen', 'under_behandling', 'eskalert', 'lukket')
        NOT NULL DEFAULT 'apen',
    prioritet ENUM('lav', 'middels', 'hoy', 'kritisk')
        NOT NULL DEFAULT 'middels',
    laast TINYINT(1) NOT NULL DEFAULT 0,
    opprettet DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    oppdatert DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id),
    FOREIGN KEY (krasj_id) REFERENCES swx_krasj(krasj_id)
) ENGINE=InnoDB");

// Several staff can work on the same ticket.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_sak_ansvarlige (
    sak_id INT NOT NULL,
    bruker_id INT NOT NULL,
    PRIMARY KEY (sak_id, bruker_id),
    FOREIGN KEY (sak_id) REFERENCES swx_saker(sak_id),
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id)
) ENGINE=InnoDB");

// The thread in a ticket. The first post is the full description.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_innlegg (
    innlegg_id INT AUTO_INCREMENT PRIMARY KEY,
    sak_id INT NOT NULL,
    bruker_id INT NOT NULL,
    tekst TEXT NOT NULL,
    opprettet DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sak_id) REFERENCES swx_saker(sak_id),
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id)
) ENGINE=InnoDB");

// ----------------------------------- INBOX -----------------------------------
// A "varsel" has a recipient in bruker_id. A "henvendelse" comes from
// Kontakt oss, has the sender in epost and is shared by all staff.
$pdo->exec("CREATE TABLE IF NOT EXISTS swx_innboks (
    innboks_id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('varsel', 'henvendelse') NOT NULL,
    bruker_id INT NULL,
    epost VARCHAR(254) NULL,
    sak_id INT NULL,
    emne VARCHAR(150) NOT NULL,
    melding TEXT NOT NULL,
    slettet TINYINT(1) NOT NULL DEFAULT 0,
    opprettet DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bruker_id) REFERENCES swx_brukere(bruker_id),
    FOREIGN KEY (sak_id) REFERENCES swx_saker(sak_id)
) ENGINE=InnoDB");

$steps[] = ["text" => "Opprettet 12 tabeller med InnoDB.", "ok" => true];

// --------------------------------- DEMO DATA ---------------------------------
// Only added when the user table is empty.
$count = $pdo->query("SELECT COUNT(*) FROM swx_brukere")->fetchColumn();

if ($count > 0) {
    $steps[] = ["text" => "Demodataene fantes fra før.", "ok" => true];
    return;
}

$pdo->exec("INSERT INTO swx_spill (spillnavn, alias, bilde) VALUES
    ('Rainbow Six Siege', 'r6', 'frontend/covers/r6s.webp'),
    ('RuneLite', 'rl', 'frontend/covers/runelite.jpg'),
    ('Dead by Daylight', 'dbd', 'frontend/covers/dbd.webp')");

$pdo->exec("INSERT INTO swx_feilkoder (feilkode, alias, beskrivelse) VALUES
    ('0xC0000005', 'C5', 'Access Violation'),
    ('0xC0000409', 'C409', 'Stack Buffer Overrun'),
    ('0xC00000FD', 'CFD', 'Stack Overflow')");

$pdo->exec("INSERT INTO swx_moduler (modulnavn) VALUES
    ('jvm.dll'), ('OpenAL64.dll'), ('nvwgf2umx.dll'), ('ucrtbase.dll')");

// Known crashes, alias, error code, module and solution.
$knownCrashes = [
    ["rl", "0xC0000005", "jvm.dll",
        "Oppdater Java til nyeste versjon og start RuneLite på nytt."],
    ["r6", "0xC0000005", "nvwgf2umx.dll",
        "Oppdater skjermkortdriveren fra NVIDIA og start spillet på nytt."],
    ["dbd", "0xC0000005", "ucrtbase.dll",
        "Installer Microsoft Visual C++ Redistributable på nytt."],
];

$stmt = $pdo->prepare(
    "INSERT INTO swx_kjente_krasj (spill_id, feilkode, modul_id, losning)
     VALUES (?, ?, ?, ?)"
);

foreach ($knownCrashes as $crash) {
    $game = findGame($pdo, $crash[0]);
    $stmt->execute([
        $game["spill_id"],
        $crash[1],
        moduleId($pdo, $crash[2]),
        $crash[3]
    ]);
}

// Demo users, username, role and selected games. All of them use the
// password 'admin', except the bot, which nobody can log in as.
$users = [
    ["mika", "bruker", ["r6", "rl"]],
    ["nora", "bruker", ["rl", "dbd"]],
    ["lukas", "t1", ["r6"]],
    ["elias", "t2", ["rl"]],
    ["admin", "admin", ["r6"]],
    [BOT_BRUKERNAVN, "bot", []],
];
$userIds = [];

$stmt = $pdo->prepare(
    "INSERT INTO swx_bruker_spill (bruker_id, spill_id) VALUES (?, ?)"
);

foreach ($users as $user) {
    $passord = "admin";

    if ($user[1] === "bot") {
        $passord = bin2hex(random_bytes(32));
    }

    $epost = $user[0] . "@spillkrasj.no";

    if ($user[1] === "bruker") {
        $epost = $user[0] . "@example.com";
    }

    $userIds[$user[0]] = createUser(
        $pdo,
        $user[0],
        $epost,
        $passord,
        $user[1]
    );

    foreach ($user[2] as $alias) {
        $game = findGame($pdo, $alias);
        $stmt->execute([$userIds[$user[0]], $game["spill_id"]]);
    }
}

// Demo tickets, owner, game, short description, description, crash
// report (empty for a screenshot), status, priority and assigned staff.
$tickets = [
    ["mika", "r6", "Rainbow Six Siege krasjer ved oppstart",
        "Spillet krasjer rett etter at jeg trykker på Start. Jeg har "
        . "prøvd å reinstallere spillet, men problemet er der fortsatt.",
        "r6,0xC0000005,ucrtbase.dll,5", "apen", "hoy", ["lukas"]],
    ["nora", "r6", "Krasj midt i en runde",
        "Etter omtrent to minutter i en runde fryser bildet, og så "
        . "lukker spillet seg uten feilmelding.",
        "r6,0xC0000409,nvwgf2umx.dll,115", "under_behandling", "middels",
        ["lukas", "elias"]],
    ["mika", "r6", "Svart skjerm etter oppdatering",
        "Etter siste oppdatering får jeg bare svart skjerm. Jeg har "
        . "ingen krasjrapport, bare et skjermbilde.",
        "", "apen", "lav", []],
    ["mika", "rl", "RuneLite krasjer når lyden starter",
        "RuneLite krasjer hver gang innloggingsmusikken skal starte.",
        "runelite,0xC0000005,OpenAL64.dll,12", "eskalert", "hoy",
        ["elias"]],
    ["nora", "rl", "RuneLite lukker seg etter 40 sekunder",
        "Klienten starter fint, men lukker seg selv etter omtrent 40 "
        . "sekunder hver gang.",
        "runelite,0xC0000005,jvm.dll,42", "apen", "middels", []],
    ["nora", "dbd", "Dead by Daylight fryser i lobbyen",
        "Spillet fryser i lobbyen før kampen starter.",
        "dbd,0xC0000005,ucrtbase.dll,7", "apen", "middels", []],
    ["mika", "dbd", "Krasj ved lasting av kart",
        "Når kartet lastes, krasjer spillet tilbake til skrivebordet.",
        "dbd,0xC00000FD,ucrtbase.dll,31", "apen", "kritisk", []],
];

$priorityStmt = $pdo->prepare(
    "UPDATE swx_saker SET prioritet = ? WHERE sak_id = ?"
);
$assignStmt = $pdo->prepare(
    "INSERT INTO swx_sak_ansvarlige (sak_id, bruker_id) VALUES (?, ?)"
);

foreach ($tickets as $demo) {
    $vedlegg = "krasjrapport";

    if ($demo[4] === "") {
        $vedlegg = "skjermbilde";
    }

    $game = findGame($pdo, $demo[1]);
    $sakId = createTicket(
        $pdo,
        $userIds[$demo[0]],
        $game["spill_id"],
        $demo[2],
        $demo[3],
        $vedlegg
    );
    $ticket = findTickets($pdo, ["sak_id" => $sakId])[0];

    $priorityStmt->execute([$demo[6], $sakId]);

    foreach ($demo[7] as $brukernavn) {
        $assignStmt->execute([$sakId, $userIds[$brukernavn]]);
    }

    if ($vedlegg === "krasjrapport") {
        $fields = crashRowFields($demo[4]);
        updateCrash(
            $pdo,
            $ticket["krasj_id"],
            $fields[1],
            $fields[2],
            (int) $fields[3]
        );
        closeKnownCrash($pdo, $ticket);
    }

    if ($demo[5] !== "apen") {
        setStatus($pdo, $ticket, $demo[5], $userIds["lukas"]);
    }
}

// One message from Kontakt oss, so the staff inbox has both types.
$pdo->exec("INSERT INTO swx_innboks (type, epost, emne, melding) VALUES
    ('henvendelse', 'gjest@example.test', 'Får ikke logget inn',
     'Jeg har glemt hvilken e-post jeg registrerte meg med.')");

$steps[] = [
    "text" => "La inn demodata, 6 brukere og 7 saker.",
    "ok" => true
];
