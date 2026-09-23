<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/funksjoner.php';
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/ticketsystem/assets/favicon.ico" sizes="any">
    <title><?= escape($sidetittel ?? 'SpillKrasj') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Config må settes etter at Tailwind er lastet inn, ellers vil ikke fargene fungere -->
    <script>
      tailwind.config = { theme: { extend: { colors: { krasj: '#F26419', ink: '#1F1B18' } } } }
    </script>
</head>
<body class="bg-white min-h-screen flex flex-col">
<header class="bg-ink px-6 py-4 flex items-center justify-between">
  <a href="/ticketsystem/index.php">
    <img src="/ticketsystem/assets/spillkrasj-wordmark-dark.svg" alt="SpillKrasj" class="h-12 w-auto">
  </a>
  <nav class="flex gap-6 text-white">
    <?php if($loggetinn) { ?>
    <a href="/ticketsystem/index.php" class="hover:text-krasj">Hovedside</a>
    <a href="/ticketsystem/tickets.php" class="hover:text-krasj">Tickets</a>
    <a href="/ticketsystem/innboks.php" class="hover:text-krasj">Innboks</a>
    <a href="/ticketsystem/profil.php" class="hover:text-krasj">Profil</a>
    <?php } ?>
    <a href="/ticketsystem/kontaktoss.php" class="hover:text-krasj">Kontakt oss</a>
    <?php if($loggetinn) { ?>
    <a href="/ticketsystem/loggut.php" class="hover:text-krasj">Logg ut</a>
    <?php } else { ?>
    <a href="/ticketsystem/login.php" class="hover:text-krasj">Login</a>
    <?php } ?>
  </nav>
</header>
<main class="p-6 flex-grow">
