<?php
/**
 * Toppen av hver side: HTML-hodet, meny og eventuelt toppbilde.
 *
 * @since 2.0.0
 * @var string $sideTittel Valgfri. Standard er SpillKrasj.
 * @var string $aktivSide Valgfri. Merker lenken i menyen.
 * @var Innlogging $innlogging
 * @var int $antallSaker
 * @var bool $visToppbilde Valgfri. Viser 3D-toppbildet.
 */

$aktivSide ??= '';

// Samme lenker brukes i menyen for store skjermer og i mobilmenyen. Nøkkelen
// sammenlignes med $aktivSide.
$hovedLenker = [
    'hovedside' => ['index.php', 'Hovedside'],
    'saker'     => ['tickets.php', 'Saker'],
    'innboks'   => ['inbox.php', 'Innboks'],
    'profil'    => ['profile.php', 'Profil'],
];
$infoLenker = [
    'vilkar'     => ['terms.php', 'Vilkår'],
    'personvern' => ['terms.php?vis=personvern#personvern', 'Personvern'],
    'kontakt'    => ['contact.php', 'Kontakt oss'],
];
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sikreTekst($sideTittel ?? 'SpillKrasj') ?></title>

    <link rel="icon" href="frontend/favicon.ico" sizes="any">
    <link rel="icon" href="frontend/favicon-32.png" type="image/png">
    <link rel="apple-touch-icon" href="frontend/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="frontend/css/app.css">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="frontend/js/app.js" defer></script>
</head>
<body class="min-h-screen flex flex-col">

<header data-skh-nav class="panel border-b sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
    <?php require __DIR__ . '/../frontend/navbar-logo.html'; ?>

    <?php if ($innlogging->loggetInn): ?>
      <nav class="hidden lg:flex items-center gap-6 text-sm font-medium" aria-label="Hovedmeny">
        <?php foreach ($hovedLenker as $menySide => [$menyAdresse, $menyTekst]): ?>
          <a href="<?= sikreTekst($menyAdresse) ?>" class="nav-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>>
            <?= sikreTekst($menyTekst) ?><?php if ($menySide === 'saker'): ?> <span class="teller"><?= $antallSaker ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <div class="flex items-center gap-4">
      <nav class="hidden md:flex items-center gap-4 text-sm" aria-label="Informasjon">
        <?php foreach ($infoLenker as $menySide => [$menyAdresse, $menyTekst]): ?>
          <a href="<?= sikreTekst($menyAdresse) ?>" class="info-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($menyTekst) ?></a>
        <?php endforeach; ?>
      </nav>

      <?php if ($innlogging->loggetInn): ?>
        <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="loggut-modal">
          <i class="fa-solid fa-user-shield" aria-hidden="true"></i><span>Logg ut</span>
        </button>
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

  <nav id="mobilmeny" hidden class="lg:hidden panel border-t px-4 pt-2 pb-4 space-y-1 text-sm font-medium" aria-label="Meny">
    <?php if ($innlogging->loggetInn): ?>
      <?php foreach ($hovedLenker as $menySide => [$menyAdresse, $menyTekst]): ?>
        <a href="<?= sikreTekst($menyAdresse) ?>" class="mobil-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($menyTekst) ?><?php if ($menySide === 'saker'): ?> (<?= $antallSaker ?>)<?php endif; ?></a>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php foreach ($infoLenker as $menySide => [$menyAdresse, $menyTekst]): ?>
      <a href="<?= sikreTekst($menyAdresse) ?>" class="mobil-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($menyTekst) ?></a>
    <?php endforeach; ?>
  </nav>
</header>

<?php if (!empty($visToppbilde)) require __DIR__ . '/../frontend/hero.html'; ?>

<main class="grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
