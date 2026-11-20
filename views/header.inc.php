<?php
// $pageTitle, $activePage and $showHero are optional.

// The header loads the database file itself, so a new page works with only
// the header and the footer.
require_once __DIR__ . "/../includes/db.inc.php";

if (!isset($activePage)) {
    $activePage = "";
}

// The same page is called Saker for staff and Spill for standard users,
// who pick a game to see their own reports.
$ticketsText = "Spill";
$openTicketCount = 0;

if (isStaff()) {
    $ticketsText = "Saker";
    $openTicketCount = openTicketCount($pdo);
}

// The same links are used in the menu for large screens and in the mobile
// menu. The key is compared with $activePage.
$mainLinks = [
    "home"    => ["url" => "home.php", "text" => "Hovedside"],
    "tickets" => ["url" => "tickets.php", "text" => $ticketsText],
    "inbox"   => ["url" => "inbox.php", "text" => "Innboks"],
    "profile" => ["url" => "profile.php", "text" => "Profil"],
];

if (hasRole(["admin"])) {
    $mainLinks["admin"] = ["url" => "admin.php", "text" => "Admin"];
}
$infoLinks = [
    "terms"   => ["url" => "terms.php", "text" => "Vilkår"],
    "privacy" => ["url" => "terms.php?section=privacy#personvern", "text" => "Personvern"],
    "contact" => ["url" => "contact.php", "text" => "Kontakt oss"],
];
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle ?? "SpillKrasj") ?></title>

    <link rel="icon" href="frontend/mascot.svg" type="image/svg+xml">

    <link rel="stylesheet" href="frontend/css/app.css">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="frontend/js/app.js" defer></script>
</head>
<body class="min-h-screen flex flex-col">

<header data-skh-nav class="panel border-b sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
    <?php require __DIR__ . "/../frontend/navbar-logo.html"; ?>

    <?php if (isLoggedIn()): ?>
      <nav class="hidden lg:flex items-center gap-6 text-sm font-medium" aria-label="Hovedmeny">
        <?php foreach ($mainLinks as $page => $link): ?>
          <a href="<?= escapeHtml($link["url"]) ?>" class="nav-lenke" <?= currentPageAttribute($activePage === $page) ?>>
            <?= escapeHtml($link["text"]) ?><?php if ($page === "tickets" && isStaff()): ?> <span class="teller"><?= $openTicketCount ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <div class="flex items-center gap-4">
      <nav class="hidden md:flex items-center gap-4 text-sm" aria-label="Informasjon">
        <?php foreach ($infoLinks as $page => $link): ?>
          <a href="<?= escapeHtml($link["url"]) ?>" class="info-lenke" <?= currentPageAttribute($activePage === $page) ?>><?= escapeHtml($link["text"]) ?></a>
        <?php endforeach; ?>
      </nav>

      <?php if (isLoggedIn()): ?>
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
    <?php if (isLoggedIn()): ?>
      <?php foreach ($mainLinks as $page => $link): ?>
        <a href="<?= escapeHtml($link["url"]) ?>" class="mobil-lenke" <?= currentPageAttribute($activePage === $page) ?>><?= escapeHtml($link["text"]) ?><?php if ($page === "tickets" && isStaff()): ?> (<?= $openTicketCount ?>)<?php endif; ?></a>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php foreach ($infoLinks as $page => $link): ?>
      <a href="<?= escapeHtml($link["url"]) ?>" class="mobil-lenke" <?= currentPageAttribute($activePage === $page) ?>><?= escapeHtml($link["text"]) ?></a>
    <?php endforeach; ?>
  </nav>
</header>

<?php if (!empty($showHero)) require __DIR__ . "/hero.inc.php"; ?>

<main class="grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
