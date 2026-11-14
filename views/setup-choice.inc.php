<?php
// The choice before the setup runs, a new database or the backup. Uses
// the look of the start screen, and posts handling to index.php.
$hasBackup = file_exists(BACKUP_FILE) && file_exists(CHECKSUM_FILE);
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpillKrasj | System Oppsett</title>

    <link rel="icon" href="frontend/mascot.svg" type="image/svg+xml">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="frontend/css/start-screen.css">
</head>
<body class="w-screen h-screen flex flex-col items-center justify-center relative text-white">

    <div class="absolute inset-0 scanlines pointer-events-none opacity-40 z-50"></div>

    <div class="z-10 w-full max-w-xl px-6 flex flex-col items-center">

        <div class="mb-6 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-orange-400 to-amber-500 text-glow">
                SPILLKRASJ
            </h1>
            <p class="text-xs md:text-sm text-slate-400 mt-2 font-mono-custom">Velg hvordan databasen skal settes opp.</p>
        </div>

        <form method="post" action="index.php" class="w-full bg-slate-950/80 border border-slate-800 rounded-xl p-4 space-y-3 text-xs font-mono-custom text-slate-300 backdrop-blur-md shadow-2xl">
            <?= csrfField() ?>
            <button type="submit" name="handling" value="initialiser" class="block w-full py-2 bg-orange-600 hover:bg-orange-500 text-white font-bold uppercase tracking-wider rounded border border-orange-400">
                1. Initialiser databasen
            </button>
            <button type="submit" name="handling" value="gjenopprett" <?= $hasBackup ? "" : "disabled" ?> class="block w-full py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold uppercase tracking-wider rounded border border-slate-600 disabled:opacity-40 disabled:cursor-not-allowed">
                2. Gjenopprett fra sikkerhetskopi
            </button>
            <p class="text-[11px] text-slate-400">
                <?= $hasBackup ? "Fant " . escapeHtml(BACKUP_FILE) . "." : "Ingen sikkerhetskopi i " . escapeHtml(BACKUP_DIR) . " ennå." ?>
            </p>
        </form>

    </div>

</body>
</html>
