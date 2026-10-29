<?php
// $sideTittel, $aktivSide og $visToppbilde er valgfrie.

if (!isset($aktivSide)) {
    $aktivSide = '';
}

// Samme lenker brukes i menyen for store skjermer og i mobilmenyen. Nøkkelen
// sammenlignes med $aktivSide.
$hovedLenker = [
    'hovedside' => ['adresse' => 'index.php', 'tekst' => 'Hovedside'],
    'saker'     => ['adresse' => 'tickets.php', 'tekst' => 'Saker'],
    'innboks'   => ['adresse' => 'inbox.php', 'tekst' => 'Innboks'],
    'profil'    => ['adresse' => 'profile.php', 'tekst' => 'Profil'],
];
$infoLenker = [
    'vilkar'     => ['adresse' => 'terms.php', 'tekst' => 'Vilkår'],
    'personvern' => ['adresse' => 'terms.php#personvern', 'tekst' => 'Personvern'],
    'kontakt'    => ['adresse' => 'contact.php', 'tekst' => 'Kontakt oss'],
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

    <link rel="stylesheet" href="frontend/css/app.css">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="frontend/js/app.js" defer></script>
</head>
<body class="min-h-screen flex flex-col">

<header data-skh-nav class="panel border-b sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
    <?php require __DIR__ . '/../frontend/navbar-logo.html'; ?>

    <?php if ($loggetInn): ?>
      <nav class="hidden lg:flex items-center gap-6 text-sm font-medium" aria-label="Hovedmeny">
        <?php foreach ($hovedLenker as $menySide => $lenke): ?>
          <a href="<?= sikreTekst($lenke['adresse']) ?>" class="nav-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>>
            <?= sikreTekst($lenke['tekst']) ?><?php if ($menySide === 'saker'): ?> <span class="teller"><?= $antallSaker ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <div class="flex items-center gap-4">
      <nav class="hidden md:flex items-center gap-4 text-sm" aria-label="Informasjon">
        <?php foreach ($infoLenker as $menySide => $lenke): ?>
          <a href="<?= sikreTekst($lenke['adresse']) ?>" class="info-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($lenke['tekst']) ?></a>
        <?php endforeach; ?>
      </nav>

      <?php if ($loggetInn): ?>
        <button type="button" class="knapp-hoved knapp-liten" data-apne-modal="loggut-modal">
          <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#user-shield"></use></svg><span>Logg ut</span>
        </button>
      <?php else: ?>
        <a href="login.php" class="knapp-hoved knapp-liten">
          <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#right-to-bracket"></use></svg><span>Logg inn</span>
        </a>
      <?php endif; ?>

      <button type="button" class="lg:hidden text-xl p-2 dempet hover:text-white" data-meny-knapp
              aria-controls="mobilmeny" aria-expanded="false" aria-label="Meny">
        <svg class="ikon" aria-hidden="true"><use href="frontend/ikoner.svg#bars"></use></svg>
      </button>
    </div>
  </div>

  <nav id="mobilmeny" hidden class="lg:hidden panel border-t px-4 pt-2 pb-4 space-y-1 text-sm font-medium" aria-label="Meny">
    <?php if ($loggetInn): ?>
      <?php foreach ($hovedLenker as $menySide => $lenke): ?>
        <a href="<?= sikreTekst($lenke['adresse']) ?>" class="mobil-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($lenke['tekst']) ?><?php if ($menySide === 'saker'): ?> (<?= $antallSaker ?>)<?php endif; ?></a>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php foreach ($infoLenker as $menySide => $lenke): ?>
      <a href="<?= sikreTekst($lenke['adresse']) ?>" class="mobil-lenke" <?= markerGjeldendeSide($aktivSide === $menySide) ?>><?= sikreTekst($lenke['tekst']) ?></a>
    <?php endforeach; ?>
  </nav>
</header>

<?php if (!empty($visToppbilde)) require __DIR__ . '/../frontend/hero.html'; ?>

<main class="grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
