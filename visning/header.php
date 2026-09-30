<?php
// Toppen av hver side: <head>, menylinjen og (bare på forsiden) 3D-heroen.
// Siden setter $sidetittel og $aktivSide før denne filen tas med.
if (!isset($aktivSide)) {
    $aktivSide = '';
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape(isset($sidetittel) ? $sidetittel : 'SpillKrasj') ?></title>

    <link rel="icon" href="frontend/favicon.ico" sizes="any">
    <link rel="icon" href="frontend/favicon-32.png" type="image/png">
    <link rel="apple-touch-icon" href="frontend/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="frontend/css/app.css">

    <!-- Tailwind v4 (Play CDN): https://tailwindcss.com/docs/installation/play-cdn
         Fargene er Tailwind sine egne, som i v4 er OKLCH. Egne farger og komponenter ligger i frontend/css/app.css. -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="frontend/js/app.js" defer></script>
</head>
<body class="min-h-screen flex flex-col">

<header data-skh-nav class="panel border-b sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
    <?php require __DIR__ . '/../frontend/navbar-logo.html'; ?>

    <?php if ($loggetinn): ?>
      <nav class="hidden lg:flex items-center gap-6 text-sm font-medium" aria-label="Hovedmeny">
        <a href="index.php" class="nav-lenke" <?= ariaCurrent($aktivSide === 'hovedside') ?>>Hovedside</a>
        <a href="tickets.php" class="nav-lenke" <?= ariaCurrent($aktivSide === 'tickets') ?>>
          Tickets <span class="teller"><?= $antallTickets ?></span>
        </a>
        <a href="innboks.php" class="nav-lenke" <?= ariaCurrent($aktivSide === 'innboks') ?>>Innboks</a>
        <a href="profil.php" class="nav-lenke" <?= ariaCurrent($aktivSide === 'profil') ?>>Profil</a>
      </nav>
    <?php endif; ?>

    <div class="flex items-center gap-4">
      <nav class="hidden md:flex items-center gap-4 text-sm" aria-label="Informasjon">
        <a href="vilkar.php" class="info-lenke" <?= ariaCurrent($aktivSide === 'vilkar') ?>>Vilkår</a>
        <a href="vilkar.php?vis=personvern#personvern" class="info-lenke" <?= ariaCurrent($aktivSide === 'personvern') ?>>Personvern</a>
        <a href="kontaktoss.php" class="info-lenke" <?= ariaCurrent($aktivSide === 'kontakt') ?>>Kontakt oss</a>
      </nav>

      <?php if ($loggetinn): ?>
        <a href="loggut.php" class="knapp-hoved knapp-liten">
          <i class="fa-solid fa-user-shield" aria-hidden="true"></i><span>Logg ut</span>
        </a>
      <?php else: ?>
        <a href="login.php" class="knapp-hoved knapp-liten">
          <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span>Logg inn</span>
        </a>
      <?php endif; ?>

      <button type="button" class="lg:hidden text-xl p-2 dempet hover:text-white" data-meny-knapp
              aria-controls="mobilmeny" aria-expanded="false" aria-label="Meny">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </div>

  <!-- Mobilmeny: skjult til knappen over trykkes (frontend/js/app.js) -->
  <nav id="mobilmeny" hidden class="lg:hidden panel border-t px-4 pt-2 pb-4 space-y-1 text-sm font-medium" aria-label="Meny">
    <?php if ($loggetinn): ?>
      <a href="index.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'hovedside') ?>>Hovedside</a>
      <a href="tickets.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'tickets') ?>>Tickets (<?= $antallTickets ?>)</a>
      <a href="innboks.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'innboks') ?>>Innboks</a>
      <a href="profil.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'profil') ?>>Profil</a>
    <?php endif; ?>
    <a href="vilkar.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'vilkar') ?>>Vilkår</a>
    <a href="vilkar.php?vis=personvern#personvern" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'personvern') ?>>Personvern</a>
    <a href="kontaktoss.php" class="mobil-lenke" <?= ariaCurrent($aktivSide === 'kontakt') ?>>Kontakt oss</a>
  </nav>
</header>

<?php if (!empty($visHero)) require __DIR__ . '/../frontend/hero.html'; ?>

<main class="grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
