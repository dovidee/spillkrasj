<div class="space-y-10">
  <?php require __DIR__ . "/home/welcome.inc.php"; ?>
  <?php require __DIR__ . "/home/stats.inc.php"; ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <?php require __DIR__ . "/home/recent-tickets.inc.php"; ?>
    <?php require __DIR__ . "/home/user-games.inc.php"; ?>
  </div>
</div>

<?php require __DIR__ . "/../new-ticket-popup.inc.php"; ?>
