<?php
// Backup and restore of the database with mysqldump and mysql. Loaded by
// profile.php for the backup and by index.php for the restore.

// Outside the web root, so the browser can never fetch the backup. The
// restore reads the same two files that the backup writes.
const BACKUP_DIR = "C:\\ProgramData\\SpillKrasj";
const BACKUP_FILE = BACKUP_DIR . "\\spillkrasj.sql";
const CHECKSUM_FILE = BACKUP_DIR . "\\spillkrasj.checksum";
// The login of backup_user for mysqldump and mysql, kept off the command
// line. The site itself logs in as app_user.
const MYSQL_CONFIG = __DIR__ . "/config.local.cnf";

/**
 * Thrown when the tables do not have the checksums they should have.
 *
 * Used by createBackup() when the data changed while the backup ran, and
 * by restoreBackup() when the restored tables differ from the backup.
 */
class IntegrityException extends RuntimeException {
}

// The program on PATH is tried first, and XAMPP's own copy is used when
// it is not there. $program is "mysqldump" or "mysql".
function mysqlProgram(string $program): string {
    exec($program . " --version 2>&1", $output, $exitCode);

    if ($exitCode === 0) {
        return $program;
    }

    return "C:\\xampp\\mysql\\bin\\" . $program . ".exe";
}

/**
 * Finds the checksum of every table with CHECKSUM TABLE.
 *
 * Two runs give the same checksums only when the rows are the same.
 *
 * @return array The checksums, with the table name as key.
 */
function tableChecksums(PDO $pdo): array {
    $stmt = $pdo->query("SHOW TABLES LIKE 'swx_%'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $pdo->query("CHECKSUM TABLE " . implode(", ", $tables));

    // FETCH_KEY_PAIR makes the first column the key and the second the
    // value.
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

/**
 * Writes the whole database to BACKUP_FILE with mysqldump.
 *
 * The checksums are taken before and after, and must be the same. They
 * are saved in CHECKSUM_FILE, so restoreBackup() can check against them.
 * DROP TABLE, LOCK TABLES and DISABLE KEYS are left out of the file,
 * because backup_user does not have those rights for the restore.
 */
function createBackup(PDO $pdo): void {
    if (!is_dir(BACKUP_DIR) && !mkdir(BACKUP_DIR, recursive: true)) {
        throw new RuntimeException("Kunne ikke opprette " . BACKUP_DIR);
    }

    $checksums = tableChecksums($pdo);

    $command = escapeshellarg(mysqlProgram("mysqldump"))
        . " --defaults-file=" . escapeshellarg(MYSQL_CONFIG)
        . " --single-transaction --skip-add-drop-table"
        . " --skip-add-locks --skip-disable-keys"
        . " --result-file=" . escapeshellarg(BACKUP_FILE)
        . " " . escapeshellarg(DB_NAME)
        . " 2>&1";

    // $output gets the error text, $exitCode is 0 on success.
    exec($command, $output, $exitCode);

    if ($exitCode !== 0) {
        throw new RuntimeException("mysqldump: " . implode(" ", $output));
    }

    if (tableChecksums($pdo) !== $checksums) {
        throw new IntegrityException(
            "Databasen ble endret mens sikkerhetskopien ble tatt."
        );
    }

    file_put_contents(CHECKSUM_FILE, json_encode($checksums));
}

/**
 * Reads BACKUP_FILE into an empty database with mysql.
 *
 * Afterwards the checksums of the tables must be the same as the ones
 * createBackup() saved. A checksum file that cannot be read gives null
 * from json_decode(), which also fails the check.
 */
function restoreBackup(PDO $pdo): void {
    if (!file_exists(BACKUP_FILE) || !file_exists(CHECKSUM_FILE)) {
        throw new RuntimeException("Fant ingen sikkerhetskopi.");
    }

    $command = escapeshellarg(mysqlProgram("mysql"))
        . " --defaults-file=" . escapeshellarg(MYSQL_CONFIG)
        . " " . escapeshellarg(DB_NAME)
        . " < " . escapeshellarg(BACKUP_FILE)
        . " 2>&1";

    exec($command, $output, $exitCode);

    if ($exitCode !== 0) {
        throw new RuntimeException("mysql: " . implode(" ", $output));
    }

    $checksums = json_decode(file_get_contents(CHECKSUM_FILE), true);

    if (tableChecksums($pdo) !== $checksums) {
        throw new IntegrityException(
            "Tabellene har ikke samme sjekksum som sikkerhetskopien."
        );
    }
}
